<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buku Kontak - Daftar Tabel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-[#F8FAFC] text-slate-900 font-sans antialiased" x-data="{ openCreateModal: false }">

    @include('layouts.navigation')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Data Kontak</h2>
                <p class="text-slate-500 mt-1">Kelola informasi kontak dalam format tabel yang terorganisir.</p>
            </div>
            <button @click="openCreateModal = true" class="inline-flex items-center gap-2 px-6 py-3.5 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all transform hover:-translate-y-1">
                <i class="fas fa-plus-circle"></i>
                Tambah Kontak
            </button>
        </div>

        <div class="mb-8 flex justify-start">
            <form id="search-form" action="{{ route('contacts.index') }}" method="GET" class="relative w-full max-w-md">
                <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400">
                    <i class="fas fa-search text-sm"></i>
                </span>
                <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Cari nama atau nomor telepon..." 
                    class="w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-[1.5rem] focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all shadow-sm font-medium text-sm">
            </form>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl mb-8 flex items-center">
                <i class="fas fa-check-circle mr-3"></i>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        {{-- BAGIAN YANG DIUBAH: Menggunakan @include agar sinkron dengan Controller --}}
        <div id="table-container" class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            @include('contacts._table')
        </div>
    </main>

    <div x-show="openCreateModal" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-cloak>
        
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-md transition-opacity" @click="openCreateModal = false"></div>

        <div class="flex min-h-screen items-center justify-center p-6">
            <div class="relative w-full max-w-xl transform overflow-hidden rounded-[2.5rem] bg-white p-10 shadow-2xl transition-all"
                 x-show="openCreateModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-10"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Tambah Kontak</h2>
                        <p class="text-slate-400 mt-1 font-medium text-sm">Masukan detail informasi kontak baru.</p>
                    </div>
                    <button @click="openCreateModal = false" class="w-12 h-12 flex items-center justify-center text-slate-400 hover:text-slate-900 transition bg-slate-50 rounded-2xl">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form action="{{ route('contacts.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Nama Lengkap</label>
                            <input type="text" name="full_name" required placeholder="Contoh: Ahmad Subardjo"
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:bg-white focus:border-indigo-500 outline-none transition-all font-semibold">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Nomor Telepon</label>
                            <input type="text" name="phone_number" id="modal_phone_number" required placeholder="0812XXXX"
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:bg-white focus:border-indigo-500 outline-none transition-all font-semibold">
                            
                            <p id="modal-phone-error" class="mt-2 text-[10px] text-red-500 hidden font-bold italic uppercase tracking-wider">
                                <i class="fas fa-times-circle"></i> Hanya boleh angka!
                            </p>
                            <p id="modal-len-error" class="mt-1 text-[10px] text-orange-500 hidden font-bold italic uppercase tracking-wider">
                                <i class="fas fa-info-circle"></i> Minimal 10 digit (Skala: <span id="modal-char-count">0</span>)
                            </p>
                        </div>

                       <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Grup (Bisa pilih lebih dari satu)</label>
                            <div class="grid grid-cols-2 gap-2 p-3 border rounded-xl bg-slate-50">
                                @foreach($groups as $group)
                                    <label class="flex items-center space-x-2 cursor-pointer hover:bg-slate-200 p-1 rounded">
                                        <input type="checkbox" name="group_ids[]" value="{{ $group->id }}" class="rounded text-indigo-600">
                                        <span class="text-sm text-slate-700">{{ $group->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        

                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Perusahaan</label>
                            <select name="company_id" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:bg-white focus:border-indigo-500 outline-none transition-all font-semibold text-sm">
                                <option value="">Pilih Perusahaan</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-8">
                        <button type="button" @click="openCreateModal = false" class="flex-1 px-8 py-4 border-2 border-slate-100 text-slate-400 font-bold rounded-2xl hover:bg-slate-50 transition-all">
                            Batal
                        </button>
                        <button type="submit" class="flex-[2] px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all">
                            Simpan Kontak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. LOGIKA LIVE SEARCH ---
            const searchInput = document.getElementById('search-input');
            const tableContainer = document.getElementById('table-container');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    let url = "{{ route('contacts.index') }}?search=" + this.value;

                    fetch(url, {
                        headers: { "X-Requested-With": "XMLHttpRequest" }
                    })
                    .then(response => response.text())
                    .then(html => {
                        // Update isi tabel container dengan file _table.blade.php yang dikirim Controller
                        tableContainer.innerHTML = html;
                    })
                    .catch(error => console.warn("Search error:", error));
                });
            }

            // --- 2. LOGIKA VALIDASI MODAL ---
            const modalPhone = document.getElementById('modal_phone_number');
            const errAngka = document.getElementById('modal-phone-error');
            const errLen = document.getElementById('modal-len-error');
            const countDisplay = document.getElementById('modal-char-count');

            if (modalPhone) {
                modalPhone.addEventListener('input', function() {
                    if (/[^0-9]/.test(this.value)) {
                        errAngka.classList.remove('hidden');
                        this.value = this.value.replace(/[^0-9]/g, '');
                    } else {
                        errAngka.classList.add('hidden');
                    }

                    const currentLen = this.value.length;
                    countDisplay.innerText = currentLen;

                    if (currentLen > 0 && currentLen < 10) {
                        errLen.classList.remove('hidden');
                    } else {
                        errLen.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>