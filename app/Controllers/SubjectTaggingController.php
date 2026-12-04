<?php

namespace App\Controllers;

use App\Models\EnrollmentModel;
use App\Models\EnrollmentSubjectModel;
use App\Models\TeacherLoadModel;

class SubjectTaggingController extends BaseController
{
    public function index()
    {
        $enrollmentId = $this->request->getGet('enrollment_id');
        $enrollmentModel = new EnrollmentModel();

        // Fetch active enrollments (Pending, Assessed, Enrolled)
        $enrollments = $enrollmentModel->getEnrollmentsWithDetails()
            ->where('enrollments.status !=', 'Cancelled')
            ->findAll();

        $selectedEnrollment = null;
        $taggedSubjects     = [];
        $availableLoads     = [];

        if ($enrollmentId) {
            $selectedEnrollment = $enrollmentModel->getEnrollmentsWithDetails()
                ->where('enrollments.id', (int) $enrollmentId)
                ->first();

            if ($selectedEnrollment) {
                $taggedSubjects = (new EnrollmentSubjectModel())->getTaggedByEnrollment((int) $enrollmentId);

                // Fetch all teacher loads for the student's enrolled term
                $availableLoads = (new TeacherLoadModel())->getLoadsWithDetails((int) $selectedEnrollment['academic_year_id']);
            }
        }

        return view('subject_tagging/index', [
            'title'              => 'Subject Tagging',
            'enrollments'        => $enrollments,
            'selectedEnrollment' => $selectedEnrollment,
            'taggedSubjects'     => $taggedSubjects,
            'availableLoads'     => $availableLoads,
        ]);
    }

    public function tag()
    {
        $enrollmentId  = (int) $this->request->getPost('enrollment_id');
        $teacherLoadId = (int) $this->request->getPost('teacher_load_id');

        $tagModel = new EnrollmentSubjectModel();

        $exists = $tagModel
            ->where('enrollment_id', $enrollmentId)
            ->where('teacher_load_id', $teacherLoadId)
            ->first();

        if ($exists) {
            return redirect()->to('/subject-tagging?enrollment_id=' . $enrollmentId)
                ->with('error', 'That subject is already tagged to this student.');
        }

        $tagModel->save([
            'enrollment_id'   => $enrollmentId,
            'teacher_load_id' => $teacherLoadId,
        ]);

        return redirect()->to('/subject-tagging?enrollment_id=' . $enrollmentId)
            ->with('success', 'Subject tagged successfully.');
    }

    public function autoTagBlock()
    {
        $enrollmentId = (int) $this->request->getPost('enrollment_id');
        $enrollment   = (new EnrollmentModel())->find($enrollmentId);

        if (! $enrollment) {
            return redirect()->to('/subject-tagging')->with('error', 'Enrollment record not found.');
        }

        $loads    = (new TeacherLoadModel())->getLoadsWithDetails((int) $enrollment['academic_year_id']);
        $tagModel = new EnrollmentSubjectModel();
        $added    = 0;

        foreach ($loads as $load) {
            $matchesLevel   = (int) $load['grade_level_id'] === (int) $enrollment['grade_level_id'];
            $matchesProgram = empty($enrollment['program_id']) || empty($load['program_id']) || (int) $load['program_id'] === (int) $enrollment['program_id'];

            if ($matchesLevel && $matchesProgram) {
                $exists = $tagModel->where('enrollment_id', $enrollmentId)
                    ->where('teacher_load_id', $load['id'])
                    ->countAllResults();

                if ($exists === 0) {
                    $tagModel->insert([
                        'enrollment_id'   => $enrollmentId,
                        'teacher_load_id' => $load['id'],
                    ]);
                    $added++;
                }
            }
        }

        return redirect()->to('/subject-tagging?enrollment_id=' . $enrollmentId)
            ->with('success', "Block tagging complete: {$added} subject(s) added.");
    }

    public function untag($id)
    {
        $tagModel = new EnrollmentSubjectModel();
        $row      = $tagModel->find($id);

        if ($row) {
            $enrollmentId = $row['enrollment_id'];
            $tagModel->delete($id);
            return redirect()->to('/subject-tagging?enrollment_id=' . $enrollmentId)
                ->with('success', 'Subject removed from student load.');
        }

        return redirect()->to('/subject-tagging');
    }
}