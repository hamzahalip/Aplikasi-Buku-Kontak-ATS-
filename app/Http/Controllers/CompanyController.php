<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
{
    $companies = Company::withCount('contacts')->where('user_id', auth()->id())->get();
    return view('companies.index', compact('companies'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);
        Company::create([
            'name' => $request->name,
            'address' => $request->address,
            'user_id' => auth()->id(),
        ]);
        return back()->with('success', 'Perusahaan berhasil ditambahkan!');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return back()->with('success', 'Perusahaan berhasil dihapus!');
    }
}