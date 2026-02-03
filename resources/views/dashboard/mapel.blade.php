@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('header-subtitle', 'Pilih mata pelajaran yang ingin kamu pelajari')

@section('content')
<div class="w-full">

    <h2 class="text-2xl font-bold mb-6">Mata Pelajaran</h2>

    <!-- Subject Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($mapel as $item)
        <div
            class="{{ $loop->index % 2 == 0 ? 'bg-primary-soft' : 'bg-orange-soft' }}
                   rounded-2xl p-6 hover:shadow-lg transition-all duration-300">

            <div class="flex items-start justify-between mb-4">
                <div
                    class="w-12 h-12 {{ $loop->index % 2 == 0 ? 'bg-primary' : 'bg-orange' }}
                           rounded-xl flex items-center justify-center text-white text-2xl">
                    {{ $loop->index % 2 == 0 ? '📐' : '🏛️' }}
                </div>

                <span
                    class="text-xs {{ $loop->index % 2 == 0 ? 'bg-primary' : 'bg-orange' }}
                           text-white px-3 py-1 rounded-full">
                    {{ $item->materi_count }} Materi
                </span>
            </div>

            <h3 class="text-xl font-bold mb-2">
                {{ $item->nama }}
            </h3>

            <p class="text-sm text-text-muted mb-4">
                {{ $item->deskripsi }}
            </p>

            <div class="mb-4">
                <div class="flex justify-between text-xs text-text-muted mb-1">
                    <span>Progress</span>
                    <span>0%</span>
                </div>
                <div class="w-full h-2 bg-gray-200 rounded-full">
                    <div
                        class="h-full {{ $loop->index % 2 == 0 ? 'bg-primary' : 'bg-orange' }}
                               rounded-full"
                        style="width: 0%">
                    </div>
                </div>
            </div>

<a href="{{ route('dashboard.mapel.show', $item->id) }}"
   class="w-full py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors text-center block">
    Mulai Belajar
</a>
        </div>
        @endforeach

    </div>

</div>
@endsection
