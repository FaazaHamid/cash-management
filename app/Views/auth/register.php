<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CashApp</title>
    <link rel="icon" href="<?= base_url('images/favicon.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style-v2.css') ?>">
</head>
<body>

<div id="splash-screen">
    <img src="<?= base_url('images/logo.png') ?>" alt="Logo" class="splash-logo">
    <div class="splash-text">MENYIAPKAN FORM...</div>
</div>

<div class="split-container animate-enter">

    <div class="gradient-panel left-side">
        <h1>Selamat Datang!</h1>
        <p class="subtitle">
            Untuk tetap terhubung dengan kami, silakan login dengan akun pribadimu.
        </p>
        <a href="/login" class="btn btn-outline-white">MASUK AJA</a>
    </div>
    
    <div class="form-panel">
        <h1 class="text-dark">Buat Akun Baru</h1>
        
        <div class="social-container">
            <a href="#" class="social"><i class="fab fa-google"></i></a>
            <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <span style="font-size: 12px; color: #777;">atau gunakan email untuk mendaftar</span>

        <form action="<?= base_url('register') ?>" method="post" style="width: 100%; max-width: 350px; margin-top: 20px;">
            <?= csrf_field(); ?>
            
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger small p-2 mb-3" style="border-radius: 8px; font-size: 12px;">
                    <ul class="mb-0 ps-3">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="<?= old('name') ?>" required>
            <input type="email" name="email" class="form-control" placeholder="Email" value="<?= old('email') ?>" required>
            <input type="password" name="password" class="form-control" placeholder="Kata Sandi" required>
            <input type="password" name="confpassword" class="form-control" placeholder="Ulangi Kata Sandi" required>
            
            <button type="submit" class="btn btn-solid-purple">DAFTAR AKUN</button>
        </form>
    </div>

</div>

<script>
    // SCRIPT SPLASH SCREEN
    window.addEventListener("load", function () {
        const splash = document.querySelector("#splash-screen");
        // Tahan sebentar (1.5 detik) buat Register
        setTimeout(() => {
            splash.classList.add("hidden");
        }, 1500); 
    });
</script>

</body>
</html>