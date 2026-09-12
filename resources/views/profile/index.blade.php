@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
    
    <div style="margin-bottom: 20px;">
        <a href="{{ route('dashboard') }}" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div style="background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border: 1px solid #eee;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px; text-align: center; color: white;">
            <div style="width: 90px; height: 90px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: 800; border: 4px solid rgba(255,255,255,0.3);">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <h2 style="margin: 0; font-size: 22px; font-weight: 700;">{{ Auth::user()->name }}</h2>
            <p style="margin: 5px 0 0; opacity: 0.8; font-size: 14px;">{{ Auth::user()->email }}</p>
        </div>

        <div style="padding: 30px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div style="padding: 20px; background: #f8fafc; border-radius: 16px; border: 1px solid #f1f5f9;">
                    <h3 style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Status</h3>
                    <p style="margin: 0; font-weight: 700; color: #334155;">Student PPLG</p>
                    <p style="margin: 0; color: #64748b; font-size: 13px;">SMK Wikrama 1 Garut</p>
                </div>

                <div style="padding: 20px; background: #f8fafc; border-radius: 16px; border: 1px solid #f1f5f9;">
                    <h3 style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Bergabung</h3>
                    <p style="margin: 0; font-weight: 700; color: #334155;">{{ Auth::user()->created_at->format('d M Y') }}</p>
                    <p style="margin: 0; color: #64748b; font-size: 13px;">Member Aktif</p>
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <a href="{{ route('profile.edit') }}" style="flex: 1; text-align: center; padding: 12px; background: #667eea; color: white; text-decoration: none; border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-edit"></i> Edit Profil
                </a>
                <button @click="openLogoutModal = true" type="button" style="flex: 1; padding: 12px; background: #fee2e2; color: #ef4444; border: none; border-radius: 12px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection