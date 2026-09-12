<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Group;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Menampilkan daftar kontak dengan fitur Live Search.
     */
    public function index(Request $request)
{
    $search = $request->input('search');
    $userId = Auth::id(); // Ambil ID kamu yang sedang login

    // 1. Ambil data kontak hanya milik kamu
    $contacts = Contact::where('user_id', $userId)
        ->when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        })
        ->with(['groups', 'company'])
        ->latest()
        ->get();

    // 2. FILTER GRUP: Hanya yang dibuat oleh kamu
    $groups = Group::where('user_id', $userId)->get();

    // 3. FILTER PERUSAHAAN: Hanya yang dibuat oleh kamu
    $companies = Company::where('user_id', $userId)->get();

    // Jika request AJAX (Live Search)
    if ($request->ajax()) {
        return view('contacts._table', compact('contacts'))->render();
    }

    return view('contacts.index', compact('contacts', 'groups', 'companies'));
}

    /**
     * Menyimpan kontak baru dengan validasi ketat.
     */
    public function store(Request $request)
{
    // 1. Validasi (tambahkan group_ids sebagai array)
    $request->validate([
        'full_name' => 'required',
        'phone_number' => 'required',
        'group_ids' => 'nullable|array', // Validasi array
    ]);

    // 2. Simpan data kontak utama
    $contact = Contact::create([
        'user_id' => Auth::id(),
        'full_name' => $request->full_name,
        'phone_number' => $request->phone_number,
        'company_id' => $request->company_id,
        // group_id di tabel contacts sudah boleh kosong/dihapus nanti
    ]);

    // 3. HUBUNGKAN KE BANYAK GRUP (Tahap Many-to-Many)
    if ($request->has('group_ids')) {
        $contact->groups()->attach($request->group_ids);
    }

    return redirect()->back()->with('success', 'Kontak berhasil disimpan!');
}

    public function destroy($id)
{
    // Cari kontak berdasarkan ID
    $contact = Contact::findOrFail($id);

    // Pastikan hanya pemilik yang bisa menghapus (Keamanan)
    if ($contact->user_id !== auth()->id()) {
        return redirect()->back()->with('error', 'Wah, kamu nggak boleh hapus kontak orang lain ya!');
    }

    // Hapus relasi di tabel perantara (Pivot) terlebih dahulu
    $contact->groups()->detach();

    // Hapus data kontaknya
    $contact->delete();

    return redirect()->route('contacts.index')->with('success', 'Kontak berhasil dihapus!');
}
}