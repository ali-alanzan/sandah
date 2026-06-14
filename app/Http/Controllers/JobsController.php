<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Financing;

class JobsController extends Controller
{
    public function index() {
        $jobs = Job::all();
        return view('admin.jobs.index', compact('jobs'));
    }

    public function financing() {
        $financing = Financing::all();
        return view('admin.financing.index', compact('financing'));
    }
}
