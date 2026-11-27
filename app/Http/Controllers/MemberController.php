<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        return view('members.index');
    }

    public function api()
    {
        return Member::latest()->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        Member::create($request->only([
            'name', 'email', 'phone', 'address', 'status'
        ]));

        return redirect()->route('members.index')
            ->with('success', 'Member berhasil ditambahkan!');
    }

    // Mengambil data member untuk modal edit
    public function editData($id)
    {
        return response()->json(Member::findOrFail($id));
    }

    // Menyimpan perubahan data member
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('members', 'email')->ignore($member->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        $member->update($request->only([
            'name', 'email', 'phone', 'address', 'status'
        ]));

        return redirect()->route('members.index')
            ->with('success', 'Member berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();
        return redirect()->route('members.index')
            ->with('success', 'Member berhasil dihapus!');
    }
}