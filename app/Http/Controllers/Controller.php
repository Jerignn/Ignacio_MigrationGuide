<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;
abstract class Controller
{
    public function create()
    {
        return view('students.create');
    }

    public function store(request $request)
    {
        $validtedData = request()->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required',
            'year' => 'required',
        ]);

        $user = Student::create([

            'name' => $request['name'],

        ]);

    return view('students.home');

    }
}
