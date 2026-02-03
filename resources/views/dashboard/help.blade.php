@extends('layouts.app')

@section('title', 'Help & Support')

@section('header-subtitle', 'Dapatkan bantuan dan dukungan')

@section('content')
<div class="w-full max-w-5xl">

    <h2 class="text-2xl font-bold mb-6">Bantuan & Dukungan</h2>

    <!-- Quick Help Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-shadow cursor-pointer">
            <div class="w-16 h-16 bg-primary-soft rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">📚</span>
            </div>
            <h3 class="font-bold mb-2">Panduan Pengguna</h3>
            <p class="text-sm text-text-muted">Pelajari cara menggunakan platform</p>
        </div>

        <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-shadow cursor-pointer">
            <div class="w-16 h-16 bg-orange-soft rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">❓</span>
            </div>
            <h3 class="font-bold mb-2">FAQ</h3>
            <p class="text-sm text-text-muted">Pertanyaan yang sering ditanyakan</p>
        </div>

        <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-shadow cursor-pointer">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">💬</span>
            </div>
            <h3 class="font-bold mb-2">Hubungi Kami</h3>
            <p class="text-sm text-text-muted">Dapatkan bantuan langsung</p>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-white rounded-xl p-6 mb-8">
        <h3 class="text-xl font-bold mb-6">Pertanyaan yang Sering Ditanyakan</h3>

        <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <details class="group">
                <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <span class="font-semibold">Bagaimana cara mengerjakan tugas?</span>
                    <span class="group-open:rotate-180 transition-transform">▼</span>
                </summary>
                <div class="p-4 text-sm text-text-muted">
                    <p>Untuk mengerjakan tugas:</p>
                    <ol class="list-decimal ml-5 mt-2 space-y-1">
                        <li>Buka menu "Tugas" di sidebar</li>
                        <li>Pilih tugas yang ingin dikerjakan</li>
                        <li>Klik tombol "Kerjakan"</li>
                        <li>Isi jawaban dan klik "Submit"</li>
                    </ol>
                </div>
            </details>

            <!-- FAQ Item 2 -->
            <details class="group">
                <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <span class="font-semibold">Bagaimana cara mengikuti quiz?</span>
                    <span class="group-open:rotate-180 transition-transform">▼</span>
                </summary>
                <div class="p-4 text-sm text-text-muted">
                    <p>Untuk mengikuti quiz, buka menu "Evaluasi" dan pilih quiz yang tersedia. Pastikan Anda sudah membaca materi terlebih dahulu sebelum mengikuti quiz.</p>
                </div>
            </details>

            <!-- FAQ Item 3 -->
            <details class="group">
                <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <span class="font-semibold">Bagaimana cara melihat nilai saya?</span>
                    <span class="group-open:rotate-180 transition-transform">▼</span>
                </summary>
                <div class="p-4 text-sm text-text-muted">
                    <p>Nilai dapat dilihat di menu "Progress" atau "Evaluasi". Semua nilai akan tersimpan di riwayat pembelajaran Anda.</p>
                </div>
            </details>

            <!-- FAQ Item 4 -->
            <details class="group">
                <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <span class="font-semibold">Apakah saya bisa mengulang quiz?</span>
                    <span class="group-open:rotate-180 transition-transform">▼</span>
                </summary>
                <div class="p-4 text-sm text-text-muted">
                    <p>Ya, Anda dapat mengulang quiz sesuai dengan jumlah kesempatan yang diberikan. Lihat detail quiz untuk informasi lebih lanjut.</p>
                </div>
            </details>

            <!-- FAQ Item 5 -->
            <details class="group">
                <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <span class="font-semibold">Bagaimana cara mengubah password?</span>
                    <span class="group-open:rotate-180 transition-transform">▼</span>
                </summary>
                <div class="p-4 text-sm text-text-muted">
                    <p>Buka menu "Setelan" di sidebar, lalu scroll ke bagian "Keamanan". Di sana Anda dapat mengubah password dengan memasukkan password lama dan password baru.</p>
                </div>
            </details>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="bg-white rounded-xl p-6">
        <h3 class="text-xl font-bold mb-6">Hubungi Kami</h3>

        <form class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-2">Nama</label>
                    <input type="text" placeholder="Nama lengkap" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-2">Email</label>
                    <input type="email" placeholder="email@example.com" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Subjek</label>
                <select class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary">
                    <option>Pilih kategori masalah</option>
                    <option>Masalah Teknis</option>
                    <option>Pertanyaan Materi</option>
                    <option>Masalah Akun</option>
                    <option>Saran & Feedback</option>
                    <option>Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Pesan</label>
                <textarea rows="5" placeholder="Jelaskan masalah atau pertanyaan Anda..." class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary resize-none"></textarea>
            </div>

            <div>
                <button type="submit" class="px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary/90 font-semibold">
                    Kirim Pesan
                </button>
            </div>
        </form>
    </div>

    <!-- Contact Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="bg-white rounded-xl p-6 text-center">
            <div class="text-4xl mb-3">📧</div>
            <h4 class="font-bold mb-2">Email</h4>
            <p class="text-sm text-text-muted">support@calcera.com</p>
        </div>

        <div class="bg-white rounded-xl p-6 text-center">
            <div class="text-4xl mb-3">📱</div>
            <h4 class="font-bold mb-2">WhatsApp</h4>
            <p class="text-sm text-text-muted">+62 812-3456-7890</p>
        </div>

        <div class="bg-white rounded-xl p-6 text-center">
            <div class="text-4xl mb-3">🕒</div>
            <h4 class="font-bold mb-2">Jam Operasional</h4>
            <p class="text-sm text-text-muted">Senin - Jumat<br>08:00 - 17:00 WIB</p>
        </div>
    </div>

</div>
@endsection