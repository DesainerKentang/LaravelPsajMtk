@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="w-full">
    <div class="mb-4 text-sm text-red-500">
    DEBUG:
    {{ $user->name }} |
    Mapel: {{ $totalMapel }} |
    Materi: {{ $totalMateri }} |
    Kuis: {{ $totalKuisSelesai }}
</div>

    <!-- SUBJECT CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

        <!-- Card Matematika -->
        <div class="bg-primary-soft rounded-2xl p-6 flex flex-col justify-between min-h-[220px] transition-transform hover:scale-[1.02] duration-200">
            <div>
                <p class="text-[13px] text-text-muted mb-1.5">Matematika</p>
                <h3 class="text-lg font-semibold text-text-main mb-3">
                    Matematika Dasar & Lanjutan
                </h3>
                <p class="text-sm text-text-muted mb-3">
    {{ $mapel[0]->materi_count }} Materi
</p>


                <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden mb-4">
                    <div class="h-full bg-primary transition-all duration-500" style="width: 40%"></div>
                </div>

                <p class="text-xs text-text-muted">40% selesai</p>
            </div>

            <a href="{{ route('dashboard.mapel', $mapel[1]->id) }}"
   class="h-10 rounded-[10px] ...">
   Masuk Materi
</a>
        </div>

        <!-- Card PKN -->
        <div class="bg-orange-soft rounded-2xl p-6 flex flex-col justify-between min-h-[220px] transition-transform hover:scale-[1.02] duration-200">
            <div>
                <p class="text-[13px] text-text-muted mb-1.5">Pendidikan Kewarganegaraan</p>
                <h3 class="text-lg font-semibold text-text-main mb-3">
                    PKN Nilai & Kehidupan Berbangsa
                </h3>
                <p class="text-sm text-text-muted mb-3">
    {{ $mapel[1]->materi_count }} Materi
</p>



                <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden mb-4">
                    <div class="h-full bg-orange transition-all duration-500" style="width: 40%"></div>
                </div>

                <p class="text-xs text-text-muted">40% selesai</p>
            </div>

            <a href="{{ route('dashboard.mapel.show', $mapel[0]->id) }}"
   class="h-10 rounded-[10px] ...">
   Masuk Materi
</a>
        </div>

        <!-- Progress Summary -->
        <div class="bg-white rounded-2xl p-6">
            <h3 class="text-base font-semibold mb-5">Progress Belajar Kamu</h3>

            <div class="w-[120px] h-[120px] rounded-full border-[10px] border-primary flex flex-col items-center justify-center mb-5 mx-auto">
                <span class="text-[22px] font-bold">80%</span>
                <p class="text-sm">Selesai</p>
            </div>

            <ul class="space-y-2.5">
                <li class="text-sm flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary flex-shrink-0"></span>
                    50% Materi Sudah Selesai
                </li>
                <li class="text-sm flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-orange flex-shrink-0"></span>
                    30% Sedang Dipelajari
                </li>
                <li class="text-sm flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-gray-300 flex-shrink-0"></span>
                    15% Belum Dimulai
                </li>
            </ul>
        </div>

    </div>

    <!-- RECENT LEARNING TABLE -->
    <div class="bg-white rounded-2xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-base font-semibold">
                Pembelajaran Terakhir Kamu
            </h3>
            <a href="{{ url('/dashboard/riwayat') }}" class="text-sm text-primary hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b border-border">
                        <th class="text-left text-[13px] text-text-muted pb-3 font-normal">Tanggal</th>
                        <th class="text-left text-[13px] text-text-muted pb-3 font-normal">Mata Pelajaran</th>
                        <th class="text-left text-[13px] text-text-muted pb-3 font-normal">Kategori</th>
                        <th class="text-left text-[13px] text-text-muted pb-3 font-normal">Tipe</th>
                        <th class="text-left text-[13px] text-text-muted pb-3 font-normal">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="text-sm py-3.5 border-t border-border">20/11/2025</td>
                        <td class="text-sm py-3.5 border-t border-border">Matematika</td>
                        <td class="text-sm py-3.5 border-t border-border">Limit</td>
                        <td class="text-sm py-3.5 border-t border-border">Materi</td>
                        <td class="text-sm py-3.5 border-t border-border">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-medium inline-block bg-green-100 text-green-800">
                                Selesai
                            </span>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="text-sm py-3.5 border-t border-border">21/11/2025</td>
                        <td class="text-sm py-3.5 border-t border-border">Matematika</td>
                        <td class="text-sm py-3.5 border-t border-border">Integral</td>
                        <td class="text-sm py-3.5 border-t border-border">Materi</td>
                        <td class="text-sm py-3.5 border-t border-border">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-medium inline-block bg-yellow-100 text-yellow-800">
                                Sedang Dipelajari
                            </span>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="text-sm py-3.5 border-t border-border">22/11/2025</td>
                        <td class="text-sm py-3.5 border-t border-border">PKN</td>
                        <td class="text-sm py-3.5 border-t border-border">Pancasila</td>
                        <td class="text-sm py-3.5 border-t border-border">Latihan</td>
                        <td class="text-sm py-3.5 border-t border-border">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-medium inline-block bg-red-100 text-red-800">
                                Belum Dimulai
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection