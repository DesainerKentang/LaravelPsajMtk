@extends('layouts.app')

@section('title', $mapel->nama)

@section('content')
<div class="w-full">

    {{-- PROGRESS BAR --}}
    <div class="mb-6">
        <span class="text-sm text-text-muted">{{ $progress }}%</span>
        <div class="w-full h-2 bg-gray-200 rounded-full mt-1">
            <div class="h-full bg-primary rounded-full"
                 style="width: {{ $progress }}%">
            </div>
        </div>
    </div>

    <h2 class="text-2xl font-bold mb-2">{{ $mapel->nama }}</h2>
    <p class="text-text-muted mb-6">{{ $mapel->deskripsi }}</p>

    <div class="bg-white rounded-2xl p-6">
        <h3 class="text-lg font-semibold mb-4">Daftar Materi</h3>

        <ul class="space-y-3">
            @forelse ($mapel->materi as $materi)
                @php
                    $status = $progressMateri[$materi->id]->status ?? 'belum';
                @endphp

                <li class="flex justify-between items-center border-b pb-3">
                    <span>{{ $materi->judul }}</span>

                    <div class="flex items-center gap-4">
                        {{-- STATUS --}}
                        @if ($status === 'selesai')
                            <span class="text-green-600 text-sm">✔ Selesai</span>
                        @elseif ($status === 'sedang')
                            <span class="text-yellow-500 text-sm">⏳ Sedang</span>
                        @else
                            <span class="text-gray-400 text-sm">Belum</span>
                        @endif

                        {{-- LINK --}}
                        <a href="{{ route('materi.show', $materi->id) }}"
                           class="text-primary text-sm hover:underline">
                            Buka →
                        </a>
                    </div>
                </li>
            @empty
                <p class="text-sm text-text-muted">Belum ada materi</p>
            @endforelse
        </ul>
    </div>

</div>
@endsection
