<nav x-data="{ openLogoutModal: false }" 
     style="background: white; border-bottom: 1px solid #eee; box-shadow: 0 1px 3px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 40;">
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; height: 60px;">
            
            <div style="flex-shrink: 0; font-weight: 700; color: #667eea; font-size: 18px;">
                <a href="{{ route('dashboard') }}" style="text-decoration: none; color: #667eea;">📇 Buku Kontak</a>
            </div>

            <div style="display: flex; gap: 30px; flex: 1; margin-left: 40px;">
                <a href="{{ route('dashboard') }}"
                   style="text-decoration: none; color: {{ request()->routeIs('dashboard') ? '#667eea' : '#666' }}; font-weight: {{ request()->routeIs('dashboard') ? '600' : '500' }};">
                   Dashboard
                </a>

                <a href="{{ route('contacts.index') }}"
                   style="text-decoration: none; color: {{ request()->routeIs('contacts.*') ? '#667eea' : '#666' }}; font-weight: {{ request()->routeIs('contacts.*') ? '600' : '500' }};">
                   Kontak
                </a>

                <a href="{{ route('groups.index') }}"
                   style="text-decoration: none; color: {{ request()->routeIs('groups.*') ? '#667eea' : '#666' }}; font-weight: {{ request()->routeIs('groups.*') ? '600' : '500' }};">
                   Grup
                </a>

                <a href="{{ route('companies.index') }}"
                   style="text-decoration: none; color: {{ request()->routeIs('companies.*') ? '#667eea' : '#666' }}; font-weight: {{ request()->routeIs('companies.*') ? '600' : '500' }};">
                   Perusahaan
                </a>
            </div>

            <div style="display: flex; align-items: center; gap: 20px;">
                <a href="{{ route('profile') }}" 
                   style="text-decoration: none; font-size: 14px; color: {{ request()->routeIs('profile') ? '#667eea' : '#666' }}; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-user-circle"></i>
                    {{ Auth::user()->name }}
                </a>
                
                <button @click="openLogoutModal = true" class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-red-600 transition">
                    Logout
                </button>
            </div>
        </div>
    </div>

    <template x-if="true"> {{-- Dibungkus template biar lebih aman --}}
        <div x-show="openLogoutModal" 
             x-cloak
             style="position: fixed; inset: 0; display: flex; align-items: center; justify-content: center; padding: 20px; z-index: 9999;">
            
            <div x-show="openLogoutModal"
                 x-transition.opacity
                 style="position: fixed; inset: 0; background: rgba(31, 41, 55, 0.4); backdrop-filter: blur(4px);" 
                 @click="openLogoutModal = false"></div>

            <div x-show="openLogoutModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 style="position: relative; background: white; width: 100%; max-width: 350px; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);">
                
                <div style="width: 60px; height: 60px; background: #fee2e2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px;">
                    <i class="fas fa-sign-out-alt"></i>
                </div>

                <h3 style="font-size: 18px; font-weight: 800; color: #111827; margin-bottom: 8px;">Mau keluar?</h3>
                <p style="color: #6b7280; font-size: 14px; margin-bottom: 25px;">Sesi kamu akan berakhir. Jangan lupa balik lagi ya!</p>

                <div style="display: flex; gap: 12px;">
                    <button @click="openLogoutModal = false" type="button" style="flex: 1; padding: 10px; border: 1px solid #e5e7eb; background: white; border-radius: 10px; font-weight: 600; color: #374151; cursor: pointer;">
                        Batal
                    </button>
                    
                    <form action="{{ route('logout') }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 10px; border: none; background: #e74c3c; border-radius: 10px; font-weight: 600; color: white; cursor: pointer;">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</nav>