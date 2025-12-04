<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin/Mahasiswa - FIP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #a8d5ba, #2e9d67);
            font-family: 'Poppins', sans-serif;
            color: white;
        }

        .container-wrapper {
            display: flex;
            width: 900px;
            background: #eceff1;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .sidebar {
            width: 300px;
            background: linear-gradient(135deg, #2e9d67, #1d8f5c);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .sidebar .brand {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }

        .sidebar i {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .sidebar p {
            text-align: center;
            font-size: 14px;
        }

        .login-container {
            flex: 1;
            padding: 50px;
            text-align: center;
        }

        h2 {
            color: #2e9d67;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #2e9d67;
        }

        .input-group {
            position: relative;
        }

        .eye-icon {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .eye-icon i {
            color: #2e9d67;
            font-size: 18px;
        }

        .btn-primary {
            background: #2e9d67;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #1d8f5c;
            transform: scale(1.05);
        }

        .footer-text {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }

        .footer-text a {
            color: #2e9d67;
            font-weight: bold;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <!-- Sidebar -->
<div class="sidebar">
    <img src="{{ asset('logo-ikip.png') }}" alt="Logo IKIP" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 15px; border-radius: 10px;">
    <div class="brand">FIP IKIP Siliwangi</div>
    <p>Layanan Pengajuan Surat Menyurat</p>
</div>


        <!-- Login Form -->
        <div class="login-container">
            <h2>Login</h2>
            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3 text-start">
                    <label class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label">Password:</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" id="password" required>
                        <div class="eye-icon" onclick="togglePassword()">
                            <i id="eye-icon" class="fas fa-eye-slash"></i>
                        </div>
                    </div>
                </div>

                @error('email')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="footer-text">
                &copy; 2025 Fakultas Ilmu Pendidikan | IKIP SILIWANGI
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var eyeIcon = document.getElementById("eye-icon");
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>
</html>
