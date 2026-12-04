<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentRequestModel extends Model
{
    protected $table         = 'document_requests';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'request_no',
        'student_id',
        'enrollment_id',
        'document_type',
        'purpose',
        'copies',
        'proof_of_payment',
        'payment_ref_no',
        'teacher_clearance',
        'teacher_remarks',
        'teacher_cleared_by',
        'accounting_clearance',
        'accounting_remarks',
        'accounting_cleared_by',
        'registrar_clearance',
        'status',
        'registrar_remarks',
        'processed_by',
        'released_at',
    ];

    public function generateRequestNo(): string
    {
        $prefix = 'DOC-' . date('Y') . '-';
        $count  = $this->like('request_no', $prefix, 'after')->countAllResults() + 1;
        return sprintf('%s%05d', $prefix, $count);
    }

    public function getStudentUnpaidBalance(int $studentId): float
    {
        $db = \Config\Database::connect();

        $enrollments = $db->table('enrollments')
            ->select('id')
            ->where('student_id', $studentId)
            ->where('status !=', 'Cancelled')
            ->get()
            ->getResultArray();

        if (empty($enrollments)) {
            return 0.0;
        }

        $enrollmentIds = array_column($enrollments, 'id');

        $billedRow = $db->table('student_assessments')
            ->selectSum('total_amount')
            ->whereIn('enrollment_id', $enrollmentIds)
            ->get()
            ->getRowArray();

        $paidRow = $db->table('payments')
            ->selectSum('amount_paid')
            ->whereIn('enrollment_id', $enrollmentIds)
            ->get()
            ->getRowArray();

        $totalBilled = (float) ($billedRow['total_amount'] ?? 0);
        $totalPaid   = (float) ($paidRow['amount_paid'] ?? 0);

        return max(0.0, $totalBilled - $totalPaid);
    }

    public function getRequestsForRole(string $role, int $userId, ?string $status = null, ?string $search = null): array
    {
        $builder = $this->select('
                document_requests.*,
                students.student_no,
                students.first_name,
                students.last_name,
                academic_years.school_year,
                academic_years.semester,
                grade_levels.level_name,
                t_user.full_name AS teacher_approver_name,
                a_user.full_name AS accounting_approver_name,
                r_user.full_name AS processed_by_name
            ')
            ->join('students', 'students.id = document_requests.student_id')
            ->join('enrollments', 'enrollments.id = document_requests.enrollment_id', 'left')
            ->join('academic_years', 'academic_years.id = enrollments.academic_year_id', 'left')
            ->join('grade_levels', 'grade_levels.id = enrollments.grade_level_id', 'left')
            ->join('users t_user', 't_user.id = document_requests.teacher_cleared_by', 'left')
            ->join('users a_user', 'a_user.id = document_requests.accounting_cleared_by', 'left')
            ->join('users r_user', 'r_user.id = document_requests.processed_by', 'left')
            ->orderBy('document_requests.id', 'DESC');

        // Teachers only see requests for students enrolled in their assigned subjects
        if ($role === 'teacher') {
            $db = \Config\Database::connect();
            $subQuery = $db->table('enrollments e')
                ->select('DISTINCT(e.student_id)', false)
                ->join('enrollment_subjects es', 'es.enrollment_id = e.id')
                ->join('teacher_loads tl', 'tl.id = es.teacher_load_id')
                ->where('tl.teacher_id', $userId)
                ->get()
                ->getResultArray();

            $studentIds = array_column($subQuery, 'student_id');
            if (empty($studentIds)) {
                return [];
            }
            $builder->whereIn('document_requests.student_id', $studentIds);
        }

        if ($status) {
            $builder->where('document_requests.status', $status);
        }

        if ($search) {
            $builder->groupStart()
                ->like('document_requests.request_no', $search)
                ->orLike('students.student_no', $search)
                ->orLike('students.first_name', $search)
                ->orLike('students.last_name', $search)
                ->groupEnd();
        }

        return $builder->findAll();
    }
}