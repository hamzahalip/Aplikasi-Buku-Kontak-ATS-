<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Perusahaan - Buku Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .gradient-brand { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 font-sans antialiased" x-data="{ openLogoutModal: false }">

    @include('layouts.navigation')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="flex items-center justify-between mb-10 pb-4 border-b border-gray-200">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-950">Kelola Perusahaan</h2>
                <p class="text-gray-600 mt-1">Daftar tempat kerja atau instansi dari kontak yang Anda simpan.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg mb-6 flex items-center shadow-sm">
                <i class="fas fa-check-circle mr-2 text-blue-500"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 h-fit">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <i class="fas fa-building text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-950">Tambah Perusahaan</h3>
                        <p class="text-gray-500 text-sm">Input nama instansi atau kantor baru</p>
                    </div>
                </div>

                <form action="{{ route('companies.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Perusahaan</label>
                        <input type="text" name="name" placeholder="Contoh: PT. Maju Jaya, SMK Wikrama"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition duration-200"
                               required>
                    </div>
                    <button type="submit" class="w-full gradient-brand text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-100 hover:opacity-90 transition transform hover:-translate-y-0.5">
                        <i class="fas fa-plus-circle mr-2"></i>Simpan Perusahaan
                    </button>
                </form>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center text-orange-600">
                            <i class="fas fa-city text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-950">Daftar Instansi</h3>
                            <p class="text-gray-500 text-sm">{{ $companies->count() }} Terdaftar</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    @forelse($companies as $company)
                        <div class="group flex items-center justify-between p-5 bg-gray-50 border border-transparent rounded-2xl hover:bg-white hover:border-gray-200 hover:shadow-md transition duration-200">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-indigo-500 shadow-sm group-hover:bg-indigo-500 group-hover:text-white transition duration-300">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $company->name }}</h4>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-0.5">
                                        {{ $company->contacts_count ?? 0 }} Pegawai Terdaftar
                                    </p>
                                </div>
                            </div>
                            
                            <form action="{{ route('companies.destroy', $company->id) }}" method="POST" onsubmit="return confirm('Hapus data perusahaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-10 h-10 flex items-center justify-center text-gray-300 hover:text-red-600 hover:bg-red-50 rounded-xl transition">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <img src="https://illustrations.popsy.co/gray/office-work.svg" alt="Empty" class="w-32 h-32 mx-auto mb-4 opacity-50">
                            <p class="text-gray-400 font-medium">Belum ada data perusahaan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>

    @include('layouts.logout_modal')

</body>
</html>