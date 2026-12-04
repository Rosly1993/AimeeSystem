<?php

namespace App\Controllers;

use App\Models\AcademicYearModel;
use App\Models\DocumentRequestModel;
use App\Models\EnrollmentModel;
use App\Models\PaymentModel;
use App\Models\StudentAssessmentModel;
use App\Models\StudentModel;
use App\Models\TeacherLoadModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $role   = (string) session()->get('role');
        $userId = (int) session()->get('user_id');

        // ---------------------------------------------------------------------
        // 1. STUDENT DASHBOARD
        // ---------------------------------------------------------------------
        if ($role === 'student') {
            return view('dashboard/index', ['title' => 'Student Overview']);
        }

        $db         = \Config\Database::connect();
        $activeTerm = (new AcademicYearModel())->getActiveTerm();

        // ---------------------------------------------------------------------
        // 2. TEACHER DASHBOARD
        // ---------------------------------------------------------------------
        if ($role === 'teacher') {
            $loadModel = new TeacherLoadModel();
            $myLoads   = $loadModel->getLoadsWithDetails($activeTerm ? (int) $activeTerm['id'] : null, $userId);

            if (empty($myLoads)) {
                $myLoads = $loadModel->getLoadsWithDetails(null, $userId);
            }

            $totalUnits    = 0.0;
            $totalStudents = 0;

            foreach ($myLoads as &$l) {
                $totalUnits += (float) ($l['units'] ?? 0);
                $count = $db->table('enrollment_subjects es')
                    ->join('enrollments e', 'e.id = es.enrollment_id')
                    ->where('es.teacher_load_id', $l['id'])
                    ->where('e.status !=', 'Cancelled')
                    ->countAllResults();
                $l['student_count'] = $count;
                $totalStudents     += $count;
            }
            unset($l);

            $docModel          = new DocumentRequestModel();
            $clearanceRequests = $docModel->getRequestsForRole('teacher', $userId);
            $pendingClearances = array_values(array_filter(
                $clearanceRequests,
                static fn($r) => ($r['teacher_clearance'] ?? 'Pending') === 'Pending'
            ));

            return view('dashboard/index', [
                'title'             => 'Faculty Workspace',
                'myLoads'           => $myLoads,
                'totalUnits'        => $totalUnits,
                'totalStudents'     => $totalStudents,
                'pendingClearances' => $pendingClearances,
            ]);
        }

        // ---------------------------------------------------------------------
        // 3. ACCOUNTING DASHBOARD
        // ---------------------------------------------------------------------
        if ($role === 'accounting') {
            $totalBilled    = (float) ((new StudentAssessmentModel())->selectSum('total_amount')->first()['total_amount'] ?? 0);
            $totalCollected = (float) ((new PaymentModel())->selectSum('amount_paid')->first()['amount_paid'] ?? 0);
            $receivables    = max(0, $totalBilled - $totalCollected);
            $collectionRate = $totalBilled > 0 ? round(($totalCollected / $totalBilled) * 100, 1) : 0.0;

            $todayRow = $db->table('payments')
                ->selectSum('amount_paid')
                ->where('DATE(payment_date)', date('Y-m-d'))
                ->get()
                ->getRowArray();
            $todayCollected = (float) ($todayRow['amount_paid'] ?? 0);

            $recentPayments = $db->table('payments p')
                ->select('p.*, e.enrollment_no, s.student_no, s.first_name, s.last_name')
                ->join('enrollments e', 'e.id = p.enrollment_id')
                ->join('students s', 's.id = e.student_id')
                ->orderBy('p.id', 'DESC')
                ->limit(6)
                ->get()
                ->getResultArray();

            $docModel      = new DocumentRequestModel();
            $allClearances = $docModel->getRequestsForRole('accounting', $userId);
            $pendingAcct   = array_values(array_filter(
                $allClearances,
                static fn($r) => ($r['accounting_clearance'] ?? 'Pending') === 'Pending'
            ));
            foreach ($pendingAcct as &$req) {
                $req['unpaid_balance'] = $docModel->getStudentUnpaidBalance((int) $req['student_id']);
            }
            unset($req);

            $unpaidAccounts = $db->table('enrollments e')
                ->select('e.id AS enrollment_id, e.enrollment_no, s.student_no, s.first_name, s.last_name, gl.level_name, sa.total_amount, COALESCE(SUM(p.amount_paid), 0) AS total_paid, (sa.total_amount - COALESCE(SUM(p.amount_paid), 0)) AS balance')
                ->join('students s', 's.id = e.student_id')
                ->join('grade_levels gl', 'gl.id = e.grade_level_id')
                ->join('student_assessments sa', 'sa.enrollment_id = e.id')
                ->join('payments p', 'p.enrollment_id = e.id', 'left')
                ->where('e.status !=', 'Cancelled')
                ->groupBy('e.id, e.enrollment_no, s.student_no, s.first_name, s.last_name, gl.level_name, sa.total_amount')
                ->having('balance >', 0)
                ->orderBy('balance', 'DESC')
                ->limit(6)
                ->get()
                ->getResultArray();

            return view('dashboard/index', [
                'title'             => 'Finance & Cashiering Overview',
                'totalBilled'       => $totalBilled,
                'totalCollected'    => $totalCollected,
                'receivables'       => $receivables,
                'collectionRate'    => $collectionRate,
                'todayCollected'    => $todayCollected,
                'recentPayments'    => $recentPayments,
                'pendingClearances' => $pendingAcct,
                'unpaidAccounts'    => $unpaidAccounts,
            ]);
        }

        // ---------------------------------------------------------------------
        // 4. ADMIN & REGISTRAR EXECUTIVE DASHBOARD
        // ---------------------------------------------------------------------
        $totalStudents   = (new StudentModel())->countAllResults();
        $newCount        = (new StudentModel())->where('student_type', 'New')->countAllResults();
        $transfereeCount = (new StudentModel())->where('student_type', 'Transferee')->countAllResults();
        $oldCount        = (new StudentModel())->where('student_type', 'Old')->countAllResults();

        $enrolledCount   = (new EnrollmentModel())->where('status', 'Enrolled')->countAllResults();
        $pendingCount    = (new EnrollmentModel())->whereIn('status', ['Pending', 'Assessed'])->countAllResults();
        $loadsCount      = (new TeacherLoadModel())->countAllResults();

        $totalBilled     = (float) ((new StudentAssessmentModel())->selectSum('total_amount')->first()['total_amount'] ?? 0);
        $totalCollected  = (float) ((new PaymentModel())->selectSum('amount_paid')->first()['amount_paid'] ?? 0);
        $receivables     = max(0, $totalBilled - $totalCollected);
        $collectionRate  = $totalBilled > 0 ? round(($totalCollected / $totalBilled) * 100, 1) : 0.0;

        $deptRows = $db->table('grade_levels gl')
            ->select('gl.department, COUNT(e.id) AS total')
            ->join('enrollments e', "e.grade_level_id = gl.id AND e.status != 'Cancelled'", 'left')
            ->groupBy('gl.department')
            ->orderBy('MIN(gl.sort_order)', 'ASC')
            ->get()
            ->getResultArray();

        $deptLabels = array_column($deptRows, 'department');
        $deptCounts = array_map('intval', array_column($deptRows, 'total'));

        $avgAssessment          = $enrolledCount > 0 && $totalBilled > 0 ? ($totalBilled / max(1, (new StudentAssessmentModel())->countAllResults())) : 12000.00;
        $projectedPipeline      = $pendingCount * $avgAssessment;
        $forecastedTotalRevenue = $totalBilled + $projectedPipeline;

        $unenrolledStudents = $db->table('students s')
            ->select('s.id, s.student_no, s.first_name, s.last_name, s.student_type, s.guardian_contact')
            ->join('enrollments e', "e.student_id = s.id AND e.status != 'Cancelled'", 'left')
            ->where('e.id IS NULL')
            ->orderBy('s.id', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $sectionUtilization = $db->table('sections sec')
            ->select('sec.section_name, sec.max_capacity, gl.level_name, p.code AS program_code, COUNT(e.id) AS enrolled_count')
            ->join('grade_levels gl', 'gl.id = sec.grade_level_id')
            ->join('programs p', 'p.id = sec.program_id', 'left')
            ->join('enrollments e', "e.section_id = sec.id AND e.status != 'Cancelled'", 'left')
            ->groupBy('sec.id')
            ->orderBy('enrolled_count', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $teacherWorkload = $db->table('users u')
            ->select('u.id, u.full_name, COUNT(tl.id) AS subject_count, COALESCE(SUM(sub.units), 0) AS total_units')
            ->join('teacher_loads tl', 'tl.teacher_id = u.id' . ($activeTerm ? ' AND tl.academic_year_id = ' . (int) $activeTerm['id'] : ''), 'left')
            ->join('subjects sub', 'sub.id = tl.subject_id', 'left')
            ->where('u.role', 'teacher')
            ->where('u.is_active', 1)
            ->groupBy('u.id, u.full_name')
            ->orderBy('subject_count', 'DESC')
            ->get()
            ->getResultArray();

        $roomStatusList = $db->table('rooms r')
            ->select('r.id, r.room_code, r.room_name, r.room_type, r.capacity, r.is_active, COUNT(tl.id) AS scheduled_classes')
            ->join('teacher_loads tl', 'tl.room_id = r.id' . ($activeTerm ? ' AND tl.academic_year_id = ' . (int) $activeTerm['id'] : ''), 'left')
            ->groupBy('r.id, r.room_code, r.room_name, r.room_type, r.capacity, r.is_active')
            ->orderBy('r.room_code', 'ASC')
            ->get()
            ->getResultArray();

        return view('dashboard/index', [
            'title'                  => 'Executive Overview & Analytics',
            'totalStudents'          => $totalStudents,
            'newCount'               => $newCount,
            'transfereeCount'        => $transfereeCount,
            'oldCount'               => $oldCount,
            'enrolledCount'          => $enrolledCount,
            'pendingCount'           => $pendingCount,
            'loadsCount'             => $loadsCount,
            'totalBilled'            => $totalBilled,
            'totalCollected'         => $totalCollected,
            'receivables'            => $receivables,
            'collectionRate'         => $collectionRate,
            'deptLabels'             => $deptLabels,
            'deptCounts'             => $deptCounts,
            'projectedPipeline'      => $projectedPipeline,
            'forecastedTotalRevenue' => $forecastedTotalRevenue,
            'unenrolledStudents'     => $unenrolledStudents,
            'sectionUtilization'     => $sectionUtilization,
            'teacherWorkload'        => $teacherWorkload,
            'roomStatusList'         => $roomStatusList,
        ]);
    }
}