<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
    {
        $data = [
            'company' => 'Enterprise Manager',
            'totalEmployees' => 25,
            'totalDepartments' => 5,
            'activeEmployees' => 22,
        ];

        return view('dashboard', $data);
    }
}
