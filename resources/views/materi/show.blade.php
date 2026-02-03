@extends('layouts.app')

@section('title', $materi->judul)

@section('content')
<div class="max-w-4xl mx-auto">

    <h1 class="text-2xl font-bold mb-4">
        {{ $materi->judul }}
    </h1>

    <div class="prose mb-8">
        {!! $materi->isi !!}
    </div>

    <!-- ✅ LOGIC PROGRESS -->
    @if(!$progress || $progress->status !== 'selesai')
        <form action="{{ route('materi.selesai', $materi->id) }}" method="POST">
            @csrf
            <button class="px-6 py-2 bg-green-600 text-white rounded-lg">
                Tandai Selesai
            </button>
        </form>
    @else
        <div class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 rounded-lg font-semibold">
            ✅ Materi sudah selesai
        </div>
    @endif

</div>
@endsection
