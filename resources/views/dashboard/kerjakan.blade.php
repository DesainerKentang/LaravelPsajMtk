@extends('layouts.app')

@section('title', 'Kerjakan Kuis')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white p-6 rounded-xl border border-border">
        <span class="text-sm text-text-muted">
            {{ $kuis->mataPelajaran->nama }}
        </span>
        <h1 class="text-2xl font-bold mt-1">
            {{ $kuis->judul }}
        </h1>
        <p class="text-text-muted mt-2">
            {{ $kuis->deskripsi }}
        </p>
    </div>

    <form action="{{ route('dashboard.tugas.submit', $kuis->id) }}" method="POST" class="space-y-5">
        @csrf

        @foreach ($kuis->pertanyaan as $index => $pertanyaan)
            <div class="bg-white p-5 rounded-xl border border-border">
                <p class="font-semibold mb-3">
                    {{ $index + 1 }}. {{ $pertanyaan->pertanyaan }}
                </p>

                <div class="space-y-2">
                    @foreach ($pertanyaan->pilihanJawaban as $jawaban)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="radio"
                                name="jawaban[{{ $pertanyaan->id }}]"
                                value="{{ $jawaban->id }}"
                                class="text-primary"
                                required
                            >
                            <span>{{ $jawaban->jawaban }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="text-right">
            <button type="submit"
                class="px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary/90">
                Kirim Jawaban
            </button>
        </div>
    </form>

</div>
@endsection
