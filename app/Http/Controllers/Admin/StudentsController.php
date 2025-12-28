<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\Students;
use App\Http\Controllers\Controller;

class StudentsController extends Controller
{
    public function index()
    {
        $students = Students::all();
        return view('admin.cores.students.index', compact('students'));
    }
    public function create()
    {
        return view('admin.cores.students.create');
    }
    public function edit($id)
    {
        $students = Students::findOrFail($id);
        return view('admin.cores.students.edit', compact('students'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string|unique:students,student_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:students,email',
            'date_of_birth' => 'nullable|date',
        ]);

        Students::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|string|unique:students,student_id,' . $id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:students,email,' . $id,
            'date_of_birth' => 'nullable|date',
        ]);

        $students = Students::findOrFail($id);
        $students->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }
    public function destroy($id)
    {
        $student = Students::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
