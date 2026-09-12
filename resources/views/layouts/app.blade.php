<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Buku Kontak') - {{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <style>
            [x-cloak] { display: none !important; }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" x-data="{ openLogoutModal: false }">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @hasSection('header')
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        @yield('header')
                    </div>
                </header>
            @endif

            <main>
                @yield('content')
            </main>
        </div>

        <div x-show="openLogoutModal" 
         x-cloak 
         style="position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; background-color: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div @click.away="openLogoutModal = false" 
             style="background: white; border-radius: 24px; padding: 40px; width: 100%; max-width: 400px; margin: 20px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            
            <div style="background: #fee2e2; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i class="fas fa-sign-out-alt" style="color: #ef4444; font-size: 30px;"></i>
            </div>

            <h3 style="font-size: 24px; font-weight: 800; color: #1e293b; margin-bottom: 10px;">Mau keluar?</h3>
            <p style="color: #64748b; margin-bottom: 30px; font-size: 15px;">Sesi kamu akan berakhir. Jangan lupa balik lagi ya!</p>
            
            <div style="display: flex; gap: 12px;">
                <button @click="openLogoutModal = false" 
                        style="flex: 1; padding: 12px; background: #f1f5f9; color: #475569; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;">
                    Batal
                </button>
                
                <form method="POST" action="{{ route('logout') }}" style="flex: 1;">
                    @csrf
                    <button type="submit" 
                            style="width: 100%; padding: 12px; background: #ef4444; color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

        {{-- <footer class="mt-10 py-4 border-t border-gray-100 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-gray-400 font-medium">
                <p>&copy; 2026 Buku Kontak Pribadi. Dibuat dengan <i class="fas fa-heart text-red-400 mx-1"></i> untuk tugas SMK Wikrama.</p>
            </div>
        </footer> --}}

    </body>
</html>