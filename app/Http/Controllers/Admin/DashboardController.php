<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\User;
use App\Models\Voucher;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents   = User::where('role', 'student')->count();
        $totalTeachers   = User::where('role', 'teacher')->count();
        $totalVouchers   = Voucher::count();
        $pendingVouchers = Voucher::where('is_paid', true)->where('is_approved', false)->count();
        $totalCerts      = Certificate::count();
        $recentStudents  = User::where('role', 'student')->latest()->take(5)->get();
        $recentVouchers  = Voucher::with('assignedTo')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalTeachers', 'totalVouchers',
            'pendingVouchers', 'totalCerts',
            'recentStudents', 'recentVouchers'
        ));
    }
}