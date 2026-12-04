<?php

namespace App\Controllers;

use App\Models\AcademicYearModel;
use App\Models\EnrollmentSubjectModel;
use App\Models\TeacherLoadModel;

class GradeController extends BaseController
{
    public function index()
    {
        $role      = (string) session()->get('role');
        $userId    = (int) session()->get('user_id');
        $termId    = $this->request->getGet('term_id');
        $teacherId = $role === 'teacher' ? $userId : null;

        $loadModel = new TeacherLoadModel();
        $loads     = $loadModel->getLoadsWithDetails($termId ? (int) $termId : null, $teacherId);

        // Attach enrolled student count per load
        $db = \Config\Database::connect();
        foreach ($loads as &$l) {
            $l['student_count'] = $db->table('enrollment_subjects es')
                ->join('enrollments e', 'e.id = es.enrollment_id')
                ->where('es.teacher_load_id', $l['id'])
                ->where('e.status !=', 'Cancelled')
                ->countAllResults();
        }
        unset($l);

        return view('grades/index', [
            'title'  => 'Grading & Class Rosters',
            'loads'  => $loads,
            'terms'  => (new AcademicYearModel())->orderBy('school_year', 'DESC')->orderBy('id', 'ASC')->findAll(),
            'termId' => $termId,
        ]);
    }

    public function show($loadId)
    {
        $role      = (string) session()->get('role');
        $userId    = (int) session()->get('user_id');
        $loadModel = new TeacherLoadModel();

        $allLoads = $loadModel->getLoadsWithDetails();
        $load     = null;
        foreach ($allLoads as $item) {
            if ((int) $item['id'] === (int) $loadId) {
                $load = $item;
                break;
            }
        }

        if (! $load) {
            return redirect()->to('/grades')->with('error', 'Class load not found.');
        }

        // Security check: Teachers can only open their own assigned loads
        if ($role === 'teacher' && (int) $load['teacher_id'] !== $userId) {
            return redirect()->to('/grades')->with('error', 'Access denied. You are not the assigned instructor for this class.');
        }

        $roster = (new EnrollmentSubjectModel())->getRosterByLoad((int) $loadId);

        return view('grades/show', [
            'title'  => "Grade Sheet — {$load['subject_code']}",
            'load'   => $load,
            'roster' => $roster,
        ]);
    }

    public function save($loadId)
    {
        $role      = (string) session()->get('role');
        $userId    = (int) session()->get('user_id');
        $loadModel = new TeacherLoadModel();
        $load      = $loadModel->find($loadId);

        if (! $load) {
            return redirect()->to('/grades')->with('error', 'Class load not found.');
        }

        if ($role === 'teacher' && (int) $load['teacher_id'] !== $userId) {
            return redirect()->to('/grades')->with('error', 'Access denied.');
        }

        $gradesInput = $this->request->getPost('grades');
        if (! is_array($gradesInput)) {
            return redirect()->back()->with('error', 'No grade rows submitted.');
        }

        $esModel = new EnrollmentSubjectModel();

        foreach ($gradesInput as $esId => $row) {
            $record = $esModel->where('id', (int) $esId)
                ->where('teacher_load_id', (int) $loadId)
                ->first();

            if (! $record) {
                continue;
            }

            $prelim  = ($row['prelim_grade'] ?? '') !== '' ? (float) $row['prelim_grade'] : null;
            $midterm = ($row['midterm_grade'] ?? '') !== '' ? (float) $row['midterm_grade'] : null;
            $finals  = ($row['final_term_grade'] ?? '') !== '' ? (float) $row['final_term_grade'] : null;
            $statusOverride = trim((string) ($row['remarks_override'] ?? ''));

            // Auto-compute Final Grade from entered period grades
            $entered = array_filter([$prelim, $midterm, $finals], static fn($v) => $v !== null);
            $finalGrade = ! empty($entered) ? round(array_sum($entered) / count($entered), 2) : null;

            if (in_array($statusOverride, ['INC', 'Dropped'])) {
                $remarks = $statusOverride;
            } elseif ($finalGrade !== null) {
                $remarks = $finalGrade >= 75.0 ? 'Passed' : 'Failed';
            } else {
                $remarks = null;
            }

            $esModel->update((int) $esId, [
                'prelim_grade'     => $prelim,
                'midterm_grade'    => $midterm,
                'final_term_grade' => $finals,
                'final_grade'      => $finalGrade,
                'remarks'          => $remarks,
            ]);
        }

        return redirect()->to('/grades/class/' . $loadId)->with('success', 'Class grades saved and final averages updated.');
    }
}