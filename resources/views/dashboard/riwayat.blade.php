@extends('layouts.app')

@section('title', 'Riwayat Belajar')

@section('header-subtitle', 'Lihat semua aktivitas pembelajaran kamu')

@section('content')
<div class="w-full">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Riwayat Belajar</h2>
        
        <!-- Filter -->
        <div class="flex gap-2">
            <select class="px-4 py-2 border border-border rounded-lg text-sm outline-none focus:border-primary">
                <option>Semua Mata Pelajaran</option>
                <option>Matematika</option>
                <option>PKN</option>
            </select>
            <select class="px-4 py-2 border border-border rounded-lg text-sm outline-none focus:border-primary">
                <option>7 Hari Terakhir</option>
                <option>30 Hari Terakhir</option>
                <option>Semua</option>
            </select>
        </div>
    </div>

    <!-- Timeline -->
    <div class="space-y-6">

        <!-- Day 1 -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-2 h-2 bg-primary rounded-full"></div>
                <h3 class="font-semibold text-lg">Hari Ini</h3>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <div class="ml-5 space-y-4">
                <!-- Activity 1 -->
                <div class="bg-white rounded-xl p-5 border-l-4 border-primary">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-primary-soft text-primary text-xs rounded-full">Matematika</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">Selesai</span>
                            </div>
                            <h4 class="font-semibold">Materi: Limit Fungsi Aljabar</h4>
                            <p class="text-sm text-text-muted mt-1">Menyelesaikan semua sub-topik limit</p>
                        </div>
                        <span class="text-xs text-text-muted">14:30</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-text-muted mt-3">
                        <span>⏱️ Durasi: 45 menit</span>
                        <span>📊 Progress: 100%</span>
                    </div>
                </div>

                <!-- Activity 2 -->
                <div class="bg-white rounded-xl p-5 border-l-4 border-orange">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-orange-soft text-orange text-xs rounded-full">PKN</span>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Sedang Dikerjakan</span>
                            </div>
                            <h4 class="font-semibold">Tugas: Essay Implementasi Pancasila</h4>
                            <p class="text-sm text-text-muted mt-1">Menulis essay 500 kata</p>
                        </div>
                        <span class="text-xs text-text-muted">10:15</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-text-muted mt-3">
                        <span>⏱️ Durasi: 1 jam 20 menit</span>
                        <span>📊 Progress: 65%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Day 2 -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <h3 class="font-semibold text-lg">Kemarin</h3>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <div class="ml-5 space-y-4">
                <!-- Activity 3 -->
                <div class="bg-white rounded-xl p-5 border-l-4 border-primary">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-primary-soft text-primary text-xs rounded-full">Matematika</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">Selesai</span>
                            </div>
                            <h4 class="font-semibold">Quiz: Integral Tak Tentu</h4>
                            <p class="text-sm text-text-muted mt-1">20 soal pilihan ganda</p>
                        </div>
                        <span class="text-xs text-text-muted">21 Feb, 16:45</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-text-muted mt-3">
                        <span>⏱️ Durasi: 35 menit</span>
                        <span>🎯 Nilai: 95/100</span>
                        <span>✅ Lulus</span>
                    </div>
                </div>

                <!-- Activity 4 -->
                <div class="bg-white rounded-xl p-5 border-l-4 border-primary">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-primary-soft text-primary text-xs rounded-full">Matematika</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">Selesai</span>
                            </div>
                            <h4 class="font-semibold">Materi: Integral Tentu</h4>
                            <p class="text-sm text-text-muted mt-1">Belajar konsep dan aplikasi integral tentu</p>
                        </div>
                        <span class="text-xs text-text-muted">21 Feb, 14:20</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-text-muted mt-3">
                        <span>⏱️ Durasi: 1 jam 15 menit</span>
                        <span>📊 Progress: 100%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Day 3 -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <h3 class="font-semibold text-lg">20 Februari 2026</h3>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <div class="ml-5 space-y-4">
                <!-- Activity 5 -->
                <div class="bg-white rounded-xl p-5 border-l-4 border-orange">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-orange-soft text-orange text-xs rounded-full">PKN</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">Selesai</span>
                            </div>
                            <h4 class="font-semibold">Materi: Demokrasi di Indonesia</h4>
                            <p class="text-sm text-text-muted mt-1">Mempelajari sejarah dan penerapan demokrasi</p>
                        </div>
                        <span class="text-xs text-text-muted">20 Feb, 15:30</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-text-muted mt-3">
                        <span>⏱️ Durasi: 50 menit</span>
                        <span>📊 Progress: 100%</span>
                    </div>
                </div>

                <!-- Activity 6 -->
                <div class="bg-white rounded-xl p-5 border-l-4 border-primary">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-primary-soft text-primary text-xs rounded-full">Matematika</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">Selesai</span>
                            </div>
                            <h4 class="font-semibold">Latihan: Soal-soal Integral</h4>
                            <p class="text-sm text-text-muted mt-1">Mengerjakan 15 soal latihan</p>
                        </div>
                        <span class="text-xs text-text-muted">20 Feb, 10:00</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-text-muted mt-3">
                        <span>⏱️ Durasi: 40 menit</span>
                        <span>📊 15/15 soal benar</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Load More -->
    <div class="text-center mt-8">
        <button class="px-6 py-3 bg-white border border-border rounded-lg hover:bg-gray-50 transition-colors">
            Muat Lebih Banyak
        </button>
    </div>

</div>
@endsection