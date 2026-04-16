<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:students',
            'name' => 'required',
            'grade' => 'required',
            'marks' => 'required|numeric'
        ]);

        Student::create($request->all());

        return redirect('/')->with('success', 'Student Added!');
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.view', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect('/')->with('success', 'Student Updated!');
    }

    public function destroy($id)
    {
        Student::destroy($id);
        return redirect('/')->with('success', 'Student Deleted!');
    }
}
