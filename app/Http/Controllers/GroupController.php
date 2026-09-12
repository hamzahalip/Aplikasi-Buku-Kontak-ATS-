<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
{
    $groups = Group::withCount('contacts')->where('user_id', auth()->id())->get(); // Ini akan membuat attribute 'contacts_count'
    return view('groups.index', compact('groups'));
}

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Group::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
        ]);
        return back()->with('success', 'Grup berhasil ditambahkan!');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return back()->with('success', 'Grup berhasil dihapus!');
    }
}