<?php
// register.php
require_once 'config/koneksi.php';

// Jika sudah login, tidak boleh registrasi lagi, langsung lempar ke dashboard
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } else if ($_SESSION['role'] === 'user') {
        header("Location: user/dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Ticket System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            background: #ffffff;
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .btn-register {
            background: #4f46e5;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }
        .btn-register:hover {
            background: #4338ca;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card register-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark mb-1">Buat Akun</h3>
                    <p class="text-muted small">Daftarkan akun sistem tiket kamu di sini</p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger py-2 text-center small border-0 mb-3" style="border-radius: 10px;">
                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="proses_register.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Okta Rosyidah" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Buat password aman..." required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Mendaftar Sebagai (Role)</label>
                        <select name="role" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Hak Akses --</option>
                            <option value="user">User / Pembeli Tiket</option>
                            <option value="admin">Admin / Pengelola Sistem</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="btn_register" class="btn btn-primary btn-register w-100 mb-3">Daftar Sekarang</button>
                    
                    <div class="text-center">
                        <span class="small text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-semibold" style="color: #4f46e5;">Sign In</a></span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>