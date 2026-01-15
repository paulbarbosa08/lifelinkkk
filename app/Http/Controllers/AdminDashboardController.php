<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = DB::table('users')->count();

        // "Available Organs" = total rows in organdonated table
        $availableOrgans = DB::table('organdonated')->count();

        return view('dashboard.admin', compact('totalUsers', 'availableOrgans'));
    }
}
