<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\StudentModuleProgress;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $modules = Module::where('is_active', true)->orderBy('order')->get();

        // Ensure first module is always unlocked
        foreach ($modules as $index => $module) {
            $progress = StudentModuleProgress::firstOrCreate(
                ['user_id' => $user->id, 'module_id' => $module->id],
                ['is_unlocked' => $index === 0, 'is_completed' => false]
            );
            $module->progress = $progress;
        }

        $hasVoucher = $user->voucher && $user->voucher->is_approved;
        $certificate = $user->certificate;

        return view('student.dashboard', compact('modules', 'hasVoucher', 'certificate', 'user'));
    }
}
