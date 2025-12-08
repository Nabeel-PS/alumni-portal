<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function manage()
    {
        return view('admin.manage');
    }

    public function invite()
    {
        return view('admin.invite');
    }
}
