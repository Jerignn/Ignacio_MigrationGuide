<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;


class StudentController extends Controller
{
    public function index(Student $student)
    {
        $students = Student::all();
        return view('students.students', compact('students'));
    }


     public function create()
    {
        return view('students.create');
    }


    public function store(Request $request)
    {
        $validate = request()->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required',
            'year' => 'required',
        ]);

         Student::create($validate);

     return view('students.home');

    }

    public function delete(Student $student){

        $student->delete();

        return redirect()->route('students.index');


    } 

    public function edit($id){

    $student = Student::find($id);

    return view('students.edit', compact('student'));

    }

    public function update(Request $request, $id){

      $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required',
            'year' => 'required',
        ]);

        $student = Student::find($id);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->course = $request->course;
        $student->year = $request->year;

        $student->save();

        return redirect()->route('students.index');
    
    }

       

    
}
