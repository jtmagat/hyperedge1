<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::where('teacher_id', Auth::id())->orderBy('order')->get();
        return view('teacher.modules.index', compact('modules'));
    }

    public function create()
    {
        return view('teacher.modules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'order'       => 'required|integer|min:1',
        ]);

        $module = Module::create([
            'teacher_id'  => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'order'       => $request->order,
            'is_active'   => true,
            'is_locked'   => $request->order > 1,
        ]);

        return redirect()->route('teacher.modules.show', $module->id)
                         ->with('success', 'Module created! Now add lessons.');
    }

    public function show($id)
    {
        $module = Module::with(['lessons', 'quiz.questions'])
                        ->where('teacher_id', Auth::id())
                        ->findOrFail($id);
        return view('teacher.modules.show', compact('module'));
    }

    public function edit($id)
    {
        $module = Module::where('teacher_id', Auth::id())->findOrFail($id);
        return view('teacher.modules.edit', compact('module'));
    }

    public function update(Request $request, $id)
    {
        $module = Module::where('teacher_id', Auth::id())->findOrFail($id);
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'order'       => 'required|integer|min:1',
        ]);

        $module->update($request->only('title', 'description', 'order', 'is_active'));
        return redirect()->route('teacher.modules.show', $id)->with('success', 'Module updated!');
    }

    public function destroy($id)
    {
        $module = Module::where('teacher_id', Auth::id())->findOrFail($id);
        $module->delete();
        return redirect()->route('teacher.modules.index')->with('success', 'Module deleted.');
    }

    // Add a lesson (video link or file upload)
    public function addLesson(Request $request, $moduleId)
    {
        $module = Module::where('teacher_id', Auth::id())->findOrFail($moduleId);

        $request->validate([
            'title'     => 'required|string|max:255',
            'type'      => 'required|in:video,ppt,pdf',
            'video_url' => 'nullable|url|required_if:type,video',
            'file'      => 'nullable|file|mimes:pdf,ppt,pptx|max:51200|required_if:type,ppt,pdf',
            'order'     => 'required|integer|min:1',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store("modules/{$moduleId}/lessons", 'public');
        }

        Lesson::create([
            'module_id' => $moduleId,
            'title'     => $request->title,
            'type'      => $request->type,
            'file_path' => $filePath,
            'video_url' => $request->video_url,
            'order'     => $request->order,
        ]);

        return redirect()->route('teacher.modules.show', $moduleId)->with('success', 'Lesson added!');
    }

    public function deleteLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        if ($lesson->file_path) {
            Storage::disk('public')->delete($lesson->file_path);
        }
        $lesson->delete();
        return back()->with('success', 'Lesson deleted.');
    }
}
