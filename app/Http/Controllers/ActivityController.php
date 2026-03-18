<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
   public function store(Request $request, Subject $subject)
{
    $data = $request->validate([
        'type'          => 'required|in:homework,activity,quick_test,midterm,final,project,other',
        'title'         => 'required|string|max:120',
        'grade'         => 'required|numeric|min:0',
        'max_grade'     => 'required|numeric|min:0.1',
        'activity_date' => 'required|date',
        'notes'         => 'nullable|string|max:500',
    ]);
    $subject->activities()->create($data);
    return redirect()->route('subjects.show', $subject)
                    ->with('success', 'Activity added!');
}

public function update(Request $request, Subject $subject, Activity $activity)
{
    $data = $request->validate([
        'type'          => 'required|in:homework,activity,quick_test,midterm,final,project,other',
        'title'         => 'required|string|max:120',
        'grade'         => 'required|numeric|min:0',
        'max_grade'     => 'required|numeric|min:0.1',
        'activity_date' => 'required|date',
        'notes'         => 'nullable|string|max:500',
    ]);
    $activity->update($data);
    return redirect()->route('subjects.show', $subject)
                    ->with('success', 'Activity updated!');
}

public function destroy(Subject $subject, Activity $activity)
{
    $activity->delete();
    return back()->with('success', 'Activity deleted.');
}
}
