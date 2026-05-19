<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Member - AFTER 3PM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class="fas fa-clock"></i>
            <span class="logo_name">AFTER 3PM</span>
        </div>
        <ul>
            <li onclick="window.location='{{ route('dashboard') }}'">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </li>
            <li class="active">
                <i class="fas fa-users"></i> <span>Data Member</span>
            </li>
            <li onclick="window.location='{{ route('menus.index') }}'">
                <i class="fas fa-utensils"></i> <span>Menu & Catalogue</span>
            </li>
            <li onclick="window.location='{{ route('orders.index') }}'">
                <i class="fas fa-receipt"></i> <span>Riwayat Order</span>
            </li>
            <li onclick="window.location='{{ route('topups.index') }}'">
                <i class="fas fa-plus-circle"></i> <span>Top Up Poin</span>
            </li>
        </ul>
        <div class="sidebar-footer"><p>© 2026 AFTER 3PM Cafe</p></div>
    </div>

    <div class="main-content">
        <header>
            <div class="header-left">
                <h1>Edit Member</h1>
                <p>Update data member <strong>AFTER 3PM</strong></p>
            </div>
        </header>

        <div style="padding:20px;">
            <div style="background:white;padding:30px;border-radius:12px;max-width:500px;">
                <form method="POST" action="{{ route('members.update', $member->id) }}">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">UID RFID</label>
                        <input type="text" name="rfid_code" value="{{ $member->rfid_code }}" required
                            style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
                    </div>

                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">Nama Member</label>
                        <input type="text" name="name" value="{{ $member->name }}" required
                            style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
                    </div>

                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">Poin</label>
                        <input type="number" name="points" value="{{ $member->points }}"
                            style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
                    </div>

                    <div style="margin-bottom:24px;">
                        <label style="display:block;font-size:13px;color:#555;margin-bottom:6px;">Saldo (Rp)</label>
                        <input type="number" name="balance" value="{{ $member->balance }}"
                            style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-family:Poppins;font-size:14px;">
                    </div>

                    <div style="display:flex;gap:10px;">
                        <button type="submit"
                            style="padding:10px 24px;background:#3b1f0e;color:white;border:none;border-radius:8px;font-family:Poppins;cursor:pointer;">
                            Simpan
                        </button>
                        <a href="{{ route('members.index') }}"
                            style="padding:10px 24px;background:#999;color:white;border-radius:8px;font-family:Poppins;text-decoration:none;">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>