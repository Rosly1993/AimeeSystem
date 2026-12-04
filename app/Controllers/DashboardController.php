<?php

namespace App\Controllers;

use App\Models\AcademicYearModel;
use App\Models\EnrollmentModel;
use App\Models\PaymentModel;
use App\Models\SectionModel;
use App\Models\StudentAssessmentModel;
use App\Models\StudentModel;
use App\Models\TeacherLoadModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $role = session()->get('role');

        if ($role === 'student') {
            return view('dashboard/index', ['title' => 'Student Overview']);
        }

        $db = \Config\Database::connect();

        // 1. Core KPI Metrics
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

        // 2. Descriptive: Enrollment Distribution by Department (Daycare to College)
        $deptRows = $db->table('grade_levels gl')
            ->select('gl.department, COUNT(e.id) AS total')
            ->join('enrollments e', "e.grade_level_id = gl.id AND e.status != 'Cancelled'", 'left')
            ->groupBy('gl.department')
            ->orderBy('MIN(gl.sort_order)', 'ASC')
            ->get()
            ->getResultArray();

        $deptLabels = array_column($deptRows, 'department');
        $deptCounts = array_map('intval', array_column($deptRows, 'total'));

        // 3. Descriptive: Monthly Cash Collection Trend (Last 6 Months)
        $monthlyRows = $db->table('payments')
            ->select("DATE_FORMAT(payment_date, '%b %Y') AS month_label, DATE_FORMAT(payment_date, '%Y-%m') AS ym, SUM(amount_paid) AS total")
            ->groupBy('ym, month_label')
            ->orderBy('ym', 'ASC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $monthLabels = array_column($monthlyRows, 'month_label');
        $monthTotals = array_map('floatval', array_column($monthlyRows, 'total'));

        // 4. Predictive / Forecasting: Projected Revenue from Unassessed Pending Enrollments
        $avgAssessment   = $enrolledCount > 0 && $totalBilled > 0 ? ($totalBilled / max(1, (new StudentAssessmentModel())->countAllResults())) : 12000.00;
        $projectedPipeline = $pendingCount * $avgAssessment;
        $forecastedTotalRevenue = $totalBilled + $projectedPipeline;

        // 5. Predictive / Retention Watchlist: Students in master records with NO active enrollment yet
        $unenrolledStudents = $db->table('students s')
            ->select('s.id, s.student_no, s.first_name, s.last_name, s.student_type, s.guardian_contact')
            ->join('enrollments e', "e.student_id = s.id AND e.status != 'Cancelled'", 'left')
            ->where('e.id IS NULL')
            ->orderBy('s.id', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        // 6. Operational Alert: Section Capacity Utilization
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
            'monthLabels'            => $monthLabels,
            'monthTotals'            => $monthTotals,
            'projectedPipeline'      => $projectedPipeline,
            'forecastedTotalRevenue' => $forecastedTotalRevenue,
            'unenrolledStudents'     => $unenrolledStudents,
            'sectionUtilization'     => $sectionUtilization,
        ]);
    }
}