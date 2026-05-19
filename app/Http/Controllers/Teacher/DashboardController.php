<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher      = Auth::user();
        $modules      = Module::where('teacher_id', $teacher->id)->withCount('lessons')->orderBy('order')->get();
        $totalStudents = User::where('role', 'student')->count();
        $totalQuizzes  = Quiz::whereIn('module_id', $modules->pluck('id'))->count();

        return view('teacher.dashboard', compact('modules', 'totalStudents', 'totalQuizzes', 'teacher'));
    }
}
