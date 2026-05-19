<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Order - AFTER 3PM</title>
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
            <li onclick="window.location='{{ route('members.index') }}'">
                <i class="fas fa-users"></i> <span>Data Member</span>
            </li>
            <li onclick="window.location='{{ route('menus.index') }}'">
                <i class="fas fa-utensils"></i> <span>Menu & Catalogue</span>
            </li>
            <li class="active">
                <i class="fas fa-receipt"></i> <span>Riwayat Order</span>
            </li>
            <li><i class="fas fa-plus-circle"></i> <span>Top Up Poin</span></li>
        </ul>
        <div class="sidebar-footer"><p>© 2026 AFTER 3PM Cafe</p></div>
    </div>

    <div class="main-content">
        <header>
            <div class="header-left">
                <h1>Riwayat Order</h1>
                <p>Data transaksi <strong>AFTER 3PM</strong></p>
            </div>
        </header>

        <div style="padding: 20px;">
            @if(session('success'))
                <div style="background:#d4edda;color:#155724;padding:10px;border-radius:8px;margin-bottom:16px;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Tambah Order -->
            <div style="background:white;padding:20px;border-radius:12px;margin-bottom:20px;">
                <h3 style="margin-bottom:16px;">Tambah Order Baru</h3>
                <form method="POST" action="{{ route('orders.store') }}">
                    @csrf
                    <select name="member_id" required
                        style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
                        <option value="">Pilih Member</option>
                        @foreach($members as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="total" placeholder="Total Harga" required
                        style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
                    <input type="number" name="points_used" placeholder="Poin Digunakan (opsional)"
                        style="padding:10px;border:1px solid #ddd;border-radius:8px;margin-right:8px;font-family:Poppins;">
                    <button type="submit"
                        style="padding:10px 20px;background:#3b1f0e;color:white;border:none;border-radius:8px;font-family:Poppins;cursor:pointer;">
                        + Tambah
                    </button>
                </form>
            </div>

            <!-- Tabel Order -->
            <div style="background:white;padding:20px;border-radius:12px;">
                <table style="width:100%;border-collapse:collapse;font-family:Poppins;">
                    <thead>
                        <tr style="border-bottom:2px solid #f0e6d3;">
                            <th style="padding:12px;text-align:left;">ID</th>
                            <th style="padding:12px;text-align:left;">Member</th>
                            <th style="padding:12px;text-align:left;">Total</th>
                            <th style="padding:12px;text-align:left;">Poin Digunakan</th>
                            <th style="padding:12px;text-align:left;">Status</th>
                            <th style="padding:12px;text-align:left;">Tanggal</th>
                            <th style="padding:12px;text-align:left;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr style="border-bottom:1px solid #f5f0eb;">
                            <td style="padding:12px;">#{{ $order->id }}</td>
                            <td style="padding:12px;">{{ $order->member->name }}</td>
                            <td style="padding:12px;">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td style="padding:12px;">{{ $order->points_used }} Pts</td>
                            <td style="padding:12px;color:green;">{{ $order->status }}</td>
                            <td style="padding:12px;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td style="padding:12px;">
                                <form method="POST" action="{{ route('orders.destroy', $order->id) }}"
                                    onsubmit="return confirm('Hapus order ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="padding:6px 14px;background:#dc3545;color:white;border:none;border-radius:6px;cursor:pointer;font-family:Poppins;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="padding:20px;text-align:center;color:#999;">Belum ada riwayat order.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>