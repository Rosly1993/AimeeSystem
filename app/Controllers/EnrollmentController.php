<?php

namespace App\Controllers;

use App\Models\AcademicYearModel;
use App\Models\EnrollmentModel;
use App\Models\GradeLevelModel;
use App\Models\ProgramModel;
use App\Models\SectionModel;
use App\Models\StudentModel;

class EnrollmentController extends BaseController
{
    protected EnrollmentModel $enrollmentModel;
    protected AcademicYearModel $academicYearModel;

    public function __construct()
    {
        $this->enrollmentModel   = new EnrollmentModel();
        $this->academicYearModel = new AcademicYearModel();
    }

    public function index()
    {
        $search = $this->request->getGet('q');
        $status = $this->request->getGet('status');
        $termId = $this->request->getGet('term_id');

        $query = $this->enrollmentModel->getEnrollmentsWithDetails(
            $search,
            $status,
            $termId ? (int) $termId : null
        );

        return view('enrollments/index', [
            'title'       => 'Enrollment Management',
            'enrollments' => $query->paginate(15),
            'pager'       => $this->enrollmentModel->pager,
            'search'      => $search,
            'status'      => $status,
            'termId'      => $termId,
            'terms'       => $this->academicYearModel->orderBy('school_year', 'DESC')->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        $terms      = $this->academicYearModel->orderBy('school_year', 'DESC')->orderBy('id', 'ASC')->findAll();
        $activeTerm = $this->academicYearModel->getActiveTerm();

        if (empty($terms)) {
            return redirect()->to('/enrollments')->with('error', 'No Academic Year/Term is configured yet.');
        }

        return view('enrollments/create', [
            'title'       => 'New Student Enrollment',
            'terms'       => $terms,
            'activeTerm'  => $activeTerm,
            'students'    => (new StudentModel())->orderBy('last_name', 'ASC')->findAll(),
            'gradeLevels' => (new GradeLevelModel())->orderBy('sort_order', 'ASC')->findAll(),
            'programs'    => (new ProgramModel())->where('is_active', 1)->orderBy('department', 'ASC')->findAll(),
            'sections'    => (new SectionModel())->orderBy('section_name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $academicYearId = (int) $this->request->getPost('academic_year_id');
        $studentId      = (int) $this->request->getPost('student_id');
        $gradeLevelId   = (int) $this->request->getPost('grade_level_id');
        $programId      = $this->request->getPost('program_id') ?: null;

        $term = $this->academicYearModel->find($academicYearId);
        if (! $term) {
            return redirect()->back()->withInput()->with('error', 'Please select a valid School Year & Semester/Term.');
        }

        // Prevent duplicate enrollment for the same student in the exact same SY & Semester
        $exists = $this->enrollmentModel
            ->where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->where('status !=', 'Cancelled')
            ->first();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', "This student is already enrolled for SY {$term['school_year']} ({$term['semester']}).");
        }

        $gradeLevel = (new GradeLevelModel())->find($gradeLevelId);
        if (! $gradeLevel) {
            return redirect()->back()->withInput()->with('error', 'Invalid grade/year level selected.');
        }

        if (in_array($gradeLevel['department'], ['Senior High', 'College']) && empty($programId)) {
            return redirect()->back()->withInput()->with('error', 'Please select a Strand (for Senior High) or Course/Program (for College).');
        }

        $student = (new StudentModel())->find($studentId);
        if (! $student) {
            return redirect()->back()->withInput()->with('error', 'Selected student record not found.');
        }

        $this->enrollmentModel->save([
            'enrollment_no'    => $this->enrollmentModel->generateEnrollmentNo(),
            'student_id'       => $studentId,
            'academic_year_id' => $academicYearId,
            'grade_level_id'   => $gradeLevelId,
            'program_id'       => in_array($gradeLevel['department'], ['Senior High', 'College']) ? $programId : null,
            'section_id'       => $this->request->getPost('section_id') ?: null,
            'enrollment_type'  => $this->request->getPost('enrollment_type') ?: $student['student_type'],
            'status'           => $this->request->getPost('status') ?: 'Pending',
            'remarks'          => $this->request->getPost('remarks') ?: null,
            'enrolled_by'      => session()->get('user_id'),
        ]);

        if (in_array($student['student_type'], ['New', 'Transferee'])) {
            (new StudentModel())->update($studentId, ['student_type' => 'Old']);
        }

        return redirect()->to('/enrollments')->with('success', "Student enrolled for SY {$term['school_year']} ({$term['semester']}).");
    }

    public function updateStatus($id)
    {
        $enrollment = $this->enrollmentModel->find($id);
        $newStatus  = $this->request->getPost('status');

        if (! $enrollment || ! in_array($newStatus, ['Pending', 'Assessed', 'Enrolled', 'Cancelled'])) {
            return redirect()->back()->with('error', 'Invalid enrollment or status.');
        }

        $this->enrollmentModel->update($id, ['status' => $newStatus]);

        return redirect()->back()->with('success', "Enrollment {$enrollment['enrollment_no']} updated to {$newStatus}.");
    }
}