@extends('layouts.app')

@section('title', 'Kalender')

@section('header-subtitle', 'Lihat jadwal dan aktivitas pembelajaran')

@section('content')
<div class="w-full">

    <h2 class="text-2xl font-bold mb-6">Kalender Pembelajaran</h2>

    <!-- Calendar Header -->
    <div class="bg-white rounded-xl p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Februari 2026</h3>
            <div class="flex gap-2">
                <button class="px-4 py-2 border border-border rounded-lg hover:bg-gray-50">
                    ← Sebelumnya
                </button>
                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">
                    Hari Ini
                </button>
                <button class="px-4 py-2 border border-border rounded-lg hover:bg-gray-50">
                    Selanjutnya →
                </button>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div class="grid grid-cols-7 gap-2">
            <!-- Header Days -->
            <div class="text-center py-2 font-semibold text-sm">Min</div>
            <div class="text-center py-2 font-semibold text-sm">Sen</div>
            <div class="text-center py-2 font-semibold text-sm">Sel</div>
            <div class="text-center py-2 font-semibold text-sm">Rab</div>
            <div class="text-center py-2 font-semibold text-sm">Kam</div>
            <div class="text-center py-2 font-semibold text-sm">Jum</div>
            <div class="text-center py-2 font-semibold text-sm">Sab</div>

            <!-- Calendar Days (simplified) -->
            @for($i = 1; $i <= 29; $i++)
                @php
                    $hasEvent = in_array($i, [3, 10, 15, 20, 25]);
                    $isToday = $i === 22;
                @endphp
                <div class="aspect-square p-2 rounded-lg border border-gray-200 {{ $isToday ? 'bg-primary text-white border-primary' : 'hover:bg-gray-50' }} cursor-pointer relative">
                    <div class="text-sm {{ $isToday ? 'font-bold' : '' }}">{{ $i }}</div>
                    @if($hasEvent)
                        <div class="absolute bottom-1 left-1/2 transform -translate-x-1/2 flex gap-0.5">
                            <div class="w-1.5 h-1.5 bg-primary rounded-full {{ $isToday ? 'bg-white' : '' }}"></div>
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Today's Schedule -->
        <div class="bg-white rounded-xl p-6">
            <h3 class="text-lg font-bold mb-4">Jadwal Hari Ini</h3>
            
            <div class="space-y-3">
                <div class="flex items-start gap-3 p-3 bg-primary-soft rounded-lg">
                    <div class="text-primary font-bold text-sm">10:00</div>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">Materi Limit Matematika</p>
                        <p class="text-xs text-text-muted">Matematika • 1 jam</p>
                    </div>
                </div>
                
                <div class="flex items-start gap-3 p-3 bg-orange-soft rounded-lg">
                    <div class="text-orange font-bold text-sm">14:00</div>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">Quiz Pancasila</p>
                        <p class="text-xs text-text-muted">PKN • 45 menit</p>
                    </div>
                </div>
                
                <div class="flex items-start gap-3 p-3 bg-gray-100 rounded-lg">
                    <div class="text-gray-600 font-bold text-sm">16:00</div>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">Review Materi</p>
                        <p class="text-xs text-text-muted">Semua Mapel • 30 menit</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Deadlines -->
        <div class="bg-white rounded-xl p-6">
            <h3 class="text-lg font-bold mb-4">Deadline Mendatang</h3>
            
            <div class="space-y-3">
                <div class="flex items-start gap-3 p-3 border-l-4 border-red-500 bg-red-50 rounded">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 bg-primary text-white text-xs rounded">Matematika</span>
                            <span class="text-xs text-red-600 font-semibold">2 hari lagi</span>
                        </div>
                        <p class="font-semibold text-sm">Tugas Integral</p>
                        <p class="text-xs text-text-muted">Deadline: 25 Feb 2026</p>
                    </div>
                </div>
                
                <div class="flex items-start gap-3 p-3 border-l-4 border-yellow-500 bg-yellow-50 rounded">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 bg-orange text-white text-xs rounded">PKN</span>
                            <span class="text-xs text-yellow-600 font-semibold">5 hari lagi</span>
                        </div>
                        <p class="font-semibold text-sm">Essay Demokrasi</p>
                        <p class="text-xs text-text-muted">Deadline: 28 Feb 2026</p>
                    </div>
                </div>
                
                <div class="flex items-start gap-3 p-3 border-l-4 border-blue-500 bg-blue-50 rounded">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 bg-primary text-white text-xs rounded">Matematika</span>
                            <span class="text-xs text-blue-600 font-semibold">1 minggu lagi</span>
                        </div>
                        <p class="font-semibold text-sm">Ujian Kalkulus</p>
                        <p class="text-xs text-text-muted">Deadline: 5 Mar 2026</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection