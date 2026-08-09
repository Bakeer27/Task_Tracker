<?php

namespace App\Http\Controllers;

class TaskController extends Controller
{
    /**
     * Display the task tracker UI (data loaded via /api/tasks).
     */
    public function index()
    {
        return view('tasks.index');
    }
}
