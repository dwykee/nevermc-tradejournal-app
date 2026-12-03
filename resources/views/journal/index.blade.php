@extends('layouts.app')
@section('title', 'Journal')
​
@section('page-title', 'Journal')

@section('content')
<div class="max-w-6xl mx-auto px-0 sm:px-2 lg:px-6 py-2 sm:py-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold text-white">Journal</h1>
            <p class="text-xs sm:text-sm text-white/50 mt-1">Review your mindset, mistakes and lessons from every trading session.</p>
        </div>
        <button type="button" onclick="openEntryModal()"
            class="inline-flex items-center justify-center liquid-btn-primary text-white text-xs font-medium px-4 py-2.5 sm:py-2 rounded-xl transition w-full sm:w-auto shrink-0">
            + New Entry
        </button>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 mb-5">
        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">Entries</p>
            <h2 class="text-xl sm:text-2xl font-semibold text-white mt-1.5 sm:mt-2">{{ $stats['entries'] }}</h2>
        </div>
        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">Lessons</p>
            <h2 class="text-xl sm:text-2xl font-semibold text-blue-400 mt-1.5 sm:mt-2">{{ $stats['lessons'] }}</h2>
        </div>
        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">Mistakes Logged</p>
            <h2 class="text-xl sm:text-2xl font-semibold text-red-400 mt-1.5 sm:mt-2">{{ $stats['mistakes'] }}</h2>
        </div>
        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">Winning Days</p>
            <h2 class="text-xl sm:text-2xl font-semibold text-emerald-400 mt-1.5 sm:mt-2">{{ $stats['winning'] }}</h2>
        </div>
    </div>

    {{-- Entries --}}
    <div class="liquid-glass rounded-2xl overflow-hidden">
        <div class="px-4 sm:px-5 py-3.5 border-b border-white/[0.08]">
            <h3 class="text-sm font-medium text-white">Journal Entries</h3>
            <p class="text-xs text-white/40 mt-1">Daily reflections and trading psychology notes.</p>
        </div>

        @if($entries->count() > 0)
            <div class="divide-y divide-white/[0.04]">
                @foreach($entries as $entry)
                <div class="px-4 sm:px-5 py-4 hover:bg-white/[0.02] transition">
                    <div class="flex items-start justify-between gap-3 sm:gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h4 class="text-sm font-medium text-white">{{ $entry->title ?: 'Untitled entry' }}</h4>
                                @if($entry->mood)
                                <span class="text-[11px] px-2 py-0.5 rounded-md bg-white/[0.06] text-white/70">{{ $entry->mood }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-white/40 mt-0.5">{{ optional($entry->date)->format('d M Y') }}</p>

                            @if($entry->image)
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($entry->image) }}" target="_blank" class="block">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($entry->image) }}" alt="Journal image"
                                     class="mt-3 rounded-lg border border-white/[0.06] w-full sm:w-auto max-h-48 object-cover">
                            </a>
                            @endif
