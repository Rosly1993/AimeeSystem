<?php

namespace App\Controllers;

use App\Models\StudentModel;

class StudentController extends BaseController
{
    protected StudentModel $studentModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
    }

    public function index()
    {
        $search = $this->request->getGet('q');
        $type   = $this->request->getGet('type');

        $query = $this->studentModel->orderBy('id', 'DESC');

        if ($search) {
            $query->groupStart()
                ->like('student_no', $search)
                ->orLike('lrn', $search)
                ->orLike('first_name', $search)
                ->orLike('last_name', $search)
                ->groupEnd();
        }

        if ($type && in_array($type, ['New', 'Old', 'Transferee'])) {
            $query->where('student_type', $type);
        }

        return view('students/index', [
            'title'    => 'Student Records',
            'students' => $query->paginate(15),
            'pager'    => $this->studentModel->pager,
            'search'   => $search,
            'type'     => $type,
        ]);
    }

    public function create()
    {
        return view('students/form', [
            'title'     => 'Register Student',
            'student'   => null,
            'studentNo' => $this->studentModel->generateStudentNo(),
        ]);
    }

    public function store()
    {
        $studentType = $this->request->getPost('student_type');

        $rules = [
            'student_type'     => 'required|in_list[New,Old,Transferee]',
            'first_name'       => 'required|max_length[80]',
            'last_name'        => 'required|max_length[80]',
            'gender'           => 'required|in_list[Male,Female]',
            'birth_date'       => 'required|valid_date',
            'guardian_name'    => 'required|max_length[150]',
            'guardian_contact' => 'required|max_length[30]',
            'previous_school'  => $studentType === 'Transferee' ? 'required|max_length[150]' : 'permit_empty|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->studentModel->save([
            'student_no'           => $this->studentModel->generateStudentNo(),
            'lrn'                  => $this->request->getPost('lrn') ?: null,
            'student_type'         => $studentType,
            'first_name'           => $this->request->getPost('first_name'),
            'middle_name'          => $this->request->getPost('middle_name') ?: null,
            'last_name'            => $this->request->getPost('last_name'),
            'suffix'               => $this->request->getPost('suffix') ?: null,
            'gender'               => $this->request->getPost('gender'),
            'birth_date'           => $this->request->getPost('birth_date'),
            'contact_no'           => $this->request->getPost('contact_no') ?: null,
            'email'                => $this->request->getPost('email') ?: null,
            'address'              => $this->request->getPost('address') ?: null,
            'guardian_name'        => $this->request->getPost('guardian_name'),
            'guardian_contact'     => $this->request->getPost('guardian_contact'),
            'previous_school'      => $this->request->getPost('previous_school') ?: null,
            'last_grade_completed' => $this->request->getPost('last_grade_completed') ?: null,
        ]);

        return redirect()->to('/students')->with('success', 'Student record created successfully.');
    }

    public function edit($id)
    {
        $student = $this->studentModel->find($id);

        if (! $student) {
            return redirect()->to('/students')->with('error', 'Student not found.');
        }

        return view('students/form', [
            'title'     => 'Edit Student Record',
            'student'   => $student,
            'studentNo' => $student['student_no'],
        ]);
    }

    public function update($id)
    {
        $student = $this->studentModel->find($id);

        if (! $student) {
            return redirect()->to('/students')->with('error', 'Student not found.');
        }

        $studentType = $this->request->getPost('student_type');

        $rules = [
            'student_type'     => 'required|in_list[New,Old,Transferee]',
            'first_name'       => 'required|max_length[80]',
            'last_name'        => 'required|max_length[80]',
            'gender'           => 'required|in_list[Male,Female]',
            'birth_date'       => 'required|valid_date',
            'guardian_name'    => 'required|max_length[150]',
            'guardian_contact' => 'required|max_length[30]',
            'previous_school'  => $studentType === 'Transferee' ? 'required|max_length[150]' : 'permit_empty|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->studentModel->update($id, [
            'lrn'                  => $this->request->getPost('lrn') ?: null,
            'student_type'         => $studentType,
            'first_name'           => $this->request->getPost('first_name'),
            'middle_name'          => $this->request->getPost('middle_name') ?: null,
            'last_name'            => $this->request->getPost('last_name'),
            'suffix'               => $this->request->getPost('suffix') ?: null,
            'gender'               => $this->request->getPost('gender'),
            'birth_date'           => $this->request->getPost('birth_date'),
            'contact_no'           => $this->request->getPost('contact_no') ?: null,
            'email'                => $this->request->getPost('email') ?: null,
            'address'              => $this->request->getPost('address') ?: null,
            'guardian_name'        => $this->request->getPost('guardian_name'),
            'guardian_contact'     => $this->request->getPost('guardian_contact'),
            'previous_school'      => $this->request->getPost('previous_school') ?: null,
            'last_grade_completed' => $this->request->getPost('last_grade_completed') ?: null,
        ]);

        return redirect()->to('/students')->with('success', 'Student record updated.');
    }
}