<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AFTER 3PM - Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class="fas fa-clock"></i>
            <span class="logo_name">AFTER 3PM</span>
        </div>
        <ul>
            <li class="active">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </li>
            <li onclick="window.location='{{ route('members.index') }}'">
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
        <div class="sidebar-footer">
            <p>© 2026 AFTER 3PM Cafe</p>
        </div>
    </div>

    <div class="main-content">
        <header>
            <div class="header-left">
                <h1>Welcome Back, Admin!</h1>
                <p>Monitoring operasional <strong>AFTER 3PM</strong> hari ini.</p>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="rfid-input" placeholder="Cari UID atau Nama Member..."
                        onkeydown="if(event.key==='Enter') scanRFID()">
                </div>
                <div class="status-box">
                    <span class="dot"></span> RFID Online
                </div>
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?name=Admin+Cafe&background=d4a373&color=fff" alt="Profile">
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin-left:10px;">
                    @csrf
                    <button type="submit" style="padding:8px 16px;background:#3b1f0e;color:white;border:none;border-radius:8px;font-family:Poppins;cursor:pointer;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <div id="rfid-result" style="display:none; margin:20px 20px 0 20px; padding:16px; border-radius:12px;"></div>

        <div id="content-area">
            <div class="cards">
                <div class="card">
                    <h3>Total Penjualan</h3>
                    <p>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
                </div>
                <div class="card">
                    <h3>Member Aktif</h3>
                    <p>{{ $totalMember }} Pelanggan</p>
                </div>
                <div class="card">
                    <h3>Poin Terpakai</h3>
                    <p>{{ $totalPoin }} Pts</p>
                </div>
            </div>

            <section class="recent-activity">
                <div class="table-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <h2>Kunjungan Member Terbaru</h2>
                    <button class="btn-print"><i class="fas fa-print"></i> Cetak Struk</button>
                </div>
                <table>
                    <thead>
                        <tr><th>Nama</th><th>UID</th><th>Poin</th><th>Saldo</th></tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                        <tr>
                            <td>{{ $member->name }}</td>
                            <td><strong>{{ $member->rfid_code }}</strong></td>
                            <td>{{ $member->points }} Pts</td>
                            <td>Rp {{ number_format($member->balance, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center;color:#999;">Belum ada data member.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    <!-- Modal Struk -->
    <div id="modal-struk" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:flex-start; overflow-y:auto; padding:40px 20px;">
        <div style="background:white; width:320px; margin:0 auto; padding:20px; font-family:'Courier New',monospace;">

            <div style="text-align:center; margin-bottom:10px;">
                <h2 style="font-size:20px; letter-spacing:3px; font-weight:bold;">AFTER 3PM</h2>
                <p style="font-size:11px;">Jl. Cafe Street No. 3PM</p>
                <p style="font-size:11px;">Telp: 021-XXXXXXXX</p>
            </div>
            <hr style="border-top:1px dashed #000; margin:10px 0;">

            <div style="margin-bottom:8px;">
                <label style="font-size:11px;">Nama Kasir:</label>
                <input type="text" id="input-kasir" placeholder="Tulis nama kasir..."
                    style="width:100%; padding:4px 6px; border:1px solid #ddd; border-radius:4px; font-family:'Courier New',monospace; font-size:11px; margin-top:2px;">
            </div>
            <hr style="border-top:1px dashed #000; margin:10px 0;">

            <div id="struk-info" style="font-size:11px;"></div>
            <hr style="border-top:1px dashed #000; margin:10px 0;">

            <div id="struk-tbody" style="font-size:11px;"></div>

            <hr style="border-top:1px dashed #000; margin:10px 0;">
            <div style="text-align:center; font-size:11px;">
                <p>Terima kasih telah menjadi member</p>
                <p>AFTER 3PM CAFE</p>
                <p style="margin-top:4px;">Instagram: @after3pm</p>
            </div>

            <div style="display:flex; gap:8px; margin-top:16px;">
                <button onclick="cetakStruk()" style="flex:1; padding:10px; background:#3b1f0e; color:white; border:none; border-radius:8px; font-family:'Courier New',monospace; cursor:pointer;">🖨️ Cetak</button>
                <button onclick="document.getElementById('modal-struk').style.display='none'" style="flex:1; padding:10px; background:#999; color:white; border:none; border-radius:8px; font-family:'Courier New',monospace; cursor:pointer;">✕ Tutup</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('tugasakhir.js') }}"></script>
</body>
</html>