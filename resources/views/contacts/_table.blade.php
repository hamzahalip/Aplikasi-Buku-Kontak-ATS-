<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/50 border-b border-slate-100">
                <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Nama Lengkap</th>
                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Nomor Telepon</th>
                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Grup</th>
                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Perusahaan</th>
                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Update Terakhir</th>
                <th class="px-8 py-5 text-xs font-bold text-slate-400 uppercase tracking-[0.2em] text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($contacts as $contact)
            <tr class="hover:bg-slate-50/80 transition-colors group">
                <td class="px-8 py-5">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-md shadow-indigo-100">
                            {{ strtoupper(substr($contact->full_name, 0, 2)) }}
                        </div>
                        <span class="font-bold text-slate-900 tracking-tight">{{ $contact->full_name }}</span>
                    </div>
                </td>
                <td class="px-6 py-5">
                    @php
                        // Logika Normalisasi Nomor untuk WhatsApp
                        $cleanNumber = preg_replace('/[^0-9]/', '', $contact->phone_number);
                        if (strpos($cleanNumber, '0') === 0) {
                            $cleanNumber = '62' . substr($cleanNumber, 1);
                        }
                    @endphp
                    <div class="flex flex-col">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-2 text-slate-600 font-medium">
                                <i class="fas fa-phone-alt text-[10px] text-indigo-400"></i>
                                {{ $contact->phone_number }}
                            </div>
                            <a href="tel:{{ $contact->phone_number }}" class="w-6 h-6 flex items-center justify-center rounded-full bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all shadow-sm" title="Telepon Sekarang">
                                <i class="fas fa-phone text-[8px]"></i>
                            </a>
                        </div>
                        
                        <a href="https://wa.me/{{ $cleanNumber }}?text=Pesan%20dari%20Buku%20Kontak:%20Halo%20{{ urlencode($contact->full_name) }},%20apa%20kabar?"
                           target="_blank" 
                           class="text-[10px] font-bold text-emerald-500 hover:text-emerald-600 uppercase tracking-widest mt-2 flex items-center gap-1.5 transition-colors">
                            <i class="fab fa-whatsapp text-sm"></i> Chat WhatsApp
                        </a>
                    </div>
                </td>
                <td class="px-6 py-5">
                    @if($contact->groups->count() > 0)
                        <div class="flex flex-wrap gap-1">
                            @foreach($contact->groups as $group)
                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-wider border border-indigo-100">
                                    {{ $group->name }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <span class="text-slate-300 text-xs italic">Tanpa Grup</span>
                    @endif
                </td>
                <td class="px-6 py-5">
                    @if($contact->company)
                        <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-[10px] font-black uppercase tracking-wider">
                            {{ $contact->company->name }}
                        </span>
                    @else
                        <span class="text-slate-300 text-xs italic">Umum</span>
                    @endif
                </td>
                <td class="px-6 py-5 text-sm text-slate-400 font-medium">
                    {{ $contact->updated_at->diffForHumans() }}
                </td>
                <td class="px-8 py-5 text-right">
                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus kontak ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-8 py-20 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-inbox text-3xl text-slate-200"></i>
                        </div>
                        <p class="text-slate-400 font-medium">Belum ada data kontak ditemukan.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>