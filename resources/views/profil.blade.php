@extends('layouts.app')

@section('title', 'Profil Dekan & Staf - FIP')

@section('content')

<!-- HEADER -->
<div class="header" style="
    background: linear-gradient(135deg,#48C784,#2E9D67);
    color:white; padding:55px 20px;
    text-align:center; border-bottom-left-radius:30px;
    border-bottom-right-radius:30px;">
    
    <h1 style="font-weight:800; font-size:32px; letter-spacing:1px;">
        Profil Dekan & Staf Fakultas
    </h1>

    <p style="opacity:0.95; font-size:17px;">
        Fakultas Ilmu Pendidikan – IKIP Siliwangi
    </p>
</div>


<div class="container py-4">

    <!-- ================= DEKAN ================= -->
    <h3 class="mb-4 mt-4" 
        style="color:#1e6f3a; font-size:26px; font-weight:800; border-left:6px solid #3BAF4A; padding-left:14px;">
        Dekan
    </h3>

    <div class="card p-4 shadow-sm" 
         style="border-radius:20px; border-left:6px solid #3BAF4A;">
        <div class="d-flex align-items-center">
            <img src="{{ asset('assets/foto/dekan.jpg') }}"
                class="rounded-circle me-4 shadow-sm"
                width="120" height="120" style="object-fit:cover;">

            <div>
                <h4 style="font-weight:700;" class="mb-1">Dr. Nama Dekan</h4>
                <p class="text-muted mb-1">Dekan Fakultas Ilmu Pendidikan</p>
                <p class="mb-1">📞 0812-3456-7890</p>
            </div>
        </div>
    </div>


    <!-- ================= SEKRETARIS ================= -->
    <h3 class="mb-4 mt-5" 
        style="color:#1e6f3a; font-size:26px; font-weight:800; border-left:6px solid #3BAF4A; padding-left:14px;">
        Sekretaris Fakultas
    </h3>

    <div class="card p-4 shadow-sm" 
         style="border-radius:20px; border-left:6px solid #3BAF4A;">
        <div class="d-flex align-items-center">
            <img src="{{ asset('assets/foto/sekretaris.jpg') }}"
                class="rounded-circle me-4 shadow-sm"
                width="120" height="120" style="object-fit:cover;">

            <div>
                <h4 style="font-weight:700;" class="mb-1">Nama Sekretaris</h4>
                <p class="text-muted mb-1">Sekretaris Fakultas</p>
                <p class="mb-1">📞 0813-2244-5566</p>
            </div>
        </div>
    </div>


    <!-- ================= STAF ADMINISTRASI ================= -->
    <h3 class="mb-4 mt-5" 
        style="color:#1e6f3a; font-size:26px; font-weight:800; border-left:6px solid #3BAF4A; padding-left:14px;">
        Staf Administrasi
    </h3>

    <div class="row">

        <!-- STAFF 1 -->
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow-sm"
                 style="border-radius:20px; border-top:5px solid #3BAF4A;">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('assets/foto/staf1.jpg') }}"
                        class="rounded-circle me-3 shadow-sm"
                        width="100" height="100" style="object-fit:cover;">

                    <div>
                        <h5 class="mb-1" style="color:#1e6f3a; font-weight:700;">Nama Staf 1</h5>
                        <p class="text-muted mb-1">Staf Administrasi</p>
                        <p class="mb-0">📞 0857-1234-8899</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- STAFF 2 -->
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow-sm"
                 style="border-radius:20px; border-top:5px solid #3BAF4A;">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('assets/foto/staf2.jpg') }}"
                        class="rounded-circle me-3 shadow-sm"
                        width="100" height="100" style="object-fit:cover;">

                    <div>
                        <h5 class="mb-1" style="color:#1e6f3a; font-weight:700;">Nama Staf 2</h5>
                        <p class="text-muted mb-1">Staf Administrasi</p>
                        <p class="mb-0">📞 0812-8833-2211</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= STAFF LAYER 2 ================= -->
    <div class="row">

        <!-- STAFF 3 -->
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow-sm"
                 style="border-radius:20px; border-top:5px solid #3BAF4A;">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('assets/foto/staf3.jpg') }}"
                        class="rounded-circle me-3 shadow-sm"
                        width="100" height="100" style="object-fit:cover;">

                    <div>
                        <h5 class="mb-1" style="color:#1e6f3a; font-weight:700;">Nama Staf 3</h5>
                        <p class="text-muted mb-1">Staf Administrasi</p>
                        <p class="mb-0">📞 0821-9988-3344</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- STAFF 4 -->
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow-sm"
                 style="border-radius:20px; border-top:5px solid #3BAF4A;">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('assets/foto/staf4.jpg') }}"
                        class="rounded-circle me-3 shadow-sm"
                        width="100" height="100" style="object-fit:cover;">

                    <div>
                        <h5 class="mb-1" style="color:#1e6f3a; font-weight:700;">Nama Staf 4</h5>
                        <p class="text-muted mb-1">Staf Administrasi</p>
                        <p class="mb-0">📞 0851-3344-7711</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
