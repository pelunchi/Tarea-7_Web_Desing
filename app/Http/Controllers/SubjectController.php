<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
{
    $subjects = Subject::withCount('activities')
                       ->latest()->get();
    return view('subjects.index', compact('subjects'));
}

public function show(Subject $subject)
{
    $activities = $subject->activities()
                          ->orderBy('activity_date', 'desc')
                          ->get();
    $byType = $activities->groupBy('type');
    return view('subjects.show',
        compact('subject', 'activities', 'byType'));
}

public function store(Request $request)
{
    $request->validate([
        'name'    => 'required|string|max:120',
        'teacher' => 'nullable|string|max:120',
        'color'   => 'nullable|string|size:7',
    ]);
    Subject::create($request->only('name','teacher','color'));
    return redirect()->route('subjects.index')
                    ->with('success', 'Subject created!');
}

public function update(Request $request, Subject $subject)
{
    $request->validate(['name'=>'required|string|max:120']);
    $subject->update($request->only('name','teacher','color'));
    return back()->with('success', 'Subject updated!');
}

public function destroy(Subject $subject)
{
    $subject->delete(); // activities cascade-deleted via migration
    return redirect()->route('subjects.index')
                    ->with('success', 'Subject deleted.');
}
}
