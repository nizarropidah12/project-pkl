<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'FIP')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        * { font-family: "Poppins", sans-serif; }
        body { background: #eef6f1; display: flex; margin: 0; }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(15px);
            border-right: 1px solid rgba(0, 0, 0, 0.08);
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            box-shadow: 4px 0 15px rgba(0,0,0,0.08);
            text-align: center;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            margin-bottom: 10px;
            font-size: 16px;
            border-radius: 12px;
            color: #2f3e35;
            text-decoration: none;
            transition: 0.3s;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }

        .sidebar a i {
            font-size: 18px;
            margin-right: 10px;
        }

        /* HOVER & ACTIVE */
        .sidebar a:hover, 
        .sidebar a.active { 
            background: linear-gradient(135deg, #48c784, #2e9d67);
            color: white;
            transform: translateX(6px);
            box-shadow: 0 4px 12px rgba(46, 157, 103, 0.3);
        }

        /* BRAND */
        .sidebar .brand { 
            font-size: 22px; 
            font-weight: 800; 
            color: #2e9d67; 
            margin-bottom: 35px; 
        }

        /* CONTENT */
        .content { 
            margin-left: 260px; 
            width: calc(100% - 260px); 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
        }

        /* FOOTER */
        footer { 
            background: #2e9d67;
            color: white; 
            padding: 20px; 
            text-align: center; 
            margin-top: auto; 
            border-top-left-radius: 20px; 
            border-top-right-radius: 20px; 
        }
    </style>
</head>
<body>

    <div class="sidebar">

        <!-- LOGO + TEXT -->
<div class="d-flex align-items-center justify-content-center mb-4" style="gap: 12px;">
    <img src="{{ asset('logo-ikip.png') }}"
         alt="Logo IKIP"
         style="width: 50px; height: 50px; object-fit: contain;">

    <div style="text-align: left; line-height: 1.2;">
        <div style="font-size: 18px; font-weight: 700; color:#2e9d67;">
            FIP
        </div>
        <div style="font-size: 18px; font-weight: 700; color:#2e9d67;">
            IKIP SILIWANGI
        </div>
    </div>
</div>



        <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Beranda
        </a>

        <a href="{{ route('pengajuan') }}" class="{{ Request::is('pengajuan') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Pengajuan Surat
        </a>

        <a href="{{ route('riwayat-pengajuan') }}" class="{{ Request::is('riwayat-pengajuan') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Riwayat Pengajuan
        </a>

        <a href="{{ route('profil') }}" class="{{ Request::is('profil') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Profil Dekan & Staf
        </a>


        <!-- LOGOUT BUTTON -->
    <form action="{{ route('logout') }}" method="POST" class="mt-3" style="position: absolute; bottom: 30px; left: 20px; width: calc(100% - 40px);">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')

        <footer>
            &copy; 2025 Fakultas Ilmu Pendidikan | IKIP SILIWANGI
        </footer>
    </div>

</body>
</html>
