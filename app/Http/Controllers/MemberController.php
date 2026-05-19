<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rfid_code' => 'required|unique:members',
            'name' => 'required',
        ]);

        Member::create($request->all());
        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan!');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required',
            'rfid_code' => 'required|unique:members,rfid_code,'.$member->id,
            'points' => 'nullable|integer',
            'balance' => 'nullable|numeric',
        ]);

        $member->update($request->all());
        return redirect()->route('members.index')->with('success', 'Member berhasil diupdate!');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member berhasil dihapus!');
    }
}