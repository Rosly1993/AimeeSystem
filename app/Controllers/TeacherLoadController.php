<?php

namespace App\Controllers;

use App\Models\AcademicYearModel;
use App\Models\GradeLevelModel;
use App\Models\ProgramModel;
use App\Models\SectionModel;
use App\Models\SubjectModel;
use App\Models\TeacherLoadModel;
use App\Models\UserModel;

class TeacherLoadController extends BaseController
{
    public function index()
    {
        $role      = session()->get('role');
        $termId    = $this->request->getGet('term_id');
        $teacherId = $role === 'teacher' ? (int) session()->get('user_id') : ($this->request->getGet('teacher_id') ? (int) $this->request->getGet('teacher_id') : null);

        $loadModel = new TeacherLoadModel();

        return view('teacher_loads/index', [
            'title'       => 'Teacher Load Assigning',
            'loads'       => $loadModel->getLoadsWithDetails($termId ? (int) $termId : null, $teacherId),
            'terms'       => (new AcademicYearModel())->orderBy('school_year', 'DESC')->orderBy('id', 'ASC')->findAll(),
            'subjects'    => (new SubjectModel())->getSubjectsWithLevel(),
            'teachers'    => (new UserModel())->where('role', 'teacher')->where('is_active', 1)->orderBy('full_name', 'ASC')->findAll(),
            'sections'    => (new SectionModel())->orderBy('section_name', 'ASC')->findAll(),
            'gradeLevels' => (new GradeLevelModel())->orderBy('sort_order', 'ASC')->findAll(),
            'programs'    => (new ProgramModel())->where('is_active', 1)->findAll(),
            'termId'      => $termId,
            'teacherId'   => $teacherId,
        ]);
    }

    public function store()
    {
        $rules = [
            'academic_year_id' => 'required|integer',
            'subject_id'       => 'required|integer',
            'teacher_id'       => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Please select a School Year/Term, Subject, and Teacher.');
        }

        (new TeacherLoadModel())->save([
            'academic_year_id' => $this->request->getPost('academic_year_id'),
            'subject_id'       => $this->request->getPost('subject_id'),
            'teacher_id'       => $this->request->getPost('teacher_id'),
            'section_id'       => $this->request->getPost('section_id') ?: null,
            'schedule'         => $this->request->getPost('schedule') ?: 'TBA',
            'room'             => $this->request->getPost('room') ?: 'TBA',
        ]);

        return redirect()->to('/teacher-loads')->with('success', 'Teacher load assigned successfully.');
    }

    public function storeSubject()
    {
        $rules = [
            'subject_code'   => 'required|max_length[30]',
            'subject_name'   => 'required|max_length[150]',
            'units'          => 'required|decimal',
            'grade_level_id' => 'required|integer',
            'semester'       => 'required|in_list[Full Year,1st Semester,2nd Semester,Summer]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Please complete all required subject fields.');
        }

        (new SubjectModel())->save([
            'subject_code'   => strtoupper(trim($this->request->getPost('subject_code'))),
            'subject_name'   => trim($this->request->getPost('subject_name')),
            'units'          => $this->request->getPost('units'),
            'grade_level_id' => $this->request->getPost('grade_level_id'),
            'program_id'     => $this->request->getPost('program_id') ?: null,
            'semester'       => $this->request->getPost('semester'),
        ]);

        return redirect()->to('/teacher-loads')->with('success', 'New subject added to curriculum catalog.');
    }

    public function delete($id)
    {
        (new TeacherLoadModel())->delete($id);
        return redirect()->to('/teacher-loads')->with('success', 'Teacher load removed.');
    }
}