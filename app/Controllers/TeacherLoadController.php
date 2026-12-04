<?php

namespace App\Controllers;

use App\Models\AcademicYearModel;
use App\Models\GradeLevelModel;
use App\Models\ProgramModel;
use App\Models\RoomModel;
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
        $teacherId = $role === 'teacher'
            ? (int) session()->get('user_id')
            : ($this->request->getGet('teacher_id') ? (int) $this->request->getGet('teacher_id') : null);

        $loadModel = new TeacherLoadModel();
        $terms     = (new AcademicYearModel())->orderBy('school_year', 'DESC')->orderBy('id', 'ASC')->findAll();
        $teachers  = (new UserModel())->where('role', 'teacher')->where('is_active', 1)->orderBy('full_name', 'ASC')->findAll();
        $rooms     = (new RoomModel())->where('is_active', 1)->orderBy('room_code', 'ASC')->findAll();

        // Optional Availability Checker Parameters
        $checkTerm  = $this->request->getGet('check_term');
        $checkDays  = $this->request->getGet('check_days');
        $checkStart = $this->request->getGet('check_start');
        $checkEnd   = $this->request->getGet('check_end');

        $availability = null;
        if ($checkTerm && $checkDays && $checkStart && $checkEnd && $checkStart < $checkEnd) {
            $conflicts = $loadModel->findOverlappingLoads((int) $checkTerm, $checkDays, $checkStart, $checkEnd);

            $busyTeachers = [];
            $busyRooms    = [];
            foreach ($conflicts as $c) {
                if (! empty($c['teacher_id'])) {
                    $busyTeachers[(int) $c['teacher_id']] = "{$c['subject_code']} ({$c['schedule']})";
                }
                if (! empty($c['room_id'])) {
                    $busyRooms[(int) $c['room_id']] = "{$c['subject_code']} ({$c['schedule']})";
                }
            }

            $availability = [
                'busyTeachers' => $busyTeachers,
                'busyRooms'    => $busyRooms,
                'checkTerm'    => $checkTerm,
                'checkDays'    => $checkDays,
                'checkStart'   => $checkStart,
                'checkEnd'     => $checkEnd,
            ];
        }

        return view('teacher_loads/index', [
            'title'        => 'Teacher Load & Room Availability',
            'loads'        => $loadModel->getLoadsWithDetails($termId ? (int) $termId : null, $teacherId),
            'terms'        => $terms,
            'subjects'     => (new SubjectModel())->getSubjectsWithLevel(),
            'teachers'     => $teachers,
            'rooms'        => $rooms,
            'sections'     => (new SectionModel())->orderBy('section_name', 'ASC')->findAll(),
            'gradeLevels'  => (new GradeLevelModel())->orderBy('sort_order', 'ASC')->findAll(),
            'programs'     => (new ProgramModel())->where('is_active', 1)->findAll(),
            'termId'       => $termId,
            'teacherId'    => $teacherId,
            'availability' => $availability,
        ]);
    }

    public function store()
    {
        $rules = [
            'academic_year_id' => 'required|integer',
            'subject_id'       => 'required|integer',
            'teacher_id'       => 'required|integer',
            'room_id'          => 'required|integer',
            'days'             => 'required|max_length[30]',
            'start_time'       => 'required',
            'end_time'         => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Please complete all required schedule, teacher, and room fields.');
        }

        $termId    = (int) $this->request->getPost('academic_year_id');
        $teacherId = (int) $this->request->getPost('teacher_id');
        $roomId    = (int) $this->request->getPost('room_id');
        $days      = (string) $this->request->getPost('days');
        $startTime = (string) $this->request->getPost('start_time');
        $endTime   = (string) $this->request->getPost('end_time');

        if ($startTime >= $endTime) {
            return redirect()->back()->with('error', 'End time must be later than start time.');
        }

        $loadModel = new TeacherLoadModel();
        $conflicts = $loadModel->findOverlappingLoads($termId, $days, $startTime, $endTime);

        foreach ($conflicts as $c) {
            if ((int) $c['teacher_id'] === $teacherId) {
                return redirect()->back()->with(
                    'error',
                    "TEACHER CONFLICT: {$c['teacher_name']} is already assigned to {$c['subject_code']} ({$c['schedule']}) during this slot."
                );
            }

            if ((int) $c['room_id'] === $roomId) {
                return redirect()->back()->with(
                    'error',
                    "ROOM CONFLICT: {$c['room_code']} is already occupied by {$c['subject_code']} ({$c['schedule']}) during this slot."
                );
            }
        }

        $roomRecord    = (new RoomModel())->find($roomId);
        $formattedTime = date('g:i A', strtotime($startTime)) . ' - ' . date('g:i A', strtotime($endTime));
        $scheduleLabel = "{$days} {$formattedTime}";

        $loadModel->save([
            'academic_year_id' => $termId,
            'subject_id'       => (int) $this->request->getPost('subject_id'),
            'teacher_id'       => $teacherId,
            'section_id'       => $this->request->getPost('section_id') ?: null,
            'room_id'          => $roomId,
            'days'             => $days,
            'start_time'       => $startTime,
            'end_time'         => $endTime,
            'schedule'         => $scheduleLabel,
            'room'             => $roomRecord ? "{$roomRecord['room_code']} — {$roomRecord['room_name']}" : 'TBA',
        ]);

        return redirect()->to('/teacher-loads')->with('success', "Teacher load assigned ({$scheduleLabel}) with zero schedule conflicts.");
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
            'subject_code'   => strtoupper(trim((string) $this->request->getPost('subject_code'))),
            'subject_name'   => trim((string) $this->request->getPost('subject_name')),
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