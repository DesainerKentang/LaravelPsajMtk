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

        <!-- Tugas Item 1 -->
        <div class="bg-white rounded-xl p-5 border border-border hover:shadow-md transition-all">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-3 py-1 bg-primary-soft text-primary text-xs rounded-full font-medium">Matematika</span>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium">Aktif</span>
                    </div>
                    <h3 class="text-lg font-semibold mb-1">Tugas Limit Fungsi</h3>
                    <p class="text-sm text-text-muted">Kerjakan 10 soal tentang limit fungsi aljabar</p>
                </div>
                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors text-sm">
                    Kerjakan
                </button>
            </div>
            <div class="flex items-center gap-4 text-xs text-text-muted">
                <span>📅 Deadline: 25 Feb 2026</span>
                <span>⏰ 3 hari lagi</span>
                <span>📊 0/10 soal</span>
            </div>
        </div>

        <!-- Tugas Item 2 -->
        <div class="bg-white rounded-xl p-5 border border-border hover:shadow-md transition-all">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-3 py-1 bg-orange-soft text-orange text-xs rounded-full font-medium">PKN</span>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium">Aktif</span>
                    </div>
                    <h3 class="text-lg font-semibold mb-1">Essay Pancasila</h3>
                    <p class="text-sm text-text-muted">Tulis essay tentang implementasi nilai Pancasila</p>
                </div>
                <button class="px-4 py-2 bg-orange text-white rounded-lg hover:bg-orange/90 transition-colors text-sm">
                    Kerjakan
                </button>
            </div>
            <div class="flex items-center gap-4 text-xs text-text-muted">
                <span>📅 Deadline: 28 Feb 2026</span>
                <span>⏰ 6 hari lagi</span>
                <span>📝 Belum dikerjakan</span>
            </div>
        </div>

        <!-- Tugas Item 3 - Selesai -->
        <div class="bg-white rounded-xl p-5 border border-border opacity-75">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-3 py-1 bg-primary-soft text-primary text-xs rounded-full font-medium">Matematika</span>
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">Selesai</span>
                    </div>
                    <h3 class="text-lg font-semibold mb-1">Integral Tak Tentu</h3>
                    <p class="text-sm text-text-muted">Latihan soal integral tak tentu</p>
                </div>
                <button class="px-4 py-2 bg-gray-200 text-gray-600 rounded-lg cursor-not-allowed text-sm">
                    Selesai
                </button>
            </div>
            <div class="flex items-center gap-4 text-xs text-text-muted">
                <span>📅 Dikumpulkan: 20 Feb 2026</span>
                <span>✅ 10/10 soal</span>
                <span>🎯 Nilai: 95</span>
            </div>
        </div>

    </div>

</div>
@endsection