<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;

Route::view('/', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/crear-empleado', function () {
    $employee = new Employee();
    $employee->emp_id = 1001;
    $employee->emp_firstname = 'Carlos';
    $employee->emp_lastname = 'Pérez';
    $employee->emp_birth_date = '1995-05-15';
    $employee->emp_hire_date = '2024-09-01';
    $employee->salary = 2450.50;
    $employee->save();

    return 'Empleado creado correctamente';
});
