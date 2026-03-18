@extends('layouts.app')
@section('content')
<div class="flex items-center gap-3 mb-6">
<div class="w-4 h-4 rounded-full" 
     :style="'background-color: {{ $subject->color }}'">
</div>
</div>
  <h1 class="text-2xl font-bold">{{ $subject->name }}</h1>
  <span class="ml-auto text-sm text-gray-400">
    Average: <strong class="text-indigo-600">{{ number_format($subject->average ?? 0, 2) }}</strong>
  </span>
</div>

{{-- Activities grouped by type --}}
@foreach($byType as $type => $items)
  <div class="mb-8">
    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400 mb-3">
      {{ str_replace('_', ' ', $type) }}
    </h2>
    <div class="space-y-2">
    @foreach($items as $act)
      <div class="flex items-center bg-white border rounded-lg px-4 py-3 gap-4">
        <div class="flex-1">
          <p class="font-medium text-sm">{{ $act->title }}</p>
          <p class="text-xs text-gray-400">{{ $act->activity_date->format('M d, Y') }}</p>
          @if($act->notes)
            <p class="text-xs text-gray-500 italic mt-1">{{ $act->notes }}</p>
          @endif
        </div>
        <div class="text-right">
          <p class="font-bold text-indigo-600">{{ $act->grade }} / {{ $act->max_grade }}</p>
          <p class="text-xs text-gray-400">{{ $act->percentage }}%</p>
        </div>
        <!-- Edit button triggers modal -->
     <button 
          onclick="openEdit(JSON.parse(this.getAttribute('data-act')))"
          data-act='@json($act)'
          class="text-xs border rounded px-2 py-1 hover:bg-gray-50">
          Edit
    </button>
        class="text-xs border rounded px-2 py-1 hover:bg-gray-50">Edit</button>
        <!-- Delete -->
        <form method="POST"
          action="{{ route('subjects.activities.destroy', [$subject, $act]) }}"
          onsubmit="return confirm('Delete this activity?')">
          @csrf @method('DELETE')
          <button class="text-xs text-red-500 border border-red-200 rounded px-2 py-1 hover:bg-red-50">
            Delete
          </button>
        </form>
      </div>
    @endforeach
    </div>
  </div>
@endforeach

{{-- Add activity form (inline) --}}
<div class="bg-white border rounded-xl p-5 mt-8">
  <h3 class="font-semibold mb-4">+ Add Activity</h3>
  <form method="POST" action="{{ route('subjects.activities.store', $subject) }}"
        class="grid grid-cols-2 gap-3">
    @csrf
    <select name="type" required class="border rounded-lg px-3 py-2 text-sm">
      @foreach(['homework','activity','quick_test','midterm','final','project','other'] as $t)
        <option value="{{ $t }}">{{ ucfirst(str_replace('_',' ',$t)) }}</option>
      @endforeach
    </select>
    <input name="title" placeholder="Title *" required class="border rounded-lg px-3 py-2 text-sm">
    <input name="grade" type="number" step="0.01" placeholder="Grade *" required class="border rounded-lg px-3 py-2 text-sm">
    <input name="max_grade" type="number" step="0.01" value="10" placeholder="Max grade" required class="border rounded-lg px-3 py-2 text-sm">
    <input name="activity_date" type="date" required class="border rounded-lg px-3 py-2 text-sm">
    <input name="notes" placeholder="Notes (optional)" class="border rounded-lg px-3 py-2 text-sm">
    <div class="col-span-2 flex justify-end">
      <button class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm">Save Activity</button>
    </div>
  </form>
</div>

{{-- Edit modal (populated via JS) --}}
<div id="editModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-10">
  <form id="editForm" method="POST" class="bg-white rounded-xl p-6 w-full max-w-md space-y-3">
    @csrf @method('PATCH')
    <h2 class="font-semibold text-lg">Edit Activity</h2>
    <select name="type" id="eType" required class="w-full border rounded-lg px-3 py-2 text-sm">
      @foreach(['homework','activity','quick_test','midterm','final','project','other'] as $t)
        <option value="{{ $t }}">{{ ucfirst(str_replace('_',' ',$t)) }}</option>
      @endforeach
    </select>
    <input name="title" id="eTitle" required class="w-full border rounded-lg px-3 py-2 text-sm">
    <div class="grid grid-cols-2 gap-3">
      <input name="grade" id="eGrade" type="number" step="0.01" required class="border rounded-lg px-3 py-2 text-sm">
      <input name="max_grade" id="eMax" type="number" step="0.01" required class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <input name="activity_date" id="eDate" type="date" required class="w-full border rounded-lg px-3 py-2 text-sm">
    <input name="notes" id="eNotes" placeholder="Notes" class="w-full border rounded-lg px-3 py-2 text-sm">
    <div class="flex gap-3 justify-end">
      <button type="button" onclick="closeEdit()" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
      <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg">Update</button>
    </div>
  </form>
</div>

<script>
const base = "{{ url('subjects/' . $subject->id . '/activities') }}";
function openEdit(act) {
  document.getElementById('editForm').action = base + '/' + act.id;
  document.getElementById('eType').value  = act.type;
  document.getElementById('eTitle').value = act.title;
  document.getElementById('eGrade').value = act.grade;
  document.getElementById('eMax').value   = act.max_grade;
  document.getElementById('eDate').value  = act.activity_date;
  document.getElementById('eNotes').value = act.notes ?? '';
  document.getElementById('editModal').classList.remove('hidden');
}
function closeEdit() { document.getElementById('editModal').classList.add('hidden'); }
</script>
@endsection