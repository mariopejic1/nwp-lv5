<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $locale = Session::get('locale', config('app.locale'));
        App::setLocale($locale);

        $tasks = Task::where('user_id', Auth::id())->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request)
    {
        $locale = Session::get('locale', config('app.locale'));
        App::setLocale($locale);

        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $locale = Session::get('locale', config('app.locale'));
        App::setLocale($locale);

        $request->validate([
            'title_hr' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description' => 'required|string',
            'study_type' => 'required|in:stručni,preddiplomski,diplomski',
        ]);

        Task::create([
            'title_hr' => $request->title_hr,
            'title_en' => $request->title_en,
            'description' => $request->description,
            'study_type' => $request->study_type,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tasks.index')->with('success', __('tasks.submit') . ' - ' . __('tasks.add_task'));
    }

    public function available()
    {
        $tasks = Task::whereNull('accepted_student_id')->get();
        return view('tasks.available', compact('tasks'));
    }

    public function apply(Task $task)
    {
        $user = Auth::user();

        if($user->role !== 'student'){
            abort(403, 'Samo studenti se mogu prijaviti.');
        }

        if($task->accepted_student_id){
            return redirect()->back()->with('error', 'Tema je već zauzeta.');
        }

        $task->students()->syncWithoutDetaching($user->id);

        return redirect()->back()->with('success', 'Uspješno ste se prijavili na temu.');
    }

    public function applicants(Task $task)
    {
        if(Auth::id() !== $task->user_id){
            abort(403, 'Nisi vlasnik ovog rada.');
        }

        $students = $task->students; 
        $acceptedStudent = $task->acceptedStudent; 

        return view('tasks.applicants', compact('task', 'students', 'acceptedStudent'));
    }

    public function accept(Task $task, User $student)
{
    if (Auth::id() !== $task->user_id) {
        abort(403, 'Nisi vlasnik ovog rada.');
    }

    if ($task->accepted_student_id) {
        return redirect()->back()->with('error', 'Tema je već zauzeta.');
    }

    $task->accepted_student_id = $student->id;
    $task->save();

    return redirect()->back()->with('success', 'Student je prihvaćen za ovu temu.');
}

    public function applicantsList()
    {
        $tasks = Task::where('user_id', Auth::id())->with('students', 'acceptedStudent')->get();
        return view('tasks.applicantsList', compact('tasks'));
    }

}
