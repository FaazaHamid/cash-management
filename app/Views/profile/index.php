<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="icon" href="<?= base_url('images/favicon.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style-v2.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="/dashboard">
        <img src="<?= base_url('images/logo.png') ?>" alt="Logo">
    </a>
    <div class="d-flex align-items-center ms-auto">
        <a href="/dashboard" class="text-decoration-none fw-bold text-muted me-3">
            <i class="fas fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
  </div>
</nav>

<div class="container main-content">
    
    <div class="row mb-4 animate-enter">
        <div class="col-12 text-center">
            <h2 class="fw-bold">Profil Saya</h2>
            <p class="text-muted">Kelola informasi akun dan keamananmu.</p>
        </div>
    </div>

    <div class="row animate-enter" style="animation-delay: 0.1s;">
        
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 p-4 shadow-sm">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-user fa-3x text-secondary"></i>
                    </div>
                    <h5 class="fw-bold"><?= $user['name'] ?></h5>
                    <p class="text-muted small"><?= $user['email'] ?></p>
                </div>

                <form id="formProfile">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                    </div>
                    <button type="submit" class="btn w-100 py-2 fw-bold rounded-pill text-white" style="background: var(--dash-primary); border:none;">
                        SIMPAN PERUBAHAN
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 p-4 shadow-sm">
                <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-lock me-2 text-warning"></i>Keamanan</h5>
                
                <form id="formPassword">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Password Lama</label>
                        <input type="password" name="old_password" class="form-control" placeholder="••••••" required>
                    </div>
                    <hr class="my-4" style="opacity: 0.1;">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small text-muted">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password baru" required>
                    </div>
                    <button type="submit" class="btn w-100 py-2 fw-bold rounded-pill btn-outline-danger">
                        GANTI PASSWORD
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. UPDATE BIODATA
    $('#formProfile').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?= base_url('profile/update') ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "JSON",
            success: function(res) {
                if(res.status == 'success') {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false })
                    .then(() => location.reload());
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function() { Swal.fire('Error', 'Server bermasalah', 'error'); }
        });
    });

    // 2. GANTI PASSWORD
    $('#formPassword').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?= base_url('profile/password') ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "JSON",
            success: function(res) {
                if(res.status == 'success') {
                    Swal.fire({ icon: 'success', title: 'Aman!', text: res.message, timer: 1500, showConfirmButton: false })
                    .then(() => { 
                        $('#formPassword')[0].reset(); // Kosongin form password
                    });
                } else {
                    Swal.fire('Ups...', res.message, 'error');
                }
            },
            error: function() { Swal.fire('Error', 'Server bermasalah', 'error'); }
        });
    });
</script>

</body>
</html>