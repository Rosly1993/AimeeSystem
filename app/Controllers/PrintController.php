<?php

namespace App\Controllers;

use App\Models\DocumentRequestModel;
use App\Models\EnrollmentModel;
use App\Models\EnrollmentSubjectModel;
use App\Models\PaymentModel;
use App\Models\StudentAssessmentModel;

class PrintController extends BaseController
{
    /**
     * 1. Printable Certificate of Registration (COR) & Study Load
     */
    public function cor($enrollmentId)
    {
        $enrollment = (new EnrollmentModel())->getEnrollmentsWithDetails()
            ->where('enrollments.id', (int) $enrollmentId)
            ->first();

        if (! $enrollment) {
            return redirect()->back()->with('error', 'Enrollment record not found.');
        }

        // Security check: Students can only print their own COR
        if (session()->get('role') === 'student') {
            $student = model(\App\Models\StudentModel::class)->where('user_id', (int) session()->get('user_id'))->first();
            if (! $student || (int) $student['id'] !== (int) $enrollment['student_id']) {
                return redirect()->to('/my-enrollment')->with('error', 'Access denied.');
            }
        }

        $subjects = (new EnrollmentSubjectModel())->select('
                enrollment_subjects.*,
                subjects.subject_code,
                subjects.subject_name,
                subjects.units,
                teacher_loads.schedule,
                teacher_loads.room,
                rooms.room_code,
                rooms.room_name,
                users.full_name AS teacher_name
            ')
            ->join('teacher_loads', 'teacher_loads.id = enrollment_subjects.teacher_load_id')
            ->join('subjects', 'subjects.id = teacher_loads.subject_id')
            ->join('rooms', 'rooms.id = teacher_loads.room_id', 'left')
            ->join('users', 'users.id = teacher_loads.teacher_id', 'left')
            ->where('enrollment_subjects.enrollment_id', (int) $enrollmentId)
            ->findAll();

        $assessment = (new StudentAssessmentModel())->where('enrollment_id', (int) $enrollmentId)->first();
        $totalPaid  = (new PaymentModel())->getTotalPaidByEnrollment((int) $enrollmentId);

        return view('print/cor', [
            'enrollment' => $enrollment,
            'subjects'   => $subjects,
            'assessment' => $assessment,
            'totalPaid'  => $totalPaid,
        ]);
    }

    /**
     * 2. Printable Official Receipt (OR)
     */
    public function receipt($paymentId)
    {
        $db = \Config\Database::connect();
        $payment = $db->table('payments p')
            ->select('
                p.*,
                e.enrollment_no,
                e.student_id,
                s.student_no,
                s.first_name,
                s.last_name,
                s.middle_name,
                ay.school_year,
                ay.semester,
                gl.level_name,
                prog.code AS program_code,
                u.full_name AS cashier_name
            ')
            ->join('enrollments e', 'e.id = p.enrollment_id')
            ->join('students s', 's.id = e.student_id')
            ->join('academic_years ay', 'ay.id = e.academic_year_id')
            ->join('grade_levels gl', 'gl.id = e.grade_level_id')
            ->join('programs prog', 'prog.id = e.program_id', 'left')
            ->join('users u', 'u.id = p.received_by', 'left')
            ->where('p.id', (int) $paymentId)
            ->get()
            ->getRowArray();

        if (! $payment) {
            return redirect()->back()->with('error', 'Official receipt not found.');
        }

        // Security check: Students can only print their own receipts
        if (session()->get('role') === 'student') {
            $student = model(\App\Models\StudentModel::class)->where('user_id', (int) session()->get('user_id'))->first();
            if (! $student || (int) $student['id'] !== (int) $payment['student_id']) {
                return redirect()->to('/my-balance')->with('error', 'Access denied.');
            }
        }

        $assessment = (new StudentAssessmentModel())->where('enrollment_id', (int) $payment['enrollment_id'])->first();
        $totalPaid  = (new PaymentModel())->getTotalPaidByEnrollment((int) $payment['enrollment_id']);

        return view('print/receipt', [
            'payment'    => $payment,
            'assessment' => $assessment,
            'totalPaid'  => $totalPaid,
        ]);
    }

    /**
     * 3. Printable 3-Stage Clearance & Document Release Slip
     */
    public function clearance($requestId)
    {
        $docModel = new DocumentRequestModel();
        $request  = $docModel->select('
                document_requests.*,
                students.student_no,
                students.first_name,
                students.last_name,
                students.middle_name,
                academic_years.school_year,
                academic_years.semester,
                grade_levels.level_name,
                t_user.full_name AS teacher_approver_name,
                a_user.full_name AS accounting_approver_name,
                r_user.full_name AS registrar_approver_name
            ')
            ->join('students', 'students.id = document_requests.student_id')
            ->join('enrollments', 'enrollments.id = document_requests.enrollment_id', 'left')
            ->join('academic_years', 'academic_years.id = enrollments.academic_year_id', 'left')
            ->join('grade_levels', 'grade_levels.id = enrollments.grade_level_id', 'left')
            ->join('users t_user', 't_user.id = document_requests.teacher_cleared_by', 'left')
            ->join('users a_user', 'a_user.id = document_requests.accounting_cleared_by', 'left')
            ->join('users r_user', 'r_user.id = document_requests.processed_by', 'left')
            ->where('document_requests.id', (int) $requestId)
            ->first();

        if (! $request) {
            return redirect()->back()->with('error', 'Document request not found.');
        }

        // Security check: Students can only print their own clearance slip
        if (session()->get('role') === 'student') {
            $student = model(\App\Models\StudentModel::class)->where('user_id', (int) session()->get('user_id'))->first();
            if (! $student || (int) $student['id'] !== (int) $request['student_id']) {
                return redirect()->to('/my-documents')->with('error', 'Access denied.');
            }
        }

        $unpaidBalance = $docModel->getStudentUnpaidBalance((int) $request['student_id']);

        return view('print/clearance', [
            'request'       => $request,
            'unpaidBalance' => $unpaidBalance,
        ]);
    }
}