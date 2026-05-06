<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// employees routes
Route::prefix('employees')->group(function () {

    Route::get('/', function () {
        return view('employees.employees');
    })->name('employees.index');

    Route::get('/holidays', function () {
        return view('employees.holidays');
    })->name('holidays.index');

    Route::get('/leaves', function () {
        return view('employees.leaves');
    })->name('leaves.admin');

    Route::get('/leaves-employee', function () {
        return view('employees.leaves-employee');
    })->name('leaves.employee');

    Route::get('/leaves-setting', function () {
        return view('employees.leaves-setting');
    })->name('leaves.settings');

    Route::get('/attendance', function () {
        return view('employees.attendance');
    })->name('attendance.admin');

    Route::get('/attendance-employee', function () {
        return view('employees.attendance-employee');
    })->name('attendance.employee');

    Route::get('/departments', function () {
        return view('employees.departments');
    })->name('departments.index');

    Route::get('/designations', function () {
        return view('employees.designations');
    })->name('designations.index');

    Route::get('/timesheet', function () {
        return view('employees.timesheet');
    })->name('timesheet.index');

    Route::get('/shift-schedule', function () {
        return view('employees.shift-scheduling');
    })->name('shift.index');

    Route::get('/shift-list', function () {
        return view('employees.shift-list');
    })->name('shift.list');

    Route::get('/overtime', function () {
        return view('employees.overtime');
    })->name('overtime.index');
});

// Clients Routes

Route::prefix('clients')->group(function (){

    Route::get('/', function () {
        return view('clients.clients');
    })->name('clients');

    Route::get('/chat', function () {
        return view('clients.chat');
    })->name('chat');

    Route::get('/profile', function () {
        return view('clients.client-profile');
    })->name('client.profile');

});

// projects routes

Route::prefix('projects')->group(function (){

    Route::get('/', function () {
        return view('projects.projects');
    })->name('projects');

    Route::get('/tasks', function () {
        return view('projects.task');
    })->name('tasks');

    Route::get('/task-board', function () {
        return view('projects.task-board');
    })->name('task.board');

    Route::get('/task-view', function () {
        return view('projects.project-view');
    })->name('task.view');

}); 

// Leads
Route::prefix('leads')->group(function (){

    Route::get('/', function () {
        return view('leads.leads');
    })->name('leads');
});

// tickets Routes

Route::prefix('tickets')->group(function (){

    Route::get('/', function () {
        return view('tickets.tickets');
    })->name('tickets');

});

