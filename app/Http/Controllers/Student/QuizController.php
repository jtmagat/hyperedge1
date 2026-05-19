<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\StudentModuleProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class QuizController extends Controller
{
    public function show($quizId)
    {
        $quiz      = Quiz::with('questions')->findOrFail($quizId);
        $questions = $quiz->randomize ? $quiz->questions->shuffle() : $quiz->questions;
        $user      = Auth::user();

        $attemptCount = QuizAttempt::where('user_id', $user->id)
                                    ->where('quiz_id', $quizId)
                                    ->count();

        return view('student.quiz', compact('quiz', 'questions', 'attemptCount'));
    }

    public function submit(Request $request, $quizId)
    {
        $quiz      = Quiz::with('questions')->findOrFail($quizId);
        $user      = Auth::user();
        $score     = 0;

        foreach ($quiz->questions as $question) {
            $answer = $request->input("answers.{$question->id}");
            if ($answer === $question->correct_answer) {
                $score += $question->points;
            }
        }

        $passed       = $score >= $quiz->passing_score;
        $attemptCount = QuizAttempt::where('user_id', $user->id)->where('quiz_id', $quizId)->count();

        QuizAttempt::create([
            'user_id'        => $user->id,
            'quiz_id'        => $quizId,
            'score'          => $score,
            'total_points'   => $quiz->total_points,
            'passed'         => $passed,
            'attempt_number' => $attemptCount + 1,
            'started_at'     => now(),
            'submitted_at'   => now(),
        ]);

        if ($passed) {
            if ($quiz->type === 'module_assessment' && $quiz->module_id) {
                $this->unlockNextModule($user->id, $quiz->module_id);
            }

            if ($quiz->type === 'final_exam') {
                $this->issueCertificate($user);
            }
        }

        return redirect()->route('student.quiz.result', $quizId)
                         ->with(['score' => $score, 'passed' => $passed, 'total' => $quiz->total_points]);
    }

    public function result($quizId)
    {
        $quiz  = Quiz::findOrFail($quizId);
        $score = session('score');
        $passed = session('passed');
        $total  = session('total');

        return view('student.quiz-result', compact('quiz', 'score', 'passed', 'total'));
    }

    private function unlockNextModule($userId, $currentModuleId)
    {
        $current = Module::find($currentModuleId);

        // Mark current as completed
        StudentModuleProgress::where('user_id', $userId)
                              ->where('module_id', $currentModuleId)
                              ->update(['is_completed' => true, 'completed_at' => now()]);

        // Find and unlock next module
        $next = Module::where('order', '>', $current->order)
                       ->where('is_active', true)
                       ->orderBy('order')
                       ->first();

        if ($next) {
            StudentModuleProgress::updateOrCreate(
                ['user_id' => $userId, 'module_id' => $next->id],
                ['is_unlocked' => true]
            );
        }
    }

    private function issueCertificate($user)
    {
        if ($user->certificate) return; // already issued

        $code = strtoupper(Str::random(3)) . '-' . random_int(100000, 999999);

        $cert = Certificate::create([
            'user_id'          => $user->id,
            'certificate_code' => $code,
            'issued_at'        => now(),
        ]);

        // Send certificate email
        Mail::raw(
            "Congratulations, {$user->full_name}!\n\nYou have successfully passed the HyperEdge Academy HTML Certification.\n\nYour Certificate Code: {$code}\n\nKeep learning!",
            function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('🎓 HyperEdge Academy — Your Certificate is Ready!');
            }
        );

        $cert->update(['email_sent' => true]);
    }
}
