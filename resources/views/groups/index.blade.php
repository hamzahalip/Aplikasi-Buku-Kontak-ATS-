<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Grup - Buku Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 font-sans antialiased" x-data="{ openLogoutModal: false }">

    @include('layouts.navigation')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="flex items-center justify-between mb-10 pb-4 border-b border-gray-200">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-950">Kelola Grup</h2>
                <p class="text-gray-600 mt-1">Organisir kontak Anda dalam berbagai grup untuk memudahkan pengelolaan.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 h-fit">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                        <i class="fas fa-plus text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-950">Tambah Grup Baru</h3>
                        <p class="text-gray-600 text-sm">Buat grup baru untuk mengorganisir kontak Anda</p>
                    </div>
                </div>

                <form action="{{ route('groups.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Grup</label>
                        <input type="text" name="name" placeholder="Contoh: Keluarga, Teman, Kerja"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-150"
                               required>
                    </div>
                    <button type="submit" class="w-full bg-green-600 text-white font-semibold py-3 px-4 rounded-xl hover:bg-green-700 transition duration-150 ease-in-out transform hover:-translate-y-0.5">
                        <i class="fas fa-plus mr-2"></i>Tambah Grup
                    </button>
                </form>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-950">Daftar Grup</h3>
                        <p class="text-gray-600 text-sm">{{ $groups->count() }} grup tersedia</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse($groups as $group)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition duration-150">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-sm">
                                    {{ strtoupper(substr($group->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $group->name }}</h4>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">
                                        {{ $group->contacts_count ?? 0 }} KONTAK TERDAFTAR
                                    </p>
                                </div>
                            </div>
                            
                            <form action="{{ route('groups.destroy', $group->id) }}" method="POST" onsubmit="return confirm('Hapus grup ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition duration-150 p-2 rounded-lg hover:bg-red-50" title="Hapus Grup">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-users text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-600">Belum ada grup. Tambahkan grup baru!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    @include('layouts.logout_modal')

</body>
</html>