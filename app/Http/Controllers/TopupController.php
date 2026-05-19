<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use App\Models\Member;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    public function index()
    {
        $topups = Topup::with('member')->latest()->get();
        $members = Member::all();
        return view('topups.index', compact('topups', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required',
            'points' => 'required|integer',
            'amount' => 'required|integer',
        ]);

        Topup::create($request->all());

        // Update poin member
        $member = Member::find($request->member_id);
        $member->points += $request->points;
        $member->balance += $request->amount;
        $member->save();

        return redirect()->route('topups.index')->with('success', 'Top up poin berhasil!');
    }
}