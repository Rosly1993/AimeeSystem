<?php

namespace App\Controllers;

use App\Models\AcademicYearModel;
use App\Models\GradeLevelModel;
use App\Models\ProgramModel;
use App\Models\RoomModel;
use App\Models\SectionModel;

class AcademicSetupController extends BaseController
{
    public function index()
    {
        $sectionModel = new SectionModel();
        $sections = $sectionModel->select('sections.*, grade_levels.department, grade_levels.level_name, programs.code AS program_code')
            ->join('grade_levels', 'grade_levels.id = sections.grade_level_id')
            ->join('programs', 'programs.id = sections.program_id', 'left')
            ->orderBy('grade_levels.sort_order', 'ASC')
            ->orderBy('sections.section_name', 'ASC')
            ->findAll();

        return view('academic_setup/index', [
            'title'       => 'Academic Setup',
            'terms'       => (new AcademicYearModel())->orderBy('school_year', 'DESC')->orderBy('id', 'ASC')->findAll(),
            'gradeLevels' => (new GradeLevelModel())->orderBy('sort_order', 'ASC')->findAll(),
            'programs'    => (new ProgramModel())->orderBy('department', 'ASC')->orderBy('code', 'ASC')->findAll(),
            'sections'    => $sections,
            'rooms'       => (new RoomModel())->orderBy('room_code', 'ASC')->findAll(),
        ]);
    }

    public function storeTerm()
    {
        $sy  = trim((string) $this->request->getPost('school_year'));
        $sem = $this->request->getPost('semester');

        if (! $sy || ! in_array($sem, ['Full Year', '1st Semester', '2nd Semester', 'Summer'])) {
            return redirect()->back()->with('error', 'Please enter a valid School Year and Semester.');
        }

        $model  = new AcademicYearModel();
        $exists = $model->where('school_year', $sy)->where('semester', $sem)->first();
        if ($exists) {
            return redirect()->back()->with('error', "SY {$sy} ({$sem}) already exists.");
        }

        $model->save([
            'school_year' => $sy,
            'semester'    => $sem,
            'is_active'   => 0,
        ]);

        return redirect()->to('/academic-setup')->with('success', "SY {$sy} ({$sem}) added.");
    }

    public function activateTerm($id)
    {
        $model = new AcademicYearModel();
        $term  = $model->find($id);

        if (! $term) {
            return redirect()->back()->with('error', 'Academic term not found.');
        }

        $model->where('id >', 0)->set(['is_active' => 0])->update();
        $model->update($id, ['is_active' => 1]);

        return redirect()->to('/academic-setup')->with('success', "Active term switched to SY {$term['school_year']} ({$term['semester']}).");
    }

    public function storeProgram()
    {
        $rules = [
            'department' => 'required|in_list[Senior High,College]',
            'code'       => 'required|max_length[20]|is_unique[programs.code]',
            'name'       => 'required|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new ProgramModel())->save([
            'department' => $this->request->getPost('department'),
            'code'       => strtoupper(trim((string) $this->request->getPost('code'))),
            'name'       => trim((string) $this->request->getPost('name')),
            'is_active'  => 1,
        ]);

        return redirect()->to('/academic-setup')->with('success', 'Strand / Course program added.');
    }

    public function toggleProgram($id)
    {
        $model   = new ProgramModel();
        $program = $model->find($id);

        if ($program) {
            $model->update($id, ['is_active' => $program['is_active'] ? 0 : 1]);
        }

        return redirect()->to('/academic-setup')->with('success', 'Program status updated.');
    }

    public function storeSection()
    {
        $rules = [
            'grade_level_id' => 'required|integer',
            'section_name'   => 'required|max_length[80]',
            'max_capacity'   => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Please fill out all required section fields.');
        }

        (new SectionModel())->save([
            'grade_level_id' => $this->request->getPost('grade_level_id'),
            'program_id'     => $this->request->getPost('program_id') ?: null,
            'section_name'   => trim((string) $this->request->getPost('section_name')),
            'max_capacity'   => (int) $this->request->getPost('max_capacity'),
        ]);

        return redirect()->to('/academic-setup')->with('success', 'Class section created.');
    }

    public function storeRoom()
    {
        $rules = [
            'room_code' => 'required|max_length[30]|is_unique[rooms.room_code]',
            'room_name' => 'required|max_length[100]',
            'room_type' => 'required|in_list[Lecture Room,Computer Lab,Science Lab,Daycare / Playroom,Gym / Court]',
            'capacity'  => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new RoomModel())->save([
            'room_code' => strtoupper(trim((string) $this->request->getPost('room_code'))),
            'room_name' => trim((string) $this->request->getPost('room_name')),
            'room_type' => $this->request->getPost('room_type'),
            'capacity'  => (int) $this->request->getPost('capacity'),
            'is_active' => 1,
        ]);

        return redirect()->to('/academic-setup')->with('success', 'Campus room added.');
    }

    public function toggleRoom($id)
    {
        $model = new RoomModel();
        $room  = $model->find($id);

        if ($room) {
            $model->update($id, ['is_active' => $room['is_active'] ? 0 : 1]);
        }

        return redirect()->to('/academic-setup')->with('success', 'Room status updated.');
    }
}