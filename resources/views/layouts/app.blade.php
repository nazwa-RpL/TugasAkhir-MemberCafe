<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AFTER 3PM - @yield('title')</title>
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
            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                onclick="window.location='{{ route('dashboard') }}'">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </li>
            <li class="{{ request()->routeIs('members.*') ? 'active' : '' }}"
                onclick="window.location='{{ route('members.index') }}'">
                <i class="fas fa-users"></i> <span>Data Member</span>
            </li>
            <li class="{{ request()->routeIs('menus.*') ? 'active' : '' }}"
                onclick="window.location='{{ route('menus.index') }}'">
                <i class="fas fa-utensils"></i> <span>Menu & Catalogue</span>
            </li>
            <li class="{{ request()->routeIs('orders.*') ? 'active' : '' }}"
                onclick="window.location='{{ route('orders.index') }}'">
                <i class="fas fa-receipt"></i> <span>Riwayat Order</span>
            </li>
            <li class="{{ request()->routeIs('topups.*') ? 'active' : '' }}"
                onclick="window.location='{{ route('topups.index') }}'">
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
                <h1>@yield('page-title')</h1>
                <p>@yield('page-subtitle')</p>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari UID atau Nama Member...">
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

        <div id="content-area">
            @yield('content')
        </div>
    </div>

    <script src="{{ asset('tugasakhir.js') }}"></script>
</body>
</html>