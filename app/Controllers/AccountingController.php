<?php

namespace App\Controllers;

use App\Models\EnrollmentModel;
use App\Models\EnrollmentSubjectModel;
use App\Models\FeeScheduleModel;
use App\Models\GradeLevelModel;
use App\Models\PaymentModel;
use App\Models\ProgramModel;
use App\Models\StudentAssessmentModel;

class AccountingController extends BaseController
{
    public function index()
    {
        $search = $this->request->getGet('q');
        $enrollmentModel = new EnrollmentModel();

        $enrollments = $enrollmentModel->getEnrollmentsWithDetails($search)
            ->where('enrollments.status !=', 'Cancelled')
            ->findAll();

        $assessmentModel = new StudentAssessmentModel();
        $paymentModel    = new PaymentModel();

        $ledger = [];
        $totalReceivables = 0;

        foreach ($enrollments as $enr) {
            $assessment = $assessmentModel->where('enrollment_id', $enr['id'])->first();
            $totalBilled = $assessment ? (float) $assessment['total_amount'] : 0.0;
            $totalPaid   = $paymentModel->getTotalPaidByEnrollment((int) $enr['id']);
            $balance     = max(0, $totalBilled - $totalPaid);

            if ($assessment) {
                $totalReceivables += $balance;
            }

            $ledger[] = array_merge($enr, [
                'is_assessed'  => (bool) $assessment,
                'total_billed' => $totalBilled,
                'total_paid'   => $totalPaid,
                'balance'      => $balance,
            ]);
        }

        return view('accounting/index', [
            'title'            => 'Student Balances & Accounting',
            'ledger'           => $ledger,
            'search'           => $search,
            'totalReceivables' => $totalReceivables,
        ]);
    }

    public function show($enrollmentId)
    {
        $enrollment = (new EnrollmentModel())->getEnrollmentsWithDetails()
            ->where('enrollments.id', (int) $enrollmentId)
            ->first();

        if (! $enrollment) {
            return redirect()->to('/accounting')->with('error', 'Enrollment record not found.');
        }

        $taggedSubjects = (new EnrollmentSubjectModel())->getTaggedByEnrollment((int) $enrollmentId);
        $totalUnits     = array_sum(array_column($taggedSubjects, 'units'));

        $assessment = (new StudentAssessmentModel())->where('enrollment_id', (int) $enrollmentId)->first();
        $payments   = (new PaymentModel())->where('enrollment_id', (int) $enrollmentId)->orderBy('id', 'DESC')->findAll();
        $totalPaid  = array_sum(array_column($payments, 'amount_paid'));

        // Suggest fees from matching Fee Schedule if not yet assessed
        $schedule = (new FeeScheduleModel())->findMatchingSchedule(
            (int) $enrollment['grade_level_id'],
            $enrollment['program_id'] ? (int) $enrollment['program_id'] : null
        );

        $suggestedTuition = 0;
        if ($schedule) {
            $suggestedTuition = (float) $schedule['tuition_per_unit'] > 0
                ? (float) $schedule['tuition_per_unit'] * $totalUnits
                : (float) $schedule['base_tuition'];
        }

        return view('accounting/ledger', [
            'title'            => 'Student Statement of Account',
            'enrollment'       => $enrollment,
            'taggedSubjects'   => $taggedSubjects,
            'totalUnits'       => $totalUnits,
            'assessment'       => $assessment,
            'payments'         => $payments,
            'totalPaid'        => $totalPaid,
            'schedule'         => $schedule,
            'suggestedTuition' => $suggestedTuition,
            'nextOrNumber'     => (new PaymentModel())->generateOrNumber(),
        ]);
    }

