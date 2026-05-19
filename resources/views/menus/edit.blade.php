@extends('layouts.app')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')
@section('page-subtitle')
Update menu <strong>AFTER 3PM</strong>
@endsection

@section('content')
<div style="padding:20px;">
    <div style="background:white;padding:30px;border-radius:12px;max-width:500px;">
        <form method="POST" action="{{ route('menus.update', $menu->id) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">Nama Menu</label>
                <input type="text" name="name" value="{{ $menu->name }}" required
                    style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">Harga (Rp)</label>
                <input type="number" name="price" value="{{ $menu->price }}" required
                    style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">Kategori</label>
                <select name="category" required
                    style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
                    <option value="Minuman" {{ $menu->category == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Makanan" {{ $menu->category == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="Snack" {{ $menu->category == 'Snack' ? 'selected' : '' }}>Snack</option>
                </select>
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">Deskripsi (opsional)</label>
                <input type="text" name="description" value="{{ $menu->description }}"
                    style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit"
                    style="padding:10px 24px;background:#3b1f0e;color:white;border:none;border-radius:8px;font-family:Poppins;cursor:pointer;">
                    Simpan
                </button>
                <a href="{{ route('menus.index') }}"
                    style="padding:10px 24px;background:#999;color:white;border-radius:8px;font-family:Poppins;text-decoration:none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection