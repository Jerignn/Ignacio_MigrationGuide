<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


Route::get('/home', function () {
    return view('students.home');
});



Route::get('/create', [StudentController::class, 'create'])->name('students.create');

Route::post('/store', [StudentController::class, 'store'])->name('students.store');

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::post('/students/{student}', [StudentController::class, 'index'])->name('students.index');

Route::delete('/students/{student}', [StudentController::class, 'delete'])->name('students.delete');

Route::get('students/{student}/edit', [StudentController::class, 'edit'])->name('student.edit');

Route::put('/students/{student}', [StudentController::class, 'update'])->name('student.update');

