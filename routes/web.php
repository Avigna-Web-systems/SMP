<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('student.inputpage');
// });


Route::livewire('/','student.list')->name('student.list');
// Route::livewire('/','student.inputpage');


Route::livewire('/student/edit/{id}', 'student.editpage')->name('student.edit');

