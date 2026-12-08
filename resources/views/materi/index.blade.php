@extends('layouts.app')

@section('title', 'Materi Pramuka')

@section('header', 'Materi Pembelajaran Kepramukaan')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Tab Navigation -->
    <div class="flex flex-wrap gap-2 mb-8">
        @foreach($materiList as $key => $materi)
            <button onclick="switchTab('{{ $key }}')" data-tab="{{ $key }}"
                class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm
                       {{ $activeTab === $key ? 'bg-amber-600 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                {{ $materi['title'] }}
            </button>
        @endforeach
    </div>

    <!-- Tab Content -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        @foreach($materiList as $key => $materi)
            <div class="tab-content {{ $activeTab === $key ? '' : 'hidden' }} bg-white rounded-2xl border border-slate-200 p-6" id="tab-{{ $key }}">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-12 w-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $materi['icon'] }}"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $materi['title'] }}</h3>
                        <p class="text-sm text-slate-500">{{ $materi['description'] }}</p>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 text-sm text-slate-600 leading-relaxed">
                    @include('materi.content.' . $key)
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
function switchTab(tab) {
    // Update URL without reload
    const url = new URL(window.location);
    url.searchParams.set('tab', tab);
    window.history.pushState({}, '', url);

    // Hide all contents, show only active
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.getElementById('tab-' + tab).classList.remove('hidden');

    // Update button styles
    document.querySelectorAll('.tab-btn').forEach(btn => {
        const isActive = btn.dataset.tab === tab;
        btn.classList.toggle('bg-amber-600', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('shadow-md', isActive);
        btn.classList.toggle('bg-white', !isActive);
        btn.classList.toggle('text-slate-700', !isActive);
        btn.classList.toggle('border', !isActive);
        btn.classList.toggle('border-slate-200', !isActive);
        btn.classList.toggle('hover:bg-slate-50', !isActive);
    });
}

// Load active tab from URL on page load
document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const tab = params.get('tab');
    if (tab) switchTab(tab);
});
</script>
@endsection