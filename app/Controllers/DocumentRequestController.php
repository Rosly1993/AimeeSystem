<?php

namespace App\Controllers;

use App\Models\DocumentRequestModel;
use App\Models\EnrollmentModel;
use App\Models\StudentModel;

class DocumentRequestController extends BaseController
{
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

    // =========================================================================
    // STUDENT PORTAL
    // =========================================================================
    public function studentIndex()
    {
        $student = $this->getLoggedInStudent();
        if (! $student) {
            return view('student_portal/unlinked', ['title' => 'Request Documents']);
        }

        $docModel      = new DocumentRequestModel();
        $unpaidBalance = $docModel->getStudentUnpaidBalance((int) $student['id']);

        $enrollments = (new EnrollmentModel())->getEnrollmentsWithDetails()
            ->where('enrollments.student_id', $student['id'])
            ->where('enrollments.status !=', 'Cancelled')
            ->findAll();

        $requests = $docModel->select('
                document_requests.*,
                academic_years.school_year,
                academic_years.semester,
                grade_levels.level_name
            ')
            ->join('enrollments', 'enrollments.id = document_requests.enrollment_id', 'left')
            ->join('academic_years', 'academic_years.id = enrollments.academic_year_id', 'left')
            ->join('grade_levels', 'grade_levels.id = enrollments.grade_level_id', 'left')
            ->where('document_requests.student_id', $student['id'])
            ->orderBy('document_requests.id', 'DESC')
            ->findAll();

        return view('student_portal/documents', [
            'title'         => 'Document Requests',
            'student'       => $student,
            'unpaidBalance' => $unpaidBalance,
            'enrollments'   => $enrollments,
            'requests'      => $requests,
        ]);
    }

    public function storeRequest()
    {
        $student = $this->getLoggedInStudent();
        if (! $student) {
            return redirect()->to('/my-documents')->with('error', 'Student profile not linked.');
        }

        $rules = [
            'enrollment_id'    => 'required|integer',
            'document_type'    => 'required|in_list[Copy of Grades,Transcript of Records (TOR),Diploma,Certificate of Enrollment,Good Moral Certificate]',
            'purpose'          => 'required|max_length[255]',
            'copies'           => 'required|integer|greater_than[0]|less_than_equal_to[10]',
            'proof_of_payment' => [
                'label' => 'Proof of Payment',
                'rules' => 'uploaded[proof_of_payment]|mime_in[proof_of_payment,image/jpg,image/jpeg,image/png,image/webp,application/pdf]|max_size[proof_of_payment,4096]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $enrollmentId = (int) $this->request->getPost('enrollment_id');
        $enrollment   = (new EnrollmentModel())
            ->where('id', $enrollmentId)
            ->where('student_id', $student['id'])
            ->where('status !=', 'Cancelled')
            ->first();

        if (! $enrollment) {
            return redirect()->back()->withInput()->with('error', 'Invalid academic term selected.');
        }

        $file = $this->request->getFile('proof_of_payment');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'Proof of payment upload failed.');
        }

        $uploadDir = FCPATH . 'uploads/payment_proofs';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = 'proof_' . $student['id'] . '_' . $file->getRandomName();
        $file->move($uploadDir, $newName);

        $docModel = new DocumentRequestModel();
        $docModel->save([
            'request_no'           => $docModel->generateRequestNo(),
            'student_id'           => $student['id'],
            'enrollment_id'        => $enrollmentId,
            'document_type'        => $this->request->getPost('document_type'),
            'purpose'              => trim((string) $this->request->getPost('purpose')),
            'copies'               => (int) $this->request->getPost('copies'),
            'proof_of_payment'     => 'uploads/payment_proofs/' . $newName,
            'payment_ref_no'       => trim((string) $this->request->getPost('payment_ref_no')) ?: null,
            'teacher_clearance'    => 'Pending',
            'accounting_clearance' => 'Pending',
            'registrar_clearance'  => 'Pending',
            'status'               => 'Pending Verification',
        ]);

        return redirect()->to('/my-documents')->with('success', 'Document request submitted for Teacher, Accounting, and Registrar clearance.');
    }

    // =========================================================================
    // MULTI-DEPARTMENT CLEARANCE DESK (Teacher, Accounting, Registrar, Admin)
    // =========================================================================
    public function clearanceIndex()
    {
        $role   = (string) session()->get('role');
        $userId = (int) session()->get('user_id');
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('q');

        $docModel = new DocumentRequestModel();
        $requests = $docModel->getRequestsForRole($role, $userId, $status ?: null, $search ?: null);

        foreach ($requests as &$req) {
            $req['unpaid_balance'] = $docModel->getStudentUnpaidBalance((int) $req['student_id']);
        }
        unset($req);

        return view('document_requests/index', [
            'title'    => 'Document Clearance & Releasing',
            'requests' => $requests,
            'status'   => $status,
            'search'   => $search,
        ]);
    }

    /**
     * Stage 1: Teacher Academic Clearance
     */
    public function approveTeacher($id)
    {
        $docModel = new DocumentRequestModel();
        $req      = $docModel->find($id);
        if (! $req) {
            return redirect()->back()->with('error', 'Request not found.');
        }

        $decision = (string) $this->request->getPost('teacher_clearance');
        if (! in_array($decision, ['Pending', 'Approved', 'Hold'])) {
            return redirect()->back()->with('error', 'Invalid teacher clearance status.');
        }

        $docModel->update($id, [
            'teacher_clearance'  => $decision,
            'teacher_remarks'    => trim((string) $this->request->getPost('teacher_remarks')) ?: null,
            'teacher_cleared_by' => session()->get('user_id'),
        ]);

        return redirect()->back()->with('success', "Teacher clearance for {$req['request_no']} set to {$decision}.");
    }

    /**
     * Stage 2: Accounting Financial & Receipt Clearance
     */
    public function approveAccounting($id)
    {
        $docModel = new DocumentRequestModel();
        $req      = $docModel->find($id);
        if (! $req) {
            return redirect()->back()->with('error', 'Request not found.');
        }

        $decision      = (string) $this->request->getPost('accounting_clearance');
        $unpaidBalance = $docModel->getStudentUnpaidBalance((int) $req['student_id']);

        if (! in_array($decision, ['Pending', 'Approved', 'Hold'])) {
            return redirect()->back()->with('error', 'Invalid accounting clearance status.');
        }

        if ($decision === 'Approved' && $unpaidBalance > 0) {
            return redirect()->back()->with(
                'error',
                "ACCOUNTING HOLD: Cannot approve {$req['request_no']}. Student still has an unsettled balance of ₱" . number_format($unpaidBalance, 2) . "."
            );
        }

        $docModel->update($id, [
            'accounting_clearance'  => $decision,
            'accounting_remarks'    => trim((string) $this->request->getPost('accounting_remarks')) ?: null,
            'accounting_cleared_by' => session()->get('user_id'),
        ]);

        return redirect()->back()->with('success', "Accounting clearance for {$req['request_no']} set to {$decision}.");
    }

    /**
     * Stage 3: Registrar Final Clearance & Document Release
     */
    public function updateStatus($id)
    {
        $docModel = new DocumentRequestModel();
        $req      = $docModel->find($id);

        if (! $req) {
            return redirect()->back()->with('error', 'Document request not found.');
        }

        $newStatus          = (string) $this->request->getPost('status');
        $registrarClearance = (string) $this->request->getPost('registrar_clearance');
        $remarks            = trim((string) $this->request->getPost('registrar_remarks')) ?: null;

        $allowedStatuses = ['Pending Verification', 'Processing', 'Ready for Pickup', 'Released', 'Rejected'];
        if (! in_array($newStatus, $allowedStatuses) || ! in_array($registrarClearance, ['Pending', 'Approved', 'Hold'])) {
            return redirect()->back()->with('error', 'Invalid status selected.');
        }

        // 3-WAY CLEARANCE GUARDRAIL BEFORE RELEASE
        if ($newStatus === 'Released') {
            $unpaidBalance = $docModel->getStudentUnpaidBalance((int) $req['student_id']);

            if ($req['teacher_clearance'] !== 'Approved') {
                return redirect()->back()->with('error', "CLEARANCE HOLD: Teacher clearance is still '{$req['teacher_clearance']}'.");
            }

            if ($req['accounting_clearance'] !== 'Approved') {
                return redirect()->back()->with('error', "CLEARANCE HOLD: Accounting clearance is still '{$req['accounting_clearance']}'.");
            }

            if ($registrarClearance !== 'Approved') {
                return redirect()->back()->with('error', "CLEARANCE HOLD: Set Registrar Clearance to 'Approved' before releasing.");
            }

            if ($unpaidBalance > 0) {
                return redirect()->back()->with(
                    'error',
                    "CLEARANCE HOLD: Student still has an unpaid balance of ₱" . number_format($unpaidBalance, 2) . "."
                );
            }

            if (empty($req['proof_of_payment'])) {
                return redirect()->back()->with('error', "CLEARANCE HOLD: Missing uploaded proof of payment.");
            }
        }

        $updateData = [
            'registrar_clearance' => $registrarClearance,
            'status'              => $newStatus,
            'registrar_remarks'   => $remarks,
            'processed_by'        => session()->get('user_id'),
        ];

        if ($newStatus === 'Released') {
            $updateData['released_at'] = date('Y-m-d H:i:s');
        }

        $docModel->update($id, $updateData);

        return redirect()->back()->with('success', "Request {$req['request_no']} updated.");
    }
}