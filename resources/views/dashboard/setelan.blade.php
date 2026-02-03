@extends('layouts.app')

@section('title', 'Setelan')

@section('header-subtitle', 'Kelola pengaturan akun dan preferensi')

@section('content')
<div class="w-full max-w-4xl">

    <h2 class="text-2xl font-bold mb-6">Pengaturan</h2>

    <!-- Profile Settings -->
    <div class="bg-white rounded-xl p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Profil Pengguna</h3>
        
        <div class="flex items-start gap-6 mb-6">
            <div class="relative">
                <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-200">
                    <img src="{{ asset('AKU1.jpeg') }}" alt="Profile" class="w-full h-full object-cover" />
                </div>
                <button class="absolute bottom-0 right-0 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center hover:bg-primary/90">
                    ✎
                </button>
            </div>
            
            <div class="flex-1">
                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 text-sm mb-2">
                    Ubah Foto
                </button>
                <p class="text-xs text-text-muted">JPG, PNG atau GIF. Max 2MB</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                <input type="text" value="Zulfiqar Ahnaf, S.Pd" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
            </div>
            
            <div>
                <label class="block text-sm font-semibold mb-2">Email</label>
                <input type="email" value="zulfiqar14@gmail.com" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
            </div>
            
            <div>
                <label class="block text-sm font-semibold mb-2">No. Telepon</label>
                <input type="tel" value="+62 812-3456-7890" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
            </div>
            
            <div>
                <label class="block text-sm font-semibold mb-2">Tanggal Lahir</label>
                <input type="date" value="1990-01-15" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
            </div>
        </div>

        <div class="mt-4">
            <button class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">
                Simpan Perubahan
            </button>
        </div>
    </div>

    <!-- Notification Settings -->
    <div class="bg-white rounded-xl p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Notifikasi</h3>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold">Notifikasi Email</p>
                    <p class="text-sm text-text-muted">Terima update melalui email</p>
                </div>
                <label class="relative inline-block w-12 h-6">
                    <input type="checkbox" class="peer sr-only" checked />
                    <span class="absolute cursor-pointer inset-0 bg-gray-300 rounded-full peer-checked:bg-primary transition"></span>
                    <span class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-6"></span>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold">Pengingat Tugas</p>
                    <p class="text-sm text-text-muted">Ingatkan saya tentang deadline tugas</p>
                </div>
                <label class="relative inline-block w-12 h-6">
                    <input type="checkbox" class="peer sr-only" checked />
                    <span class="absolute cursor-pointer inset-0 bg-gray-300 rounded-full peer-checked:bg-primary transition"></span>
                    <span class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-6"></span>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold">Notifikasi Quiz</p>
                    <p class="text-sm text-text-muted">Beritahu saya saat ada quiz baru</p>
                </div>
                <label class="relative inline-block w-12 h-6">
                    <input type="checkbox" class="peer sr-only" />
                    <span class="absolute cursor-pointer inset-0 bg-gray-300 rounded-full peer-checked:bg-primary transition"></span>
                    <span class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-6"></span>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold">Update Materi</p>
                    <p class="text-sm text-text-muted">Notifikasi saat ada materi baru</p>
                </div>
                <label class="relative inline-block w-12 h-6">
                    <input type="checkbox" class="peer sr-only" checked />
                    <span class="absolute cursor-pointer inset-0 bg-gray-300 rounded-full peer-checked:bg-primary transition"></span>
                    <span class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-6"></span>
                </label>
            </div>
        </div>
    </div>

    <!-- Appearance Settings -->
    <div class="bg-white rounded-xl p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Tampilan</h3>
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold mb-2">Tema</label>
                <div class="grid grid-cols-3 gap-3">
                    <button class="p-4 border-2 border-primary bg-primary-soft rounded-lg text-center">
                        <div class="w-8 h-8 bg-white rounded-full mx-auto mb-2"></div>
                        <p class="text-sm font-semibold">Terang</p>
                    </button>
                    <button class="p-4 border-2 border-gray-200 hover:border-primary rounded-lg text-center">
                        <div class="w-8 h-8 bg-gray-800 rounded-full mx-auto mb-2"></div>
                        <p class="text-sm font-semibold">Gelap</p>
                    </button>
                    <button class="p-4 border-2 border-gray-200 hover:border-primary rounded-lg text-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-white to-gray-800 rounded-full mx-auto mb-2"></div>
                        <p class="text-sm font-semibold">Auto</p>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Bahasa</label>
                <select class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary">
                    <option>Bahasa Indonesia</option>
                    <option>English</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Security -->
    <div class="bg-white rounded-xl p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Keamanan</h3>
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold mb-2">Password Lama</label>
                <input type="password" placeholder="Masukkan password lama" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
            </div>
            
            <div>
                <label class="block text-sm font-semibold mb-2">Password Baru</label>
                <input type="password" placeholder="Masukkan password baru" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
            </div>
            
            <div>
                <label class="block text-sm font-semibold mb-2">Konfirmasi Password Baru</label>
                <input type="password" placeholder="Konfirmasi password baru" class="w-full px-4 py-2 border border-border rounded-lg outline-none focus:border-primary" />
            </div>

            <button class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">
                Update Password
            </button>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="bg-red-50 border border-red-200 rounded-xl p-6">
        <h3 class="text-lg font-bold text-red-800 mb-4">Danger Zone</h3>
        
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold">Hapus Akun</p>
                    <p class="text-sm text-text-muted">Hapus akun dan semua data secara permanen</p>
                </div>
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Hapus Akun
                </button>
            </div>
        </div>
    </div>

</div>
@endsection