    public function saveAssessment($enrollmentId)
    {
        $enrollmentModel = new EnrollmentModel();
        $enrollment      = $enrollmentModel->find($enrollmentId);

        if (! $enrollment) {
            return redirect()->to('/accounting')->with('error', 'Enrollment not found.');
        }

        $tuition  = (float) $this->request->getPost('tuition_amount');
        $misc     = (float) $this->request->getPost('misc_amount');
        $other    = (float) $this->request->getPost('other_amount');
        $discount = (float) $this->request->getPost('discount_amount');
        $total    = max(0, ($tuition + $misc + $other) - $discount);

        $assessmentModel = new StudentAssessmentModel();
        $existing        = $assessmentModel->where('enrollment_id', $enrollmentId)->first();

        $payload = [
            'enrollment_id'   => $enrollmentId,
            'tuition_amount'  => $tuition,
            'misc_amount'     => $misc,
            'other_amount'    => $other,
            'discount_amount' => $discount,
            'total_amount'    => $total,
            'assessed_by'     => session()->get('user_id'),
        ];

        if ($existing) {
            $assessmentModel->update($existing['id'], $payload);
        } else {
            $assessmentModel->save($payload);
        }

        // Automatically move Pending enrollment to Assessed
        if ($enrollment['status'] === 'Pending') {
            $enrollmentModel->update($enrollmentId, ['status' => 'Assessed']);
        }

        return redirect()->to('/accounting/ledger/' . $enrollmentId)
            ->with('success', 'Student assessment saved successfully.');
    }

    public function recordPayment($enrollmentId)
    {
        $enrollmentModel = new EnrollmentModel();
        $enrollment      = $enrollmentModel->find($enrollmentId);

        if (! $enrollment) {
            return redirect()->to('/accounting')->with('error', 'Enrollment not found.');
        }

        $amount = (float) $this->request->getPost('amount_paid');
        if ($amount <= 0) {
            return redirect()->back()->with('error', 'Payment amount must be greater than zero.');
        }

        $paymentModel = new PaymentModel();
        $paymentModel->save([
            'or_number'      => $paymentModel->generateOrNumber(),
            'enrollment_id'  => $enrollmentId,
            'amount_paid'    => $amount,
            'payment_method' => $this->request->getPost('payment_method') ?: 'Cash',
            'reference_no'   => $this->request->getPost('reference_no') ?: null,
            'payment_date'   => $this->request->getPost('payment_date') ?: date('Y-m-d'),
            'remarks'        => $this->request->getPost('remarks') ?: null,
            'received_by'    => session()->get('user_id'),
        ]);

        // Automatically mark student as officially Enrolled once payment is received
        if (in_array($enrollment['status'], ['Pending', 'Assessed'])) {
            $enrollmentModel->update($enrollmentId, ['status' => 'Enrolled']);
        }

        return redirect()->to('/accounting/ledger/' . $enrollmentId)
            ->with('success', 'Payment recorded and Official Receipt generated.');
    }

    public function feeSchedules()
    {
        return view('accounting/fees', [
            'title'       => 'Tuition & Fee Schedules',
            'schedules'   => (new FeeScheduleModel())->getSchedulesWithDetails(),
            'gradeLevels' => (new GradeLevelModel())->orderBy('sort_order', 'ASC')->findAll(),
            'programs'    => (new ProgramModel())->where('is_active', 1)->findAll(),
        ]);
    }

    public function storeFeeSchedule()
    {
        $gradeLevelId = (int) $this->request->getPost('grade_level_id');
        $programId    = $this->request->getPost('program_id') ?: null;

        $feeModel = new FeeScheduleModel();
        $existing = $feeModel->where('grade_level_id', $gradeLevelId)
            ->where('program_id', $programId)
            ->first();

        $data = [
            'grade_level_id'   => $gradeLevelId,
            'program_id'       => $programId,
            'tuition_per_unit' => (float) $this->request->getPost('tuition_per_unit'),
            'base_tuition'     => (float) $this->request->getPost('base_tuition'),
            'misc_fee'         => (float) $this->request->getPost('misc_fee'),
            'other_fees'       => (float) $this->request->getPost('other_fees'),
        ];

        if ($existing) {
            $feeModel->update($existing['id'], $data);
        } else {
            $feeModel->save($data);
        }

        return redirect()->to('/accounting/fees')->with('success', 'Fee schedule saved.');
    }
}