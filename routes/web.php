<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/todos', function(){
    $toods = [
        [
            'title' => 'Learn Laravel',
            'done' => false,
            'priority' => 'high',
            'due_date' => '2024-06-30'
        ],
        [
            'title' => 'Build a Todo App',
            'done' => false,
            'priority' => 'medium',
            'due_date' => '2024-07-15'
        ],
        [
            'title' => 'Deploy to Production',
            'done' => false,
            'priority' => 'low',
            'due_date' => '2024-08-01'
        ]
    ];

    return view('todos.index', ['todos' => $toods]);
})->name('todos.index');