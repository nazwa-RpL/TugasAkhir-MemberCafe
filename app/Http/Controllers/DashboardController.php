<?php

namespace App\Http\Controllers;

use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
{
    $totalMember = Member::count();
    $totalPoin = Member::sum('points');
    $totalPenjualan = \App\Models\Order::sum('total');
    $members = Member::latest()->take(5)->get();

    return view('dashboard', compact('totalMember', 'totalPoin', 'totalPenjualan', 'members'));
}
}