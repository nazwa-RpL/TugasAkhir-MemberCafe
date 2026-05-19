@extends('layouts.app')

@section('title', 'Data Member')
@section('page-title', 'Data Member')
@section('page-subtitle')
Kelola data member <strong>AFTER 3PM</strong>
@endsection

@section('content')
<div style="padding: 20px;">
    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:10px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:white;padding:20px;border-radius:12px;margin-bottom:20px;">
        <h3 style="margin-bottom:16px;">Tambah Member Baru</h3>
        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            <input type="text" name="rfid_code" placeholder="UID RFID" required
                style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
            <input type="text" name="name" placeholder="Nama Member" required
                style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
            <button type="submit"
                style="padding:10px 20px;background:#3b1f0e;color:white;border:none;border-radius:8px;font-family:Poppins;cursor:pointer;">
                + Tambah
            </button>
        </form>
    </div>

    <div style="background:white;padding:20px;border-radius:12px;">
        <table style="width:100%;border-collapse:collapse;font-family:Poppins;">
            <thead>
                <tr style="border-bottom:2px solid #f0e6d3;">
                    <th style="padding:12px;text-align:left;">UID RFID</th>
                    <th style="padding:12px;text-align:left;">Nama</th>
                    <th style="padding:12px;text-align:left;">Poin</th>
                    <th style="padding:12px;text-align:left;">Saldo</th>
                    <th style="padding:12px;text-align:left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr style="border-bottom:1px solid #f5f0eb;">
                    <td style="padding:12px;font-weight:600;">{{ $member->rfid_code }}</td>
                    <td style="padding:12px;">{{ $member->name }}</td>
                    <td style="padding:12px;">{{ $member->points }} pts</td>
                    <td style="padding:12px;">Rp {{ number_format($member->balance, 0, ',', '.') }}</td>
                    <td style="padding:12px;">
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('members.edit', $member->id) }}"
                                style="padding:6px 14px;background:#c8956c;color:white;border-radius:6px;font-family:Poppins;text-decoration:none;">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('members.destroy', $member->id) }}"
                                onsubmit="return confirm('Hapus member ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    style="padding:6px 14px;background:#dc3545;color:white;border:none;border-radius:6px;cursor:pointer;font-family:Poppins;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:20px;text-align:center;color:#999;">Belum ada data member.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection 