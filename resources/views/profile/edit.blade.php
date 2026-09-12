@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div style="max-width: 600px; margin: 40px auto; padding: 0 20px;">
    
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('profile') }}" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #1e293b;">Pengaturan Profil</h2>
    </div>

    <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border: 1px solid #eee;">
        
        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; font-size: 14px; font-weight: 600; color: #475569; margin-bottom: 8px;">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required autofocus
                    style="width: 100%; padding: 12px 16px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; transition: 0.3s; font-size: 15px;"
                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 4px rgba(102, 126, 234, 0.1)';"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                @error('name') <span style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label for="email" style="display: block; font-size: 14px; font-weight: 600; color: #475569; margin-bottom: 8px;">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required
                    style="width: 100%; padding: 12px 16px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; transition: 0.3s; font-size: 15px;"
                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 4px rgba(102, 126, 234, 0.1)';"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                @error('email') <span style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 25px;">
                <button type="submit" style="flex: 1; padding: 12px; background: #667eea; color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: 0.3s;"
                    onmouseover="this.style.background='#5a67d8'" onmouseout="this.style.background='#667eea'">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- <div style="margin-top: 20px; background: #fff1f2; border: 1px solid #ffe4e6; padding: 20px; border-radius: 20px;">
        <h4 style="margin: 0; color: #be123c; font-size: 14px; font-weight: 700;">Zona Bahaya</h4>
        <p style="margin: 5px 0 15px; color: #e11d48; font-size: 12px;">Menghapus akun akan menghilangkan semua data kontak secara permanen.</p>
        <button @click="confirmAccountDeletion = true" style="background: #be123c; color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
            Hapus Akun
        </button>
    </div> --}}
</div>
@endsection