​
                            <div class="mt-3 space-y-3">
                                @if($entry->went_well)
                                <div>
                                    <p class="text-[10px] uppercase tracking-wide text-emerald-400/80 mb-0.5">What went well</p>
                                    <p class="text-sm text-white/70 whitespace-pre-line">{{ $entry->went_well }}</p>
                                </div>
                                @endif
                                @if($entry->went_wrong)
                                <div>
                                    <p class="text-[10px] uppercase tracking-wide text-red-400/80 mb-0.5">What went wrong</p>
                                    <p class="text-sm text-white/70 whitespace-pre-line">{{ $entry->went_wrong }}</p>
                                </div>
                                @endif
                                @if($entry->lessons)
                                <div>
                                    <p class="text-[10px] uppercase tracking-wide text-blue-400/80 mb-0.5">Lessons learned</p>
                                    <p class="text-sm text-white/70 whitespace-pre-line">{{ $entry->lessons }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        <form method="POST" action="{{ route('journal.destroy', $entry->id) }}"
                              onsubmit="return confirm('Delete this entry?');" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-400/70 hover:text-red-400 transition">Delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
​
            @if($entries->hasPages())
            <div class="px-5 py-3 border-t border-white/[0.06]">
                {{ $entries->links() }}
            </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="py-10 px-6 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-blue-500/10 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 20h9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-white">No journal entries yet</h2>
                <p class="text-sm text-white/50 mt-2 max-w-sm mx-auto">Record emotions, mistakes and lessons from your trades to improve consistency.</p>
                <button type="button" onclick="openEntryModal()"
                        class="inline-flex mt-5 liquid-btn-primary text-white text-sm font-medium px-5 py-2.5 rounded-xl transition">
                    + Create First Entry
                </button>
            </div>
        @endif
    </div>
</div>
​
{{-- New Entry Modal --}}
<div id="entryModal" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="absolute inset-0 bg-black/65 backdrop-blur-xs" onclick="closeEntryModal()"></div>
    <div class="relative w-full max-w-2xl liquid-glass liquid-sheet-enter rounded-t-3xl sm:rounded-2xl p-4 sm:p-6 max-h-[88vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-white">New Journal Entry</h3>
            <button type="button" onclick="closeEntryModal()" class="text-white/40 hover:text-white text-2xl leading-none">&times;</button>
        </div>
​
        @if($errors->any())
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
​
        <form method="POST" action="{{ route('journal.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs text-white/40 mb-2">Screenshot / Image (optional)</label>
                    <label for="journalImage"
                           class="flex flex-col items-center justify-center w-full min-h-[160px] border-2 border-dashed border-white/[0.12] rounded-xl cursor-pointer bg-white/[0.02] hover:bg-white/[0.04] hover:border-blue-500/40 transition p-4">
                        <div id="uploadPlaceholder" class="flex flex-col items-center justify-center text-center">
                            <div class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v12m0-12l-4 4m4-4l4 4"/>
                                </svg>
                            </div>
                            <p class="text-sm text-white/70"><span class="text-blue-400 font-medium">Click to upload</span> a screenshot</p>
                            <p class="text-[11px] text-white/30 mt-1">PNG or JPG, up to 5MB</p>
                        </div>
                        <img id="imagePreview" class="hidden max-h-44 rounded-lg object-contain" alt="Preview">
                        <p id="imageFileName" class="hidden text-[11px] text-white/40 mt-2"></p>
                        <input id="journalImage" type="file" name="image" accept="image/*" class="hidden" onchange="previewJournalImage(event)">
                    </label>
                </div>
                <div>
                    <label class="block text-xs text-white/40 mb-2">Date</label>
                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                           class="w-full bg-white/[0.03] border border-white/[0.06] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500/50">
                </div>
                <div>
                    <label class="block text-xs text-white/40 mb-2">Emotional state</label>
                    <select name="mood"
                            class="w-full bg-white/[0.03] border border-white/[0.06] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500/50">
                        <option value="">Select mood</option>
                        <option value="Calm">Calm</option>
                        <option value="Confident">Confident</option>
                        <option value="Disciplined">Disciplined</option>
                        <option value="Neutral">Neutral</option>
                        <option value="Anxious">Anxious</option>
                        <option value="Frustrated">Frustrated</option>
                        <option value="Fearful">Fearful</option>
                        <option value="Greedy">Greedy</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs text-white/40 mb-2">Title (optional)</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Morning session review"
                           class="w-full bg-white/[0.03] border border-white/[0.06] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500/50">
                </div>
                <div>
                    <label class="block text-xs text-white/40 mb-2">What went well?</label>
                    <textarea name="went_well" rows="3"
                              class="w-full bg-white/[0.03] border border-white/[0.06] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500/50">{{ old('went_well') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-white/40 mb-2">What went wrong?</label>
                    <textarea name="went_wrong" rows="3"
                              class="w-full bg-white/[0.03] border border-white/[0.06] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500/50">{{ old('went_wrong') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-white/40 mb-2">Lessons learned</label>
                    <textarea name="lessons" rows="3"
                              class="w-full bg-white/[0.03] border border-white/[0.06] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500/50">{{ old('lessons') }}</textarea>
                </div>
            </div>
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 mt-5">
                <button type="button" onclick="closeEntryModal()"
                        class="w-full sm:w-auto px-4 py-2.5 sm:py-2 text-sm text-white/60 hover:text-white border border-white/[0.08] rounded-lg transition">
                    Cancel
                </button>
                <button type="submit"
                        class="w-full sm:w-auto liquid-btn-primary text-white text-sm font-medium px-5 py-2.5 sm:py-2 rounded-xl transition">
                    Save Entry
                </button>
            </div>
        </form>
    </div>
</div>
​
<script>
    function openEntryModal() { document.getElementById('entryModal').classList.remove('hidden'); }
    function closeEntryModal() { document.getElementById('entryModal').classList.add('hidden'); }
    function previewJournalImage(e) {
        var file = e.target.files[0];
        var preview = document.getElementById('imagePreview');
        var placeholder = document.getElementById('uploadPlaceholder');
        var nameEl = document.getElementById('imageFileName');
        if (!file) { return; }
        var reader = new FileReader();
        reader.onload = function (ev) {
            preview.src = ev.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            nameEl.textContent = file.name;
            nameEl.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>
@if($errors->any())
<script>document.addEventListener('DOMContentLoaded', function () { openEntryModal(); });</script>
@endif
@endsection
​