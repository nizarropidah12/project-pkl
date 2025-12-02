<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'FIP')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        * { font-family: "Poppins", sans-serif; }
        body { background: #eef2f7; display: flex; margin: 0; }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255, 255, 255, 0.3);
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        .sidebar .brand { font-size: 26px; font-weight: 800; color: #3b6fd6; margin-bottom: 40px; text-align: center; }
        .sidebar a {
    display: flex;
    align-items: center;
    padding: 12px 18px;
    margin-bottom: 10px;
    font-size: 16px;
    border-radius: 12px;
    color: #333;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 500;
    
    /* Tambahan efek agar tidak flat */
    background: rgba(255, 255, 255, 0.6);
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

        .sidebar a:hover, .sidebar a.active { 
            background: linear-gradient(135deg, #5a8dee, #3b6fd6); 
            color: white; 
            transform: translateX(6px); 
            box-shadow: 0 4px 12px rgba(59, 111, 214, 0.3); 
        }

        /* CONTENT */
        .content { margin-left: 260px; width: calc(100% - 260px); display: flex; flex-direction: column; min-height: 100vh; }

        /* FOOTER */
        footer { background: #3b6fd6; color: white; padding: 20px; text-align: center; margin-top: auto; border-top-left-radius: 20px; border-top-right-radius: 20px; }
    </style>
</head>
<body>

   <div class="sidebar">
    <div class="brand">FIP IKIP SILIWANGI</div>
    <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">🏠 Beranda</a>
    <a href="{{ route('pengajuan') }}" class="{{ Request::is('pengajuan') ? 'active' : '' }}">📝 Pengajuan Surat</a>
    <a href="{{ route('riwayat-pengajuan') }}" class="{{ Request::is('riwayat-pengajuan') ? 'active' : '' }}">📜 Riwayat Pengajuan</a>
    <a href="#profil" class="{{ Request::is('profil') ? 'active' : '' }}">👤 Profil Dekan & Staf</a>
    <a href="#">📘 Panduan / FAQ</a>
</div>



    <!-- CONTENT -->
    <div class="content">
        @yield('content')

        <!-- FOOTER -->
        <footer>
            &copy; 2025 Fakultas Ilmu Pendidikan | IKIP SILIWANGI
        </footer>
    </div>

</body>
</html>
