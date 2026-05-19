@extends('layouts.app')

@section('title', 'Menu & Catalogue')
@section('page-title', 'Menu & Catalogue')
@section('page-subtitle')
Kelola menu <strong>AFTER 3PM</strong>
@endsection

@section('content')
<div style="padding: 20px;">
    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:10px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:white;padding:20px;border-radius:12px;margin-bottom:20px;">
        <h3 style="margin-bottom:16px;">Tambah Menu Baru</h3>
        <form method="POST" action="{{ route('menus.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Nama Menu" required
                style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
            <input type="number" name="price" placeholder="Harga" required
                style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
            <select name="category" required
                style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
                <option value="">Pilih Kategori</option>
                <option value="Minuman">Minuman</option>
                <option value="Makanan">Makanan</option>
                <option value="Snack">Snack</option>
            </select>
            <input type="text" name="description" placeholder="Deskripsi (opsional)"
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
                    <th style="padding:12px;text-align:left;">Nama Menu</th>
                    <th style="padding:12px;text-align:left;">Kategori</th>
                    <th style="padding:12px;text-align:left;">Harga</th>
                    <th style="padding:12px;text-align:left;">Deskripsi</th>
                    <th style="padding:12px;text-align:left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                <tr style="border-bottom:1px solid #f5f0eb;">
                    <td style="padding:12px;font-weight:600;">{{ $menu->name }}</td>
                    <td style="padding:12px;">{{ $menu->category }}</td>
                    <td style="padding:12px;">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td style="padding:12px;">{{ $menu->description ?? '-' }}</td>
                    <td style="padding:12px;">
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('menus.edit', $menu->id) }}"
                                style="padding:6px 14px;background:#c8956c;color:white;border-radius:6px;font-family:Poppins;text-decoration:none;">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('menus.destroy', $menu->id) }}"
                                onsubmit="return confirm('Hapus menu ini?')">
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
                    <td colspan="5" style="padding:20px;text-align:center;color:#999;">Belum ada menu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection