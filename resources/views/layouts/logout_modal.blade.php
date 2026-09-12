<div x-show="openLogoutModal" 
     x-cloak 
     style="position: fixed; inset: 0; z-index: 99999; display: flex; align-items: center; justify-content: center; background-color: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100">
    
    <div @click.away="openLogoutModal = false" 
         style="background: white; border-radius: 28px; padding: 40px; width: 90%; max-width: 400px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
        
        <div style="background: #fee2e2; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <i class="fas fa-sign-out-alt" style="color: #ef4444; font-size: 30px;"></i>
        </div>

        <h3 style="font-size: 24px; font-weight: 800; color: #1e293b; margin-bottom: 10px;">Mau keluar?</h3>
        <p style="color: #64748b; margin-bottom: 30px; font-size: 15px;">Sesi kamu akan berakhir. Jangan lupa balik lagi ya!</p>
        
        <div style="display: flex; gap: 12px;">
            <button @click="openLogoutModal = false" 
                    style="flex: 1; padding: 12px; background: #f1f5f9; color: #475569; border: none; border-radius: 12px; font-weight: 700; cursor: pointer;">
                Batal
            </button>
            
            <form method="POST" action="{{ route('logout') }}" style="flex: 1;">
                @csrf
                <button type="submit" 
                        style="width: 100%; padding: 12px; background: #ef4444; color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer;">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>