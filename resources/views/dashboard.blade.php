<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Buku Kontak</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .gradient-bg { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); }
        [x-cloak] { display: none !important; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f8fafc] text-slate-900 antialiased" x-data="{ openLogoutModal: false }">

    @include('layouts.navigation')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 text-center md:text-left">Dashboard</h2>
                <p class="text-slate-500 mt-1 text-center md:text-left">Selamat datang kembali, <span class="font-semibold text-indigo-600">{{ Auth::user()->name }}</span>! 👋</p>
            </div>
            <div class="flex items-center justify-center md:justify-end gap-3">
                <a href="{{ route('contacts.index') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 transition shadow-sm flex items-center gap-2">
                    <i class="fas fa-list text-xs"></i> Lihat Semua
                </a>
                <button @click="window.location.href='{{ route('contacts.create') }}'" class="px-5 py-2.5 gradient-bg text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:opacity-90 transition transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fas fa-plus text-xs"></i> Tambah Kontak
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-10">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-indigo-100">
                        <i class="fas fa-address-book text-xl"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Kontak</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 mt-1">{{ Auth::user()->contacts->count() }}</h3>
                </div>
            </div>

            <a href="{{ route('groups.index') }}" class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-xl transition-all duration-300 block">
    <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
    <div class="relative">
        <div class="w-12 h-12 bg-emerald-500 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-emerald-100">
            <i class="fas fa-users text-xl"></i>
        </div>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Grup</p>
        <h3 class="text-3xl font-extrabold text-slate-900 mt-1">{{ Auth::user()->groups->count() }}</h3>
    </div>
</a>

            <a href="{{ route('companies.index') }}" class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-xl transition-all duration-300 block">
    <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
    <div class="relative">
        <div class="w-12 h-12 bg-purple-600 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-purple-100">
            <i class="fas fa-building text-xl"></i>
        </div>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Perusahaan</p>
        <h3 class="text-3xl font-extrabold text-slate-900 mt-1">{{ Auth::user()->companies->count() }}</h3>
    </div>
</a>

            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-xl transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative">
                    <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-blue-100">
                        <i class="fas fa-user-check text-xl"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status Akun</p>
                    <p class="text-[11px] font-bold text-slate-700 truncate mt-2">{{ Auth::user()->email }}</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 mt-1 uppercase">Aktif</span>
                </div>
            </div>

            <div class="bg-indigo-900 p-6 rounded-3xl border border-indigo-800 shadow-xl relative overflow-hidden group hover:shadow-2xl transition-all duration-300">
                <div class="absolute right-0 bottom-0 opacity-10 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-shield-alt text-8xl text-white"></i>
                </div>
                <div class="relative h-full flex flex-col justify-between">
                    <div>
                        <p class="text-indigo-200 text-[10px] font-bold uppercase tracking-wider">Sistem</p>
                        <h3 class="text-white text-sm font-bold mt-1">Data Terenkripsi</h3>
                    </div>
                    <a href="{{ route('profile') }}" class="text-indigo-300 hover:text-white text-xs font-bold flex items-center gap-1 transition">
                        Profil <i class="fas fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm mb-8">
            <h4 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center">
                <span class="w-1.5 h-6 bg-indigo-600 rounded-full mr-3"></span>
                Kontak Terbaru
            </h4>
            
            @if(Auth::user()->contacts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach(Auth::user()->contacts->sortByDesc('created_at')->take(4) as $contact)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-100 hover:bg-white transition-all duration-200 group">
                        <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md shadow-indigo-100 group-hover:scale-110 transition-transform">
                            {{ strtoupper(substr($contact->full_name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-slate-800 leading-tight">{{ $contact->full_name }}</p>
                            <p class="text-slate-500 text-xs mt-1"><i class="fas fa-phone-alt text-[10px] mr-1"></i> {{ $contact->phone_number }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-medium text-slate-400">{{ $contact->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-8 text-center">
                    <a href="{{ route('contacts.index') }}" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-bold text-sm bg-indigo-50 px-6 py-2 rounded-full transition">
                        Lihat Semua Kontak <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-address-book text-2xl text-slate-300"></i>
                    </div>
                    <p class="text-slate-500 text-sm">Belum ada kontak. <a href="{{ route('contacts.create') }}" class="text-indigo-600 font-bold hover:underline">Tambah Sekarang!</a></p>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
                <h4 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center">
                    <span class="w-1.5 h-6 bg-indigo-600 rounded-full mr-3"></span>
                    Panduan Cepat
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex gap-4 p-5 rounded-2xl bg-blue-50/50 border border-blue-100">
                        <div class="flex-shrink-0 w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-sm">Grup & Perusahaan</p>
                            <p class="text-slate-500 text-[11px] mt-1">Organisir kontak agar lebih mudah ditemukan.</p>
                        </div>
                    </div>
                    <div class="flex gap-4 p-5 rounded-2xl bg-indigo-50/50 border border-indigo-100">
                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-search-plus"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-sm">Pencarian Pintar</p>
                            <p class="text-slate-500 text-[11px] mt-1">Gunakan filter untuk hasil pencarian instan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="gradient-bg p-8 rounded-[2rem] shadow-xl text-white relative overflow-hidden group">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full group-hover:scale-125 transition-transform duration-700"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-xl font-black border border-white/30">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="text-lg font-bold leading-none">{{ Auth::user()->name }}</h4>
                            <p class="text-indigo-100 text-xs mt-2 opacity-80 italic tracking-wide">{{ Auth::user()->status ?? 'PPLG Student SMK Wikrama' }}</p>
                        </div>
                    </div>
                    <div class="mt-auto">
                        <p class="text-indigo-100 text-[11px] mb-4 font-medium">Lengkapi detail profil kamu untuk personal branding yang lebih baik.</p>
                        <a href="{{ route('profile') }}" class="w-full py-3 bg-white text-indigo-600 font-bold rounded-xl text-center block hover:bg-indigo-50 transition shadow-lg shadow-black/5">
                            Pengaturan Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.logout_modal')

</body>
</html>