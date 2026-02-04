@extends('layouts.app')

@section('title', 'Tugas')

@section('header-subtitle', 'Kelola dan kerjakan tugas-tugas kamu')

@section('content')
<div class="w-full">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Tugas</h2>
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors text-sm">
                Semua
            </button>
            <button class="px-4 py-2 bg-white border border-border rounded-lg hover:bg-gray-50 transition-colors text-sm">
                Aktif
            </button>
            <button class="px-4 py-2 bg-white border border-border rounded-lg hover:bg-gray-50 transition-colors text-sm">
                Selesai
            </button>
        </div>
    </div>

    <!-- Tugas Cards -->
    <div class="space-y-4">

    @forelse ($kuis as $item)
        <div class="bg-white rounded-xl p-5 border border-border hover:shadow-md transition-all">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                    @php
    $isMtk = strtolower($item->mataPelajaran->nama) === 'matematika';
        @endphp

        <span class="px-3 py-1 text-xs rounded-full font-medium
            {{ $isMtk ? 'bg-primary-soft text-primary' : 'bg-orange-soft text-orange' }}">
            {{ $item->mataPelajaran->nama }}
        </span>


                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium">
                            Aktif
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold mb-1">
                        {{ $item->judul }}
                    </h3>

                    <p class="text-sm text-text-muted">
                        {{ $item->deskripsi ?? 'Kerjakan kuis berikut.' }}
                    </p>
                </div>

                <a href="{{ route('dashboard.tugas.show', $item->id) }}"
                class="px-4 py-2 text-white rounded-lg transition-colors text-sm
                {{ $isMtk ? 'bg-primary hover:bg-primary/90' : 'bg-orange hover:bg-orange/90' }}">
                    Kerjakan
                </a>

            </div>

            <div class="flex items-center gap-4 text-xs text-text-muted">
                <span>📊 {{ $item->pertanyaan()->count() }} soal</span>
            </div>
        </div>
    @empty
        <div class="text-center text-text-muted py-10">
            Belum ada tugas tersedia.
        </div>
    @endforelse

</div>


</div>
@endsection