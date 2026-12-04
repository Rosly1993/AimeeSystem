<?php

namespace App\Controllers;

use App\Models\EnrollmentModel;
use App\Models\EnrollmentSubjectModel;
use App\Models\PaymentModel;
use App\Models\StudentAssessmentModel;
use App\Models\StudentModel;

class StudentPortalController extends BaseController
{
    /**
     * Resolve the logged-in student's master record (by user_id or matching student_no == username).
     */
    private function getLoggedInStudent(): ?array
    {
        $userId   = (int) session()->get('user_id');
        $username = (string) session()->get('username');

        $studentModel = new StudentModel();
        $student      = $studentModel->where('user_id', $userId)->first();

        if (! $student && $username !== '') {
            $student = $studentModel->where('student_no', $username)->first();
            if ($student) {
                $studentModel->update($student['id'], ['user_id' => $userId]);
            }
        }

        return $student;
    }

    public function myEnrollment()
    {
        $student = $this->getLoggedInStudent();

        if (! $student) {
            return view('student_portal/unlinked', [
                'title' => 'My Subjects & Grades',
            ]);
        }

        $enrollmentModel = new EnrollmentModel();
        $enrollments     = $enrollmentModel->getEnrollmentsWithDetails()
            ->where('enrollments.student_id', $student['id'])
            ->where('enrollments.status !=', 'Cancelled')
            ->findAll();

        $selectedId         = $this->request->getGet('enrollment_id');
        $selectedEnrollment = null;
        $taggedSubjects     = [];

        if (! empty($enrollments)) {
            if ($selectedId) {
                foreach ($enrollments as $enr) {
                    if ((int) $enr['id'] === (int) $selectedId) {
                        $selectedEnrollment = $enr;
                        break;
                    }
                }
            }
            $selectedEnrollment ??= $enrollments[0];
            $taggedSubjects = (new EnrollmentSubjectModel())->getTaggedByEnrollment((int) $selectedEnrollment['id']);
        }

        return view('student_portal/enrollment', [
            'title'              => 'My Subjects & Grades',
            'student'            => $student,
            'enrollments'        => $enrollments,
            'selectedEnrollment' => $selectedEnrollment,
            'taggedSubjects'     => $taggedSubjects,
        ]);
    }

    public function myBalance()
    {
        $student = $this->getLoggedInStudent();

        if (! $student) {
            return view('student_portal/unlinked', [
                'title' => 'My Balance & Ledger',
            ]);
        }

        $enrollments = (new EnrollmentModel())->getEnrollmentsWithDetails()
            ->where('enrollments.student_id', $student['id'])
            ->where('enrollments.status !=', 'Cancelled')
            ->findAll();

        $assessmentModel = new StudentAssessmentModel();
        $paymentModel    = new PaymentModel();

        $ledgers          = [];
        $overallBalance   = 0.0;

        foreach ($enrollments as $enr) {
            $assessment  = $assessmentModel->where('enrollment_id', $enr['id'])->first();
            $payments    = $paymentModel->where('enrollment_id', $enr['id'])->orderBy('payment_date', 'DESC')->findAll();
            $totalBilled = $assessment ? (float) $assessment['total_amount'] : 0.0;
            $totalPaid   = array_sum(array_column($payments, 'amount_paid'));
            $balance     = max(0, $totalBilled - $totalPaid);

            if ($assessment) {
                $overallBalance += $balance;
            }

            $ledgers[] = [
                'enrollment'   => $enr,
                'assessment'   => $assessment,
                'payments'     => $payments,
                'total_billed' => $totalBilled,
                'total_paid'   => $totalPaid,
                'balance'      => $balance,
            ];
        }

        return view('student_portal/balance', [
            'title'          => 'My Balance & Payments',
            'student'        => $student,
            'ledgers'        => $ledgers,
            'overallBalance' => $overallBalance,
        ]);
    }
}