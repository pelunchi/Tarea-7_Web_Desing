@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-6">
  <h1 class="text-2xl font-bold">My Subjects</h1>
  <button onclick="document.getElementById('addSubject').classList.remove('hidden')"
    class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">
    + New Subject
  </button>
</div>

{{-- Subject cards grid --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
@forelse($subjects as $subject)
  <a href="{{ route('subjects.show', $subject) }}"
     class="block bg-white rounded-xl border p-5 hover:shadow-md transition">
    <div class="w-4 h-4 rounded-full" 
     :style="'background-color: {{ $subject->color }}'">
</div>
    <h2 class="font-semibold text-lg">{{ $subject->name }}</h2>
    <p class="text-sm text-gray-500">{{ $subject->teacher ?? 'No teacher' }}</p>
    <div class="mt-3 flex items-center justify-between text-sm">
      <span class="text-gray-400">{{ $subject->activities_count }} activities</span>
      @if($subject->average)
        <span class="font-medium text-indigo-600">
          Avg: {{ number_format($subject->average, 1) }}
        </span>
      @endif
    </div>
  </a>
@empty
  <p class="text-gray-400 col-span-2 text-center py-10">No subjects yet.</p>
@endforelse
</div>

{{-- Modal: Add Subject --}}
<div id="addSubject" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-10">
  <form method="POST" action="{{ route('subjects.store') }}"
        class="bg-white rounded-xl p-6 w-full max-w-md space-y-4">
    @csrf
    <h2 class="font-semibold text-lg">New Subject</h2>
    <input name="name" placeholder="Subject name *" required
           class="w-full border rounded-lg px-3 py-2 text-sm">
    <input name="teacher" placeholder="Teacher (optional)"
           class="w-full border rounded-lg px-3 py-2 text-sm">
    <div class="flex items-center gap-3">
      <label class="text-sm text-gray-600">Color:</label>
      <input type="color" name="color" value="#6366f1" class="w-10 h-8 rounded cursor-pointer">
    </div>
    <div class="flex gap-3 justify-end">
      <button type="button"
        onclick="document.getElementById('addSubject').classList.add('hidden')"
        class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
      <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg">Save</button>
    </div>
  </form>
</div>
@endsection