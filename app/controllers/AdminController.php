<?php
class AdminController extends Controller
{

    public function students()
    {
        $userModel = $this->model('User');
        $data['students'] = $userModel->getAllByRole('student');
        $this->view('admin/students', $data);
    }

    public function teachers()
    {
        $userModel = $this->model('User');
        $data['teachers'] = $userModel->getAllByRole('teacher');
        $this->view('admin/teachers', $data);
    }

    public function addStudent()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'role' => 'student',
                'parent_id' => $_POST['parent_id'] ?? null
            ];
            $userModel = $this->model('User');
            if ($userModel->createUser($data)) {
                header('Location: ' . URL . '/admin/students');
            }
        } else {
            $userModel = $this->model('User');
            $data['parents'] = $userModel->getAllByRole('parent');
            $this->view('admin/addStudent', $data);
        }
    }
    // أضف هذا في AdminController.php

    public function addTeacher()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'role' => 'teacher',
                'parent_id' => null
            ];
            $userModel = $this->model('User');
            if ($userModel->createUser($data)) {
                header('Location: ' . URL . '/admin/teachers');
            }
        } else {
            $this->view('admin/teachers');
        }
    }

    public function deleteUser($id)
    {
        $userModel = $this->model('User');
        $userModel->delete($id);
        header('Location: ' . URL . '/admin/students');
    }

    public function grades()
    {
        $gradeModel = $this->model('Grade');
        $data['grades'] = $gradeModel->getAllGrades();
        $this->view('admin/grades', $data);
    }

    public function behaviors()
    {
        $behaviorModel = $this->model('Behavior');
        $data['behaviors'] = $behaviorModel->getAllBehaviors();
        $this->view('admin/behaviors', $data);
    }
}
