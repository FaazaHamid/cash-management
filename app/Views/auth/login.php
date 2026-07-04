<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - CashApp</title>
    <link rel="icon" href="<?= base_url('images/favicon.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style-v2.css') ?>">
</head>
<body>

<div id="splash-screen">
    <img src="<?= base_url('images/logo.png') ?>" alt="Logo" class="splash-logo">
    <div class="splash-text">MEMUAT APLIKASI...</div>
</div>

<div class="split-container login-mode animate-enter">
    
    <div class="form-panel">
        <h1 class="text-dark">Masuk Akun</h1>
        
        <div class="social-container">
            <a href="#" class="social"><i class="fab fa-google"></i></a>
            <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <span style="font-size: 12px; color: #777;">atau gunakan akun email anda</span>

        <form id="formLogin" style="width: 100%; max-width: 350px; margin-top: 20px;">
            <?= csrf_field(); ?>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Kata Sandi" required>
            
            <a href="#" style="font-size: 12px; color: #333; text-decoration: none; margin: 15px 0; display: block;">Lupa kata sandi?</a>
            
            <button type="submit" class="btn btn-solid-purple" id="btnLogin">MASUK SEKARANG</button>
        </form>
    </div>

    <div class="gradient-panel">
        <h1>Halo, Sobat Cuan!</h1>
        <p class="subtitle">
            Masukan data dirimu dan mulai atur keuanganmu sekarang juga bersama CashApp.
        </p>
        <a href="/register" class="btn btn-outline-white">DAFTAR BARU</a>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // --- SCRIPT SPLASH SCREEN ---
    window.addEventListener("load", function () {
        const splash = document.querySelector("#splash-screen");
        
        // Tahan Splash Screen selama 2.5 detik biar logonya kelihatan dulu
        setTimeout(() => {
            splash.classList.add("hidden"); // Hilangkan Splash Screen
        }, 2500); // 2500 ms = 2.5 detik
    });

    // --- SCRIPT AJAX LOGIN ---
    $(document).ready(function() {
        $('#formLogin').submit(function(e) {
            e.preventDefault();
            $('#btnLogin').html('<i class="fas fa-circle-notch fa-spin"></i> Memproses...').prop('disabled', true);
            $.ajax({
                url: "<?= base_url('login') ?>", type: "POST", data: $(this).serialize(), dataType: "JSON",
                success: function(response) {
                    $('#btnLogin').html('MASUK SEKARANG').prop('disabled', false);
                    if (response.status == 'success') {
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, showConfirmButton: false, timer: 1500 }).then(() => { window.location.href = response.redirect; });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                    }
                },
                error: function() {
                    $('#btnLogin').html('MASUK SEKARANG').prop('disabled', false);
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal terhubung ke server.' });
                }
            });
        });
    });
</script>
</body>
</html>