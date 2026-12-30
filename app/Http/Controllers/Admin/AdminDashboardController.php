<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quote;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
   
        public function index()
    {
        return view('admin.dashboard', [
            'users' => User::count(),
            'admins' => User::where('role','admin')->count(),
            'transporters' => User::where('role','transporter')->count(),
        ]);
    }
    }

