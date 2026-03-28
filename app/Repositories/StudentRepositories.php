<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepositories
{
    public function getStudents()
    {
        return Student::all();
    }

    public function createStudent($data)
    {
        return Student::create($data);
    }

    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);

        return $student->delete();
    }

    // finish the update feature
}