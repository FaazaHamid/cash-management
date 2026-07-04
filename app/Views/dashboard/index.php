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
    <a class="navbar-brand" href="#">
        <img src="<?= base_url('images/logo.png') ?>" alt="CashApp Logo">
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        
        <li class="nav-item me-3">
            <a href="/profile" class="nav-profile-btn shadow-sm">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($userName) ?>&background=00d2d3&color=fff&bold=true" alt="Profil" class="nav-profile-img">
                <div class="d-none d-md-block"> 
                    <span class="nav-profile-name"><?= $userName ?></span>
                </div>
            </a>
        </li>

        <li class="nav-item">
          <a class="btn btn-nav-icon shadow-sm text-danger" href="#" onclick="confirmLogout(event)" title="Keluar">
            <i class="fas fa-power-off"></i>
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container main-content">
    
    <div class="row mb-4 animate-enter">
        <div class="col-12">
            <h2 class="fw-bold">Overview Keuangan</h2>
            <p class="text-muted">Cek kondisi dompetmu hari ini.</p>
        </div>
    </div>

    <div class="row mb-4 animate-enter">
        <div class="col-md-12 mb-4">
            <div class="saldo-box">
                <div class="d-flex justify-content-between align-items-center position-relative" style="z-index: 2;">
                    <div>
                        <p>Sisa Saldo Kamu</p>
                        <h1 class="saldo-amount mb-0">Rp <?= number_format($balance, 0, ',', '.') ?></h1>
                    </div>
                    <div class="saldo-icon-bg">
                        <i class="fas fa-wallet fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-income"><i class="fas fa-arrow-down"></i></div>
                    <div>
                        <p class="text-muted mb-0 small fw-bold">Pemasukan</p>
                        <h3 class="fw-bold text-success mb-0">Rp <?= number_format($income, 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-expense"><i class="fas fa-arrow-up"></i></div>
                    <div>
                        <p class="text-muted mb-0 small fw-bold">Pengeluaran</p>
                        <h3 class="fw-bold text-danger mb-0">Rp <?= number_format($expense, 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row animate-enter" style="animation-delay: 0.1s;">
        <div class="col-lg-8 mb-4">
            <div class="card h-100 p-4 border-0">
                <div class="card-body p-0">
                    <h5 class="card-title fw-bold mb-4">Analisis Keuangan</h5>
                    <div style="height: 300px; display: flex; justify-content: center;">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card h-100 p-4 border-0">
                <div class="card-body p-0">
                    <h5 class="card-title fw-bold mb-4">Aksi Cepat</h5>
                    <div class="d-grid gap-3">
                        <button class="btn btn-action btn-action-income" data-bs-toggle="modal" data-bs-target="#modalIncome">
                            <i class="fas fa-plus-circle"></i> Catat Pemasukan
                        </button>
                        
                        <button class="btn btn-action btn-action-expense" data-bs-toggle="modal" data-bs-target="#modalExpense">
                            <i class="fas fa-minus-circle"></i> Catat Pengeluaran
                        </button>
                        
                        <button class="btn btn-action btn-action-settings" data-bs-toggle="modal" data-bs-target="#modalSettings">
                            <i class="fas fa-sliders-h"></i> Atur Kategori
                        </button>

                        <a href="/history" class="btn btn-action btn-action-history text-decoration-none">
                            <i class="fas fa-history text-primary"></i> Lihat Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row animate-enter" style="animation-delay: 0.2s;">
        <div class="col-md-6 mb-4">
             <div class="card border-0 h-100 shadow-sm" style="border-radius: 20px;">
                 <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                     <h6 class="fw-bold text-success mb-0"><i class="fas fa-arrow-down me-2"></i>Pemasukan Terakhir</h6>
                 </div>
                 <div class="card-body px-2">
                     <?php if(empty($recent_incomes)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada data.</div>
                     <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach($recent_incomes as $row): ?>
                            <div class="list-group-item border-0 d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="fw-bold text-dark mb-1"><?= $row['category_name'] ?></div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <i class="far fa-calendar me-1"></i> <?= date('d M Y', strtotime($row['transaction_date'])) ?>
                                    </div>
                                </div>
                                <span class="fw-bold text-success">+ <?= number_format($row['amount'], 0, ',', '.') ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                     <?php endif; ?>
                 </div>
             </div>
        </div>

        <div class="col-md-6 mb-4">
             <div class="card border-0 h-100 shadow-sm" style="border-radius: 20px;">
                 <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                     <h6 class="fw-bold text-danger mb-0"><i class="fas fa-arrow-up me-2"></i>Pengeluaran Terakhir</h6>
                 </div>
                 <div class="card-body px-2">
                     <?php if(empty($recent_expenses)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada data.</div>
                     <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach($recent_expenses as $row): ?>
                            <div class="list-group-item border-0 d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="fw-bold text-dark mb-1"><?= $row['category_name'] ?></div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <i class="far fa-calendar me-1"></i> <?= date('d M Y', strtotime($row['transaction_date'])) ?>
                                    </div>
                                </div>
                                <span class="fw-bold text-danger">- <?= number_format($row['amount'], 0, ',', '.') ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                     <?php endif; ?>
                 </div>
             </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalIncome" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold ms-2 mt-2 text-success"><i class="fas fa-plus-circle me-2"></i>Catat Pemasukan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formIncome">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Nominal (Rp)</label>
                        <input type="number" name="amount" class="form-control form-control-lg fw-bold text-success" placeholder="0" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Tanggal</label>
                            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih...</option>
                                <?php if(!empty($income_categories)): ?>
                                    <?php foreach($income_categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Gaji bulan ini"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill" style="background: var(--dash-primary); border:none;">SIMPAN DATA</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalExpense" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold ms-2 mt-2 text-danger"><i class="fas fa-minus-circle me-2"></i>Catat Pengeluaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formExpense">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Nominal (Rp)</label>
                        <input type="number" name="amount" class="form-control form-control-lg fw-bold text-danger" placeholder="0" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Tanggal</label>
                            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih...</option>
                                <?php if(!empty($expense_categories)): ?>
                                    <?php foreach($expense_categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Makan siang"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold rounded-pill" style="background: #d63031; border:none;">CATAT PENGELUARAN</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSettings" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold"><i class="fas fa-sliders-h me-2"></i>Atur Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <ul class="nav nav-tabs nav-justified" id="catTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-3" id="income-tab" data-bs-toggle="tab" data-bs-target="#income-cat-pane" type="button" role="tab">
                            <i class="fas fa-arrow-down me-2"></i>Pemasukan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-3" id="expense-tab" data-bs-toggle="tab" data-bs-target="#expense-cat-pane" type="button" role="tab">
                            <i class="fas fa-arrow-up me-2"></i>Pengeluaran
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-4" id="catTabsContent" style="max-height: 400px; overflow-y: auto;">
                    
                    <div class="tab-pane fade show active" id="income-cat-pane" role="tabpanel">
                        <div class="d-grid gap-2 mb-3">
                            <button onclick="addCategory('income')" class="btn btn-outline-success border-2 fw-bold border-dashed rounded-pill py-2">
                                <i class="fas fa-plus-circle me-1"></i> Tambah Kategori Pemasukan
                            </button>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php foreach($income_categories as $cat): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center bg-light mb-2 rounded border-0">
                                <span class="fw-bold text-dark"><?= $cat['name'] ?></span>
                                <div>
                                    <button onclick="editCategory(<?= $cat['id'] ?>, '<?= $cat['name'] ?>')" class="btn btn-sm btn-light text-primary rounded-circle"><i class="fas fa-pencil-alt"></i></button>
                                    <button onclick="deleteCategory(<?= $cat['id'] ?>)" class="btn btn-sm btn-light text-danger rounded-circle"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="expense-cat-pane" role="tabpanel">
                        <div class="d-grid gap-2 mb-3">
                            <button onclick="addCategory('expense')" class="btn btn-outline-danger border-2 fw-bold border-dashed rounded-pill py-2">
                                <i class="fas fa-plus-circle me-1"></i> Tambah Kategori Pengeluaran
                            </button>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php foreach($expense_categories as $cat): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center bg-light mb-2 rounded border-0">
                                <span class="fw-bold text-dark"><?= $cat['name'] ?></span>
                                <div>
                                    <button onclick="editCategory(<?= $cat['id'] ?>, '<?= $cat['name'] ?>')" class="btn btn-sm btn-light text-primary rounded-circle"><i class="fas fa-pencil-alt"></i></button>
                                    <button onclick="deleteCategory(<?= $cat['id'] ?>)" class="btn btn-sm btn-light text-danger rounded-circle"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // --- CONFIG CHART ---
    const totalMasuk = <?= $income ?>;
    const totalKeluar = <?= $expense ?>;
    const ctx = document.getElementById('myChart');
    let chartData = [totalMasuk, totalKeluar];
    let chartColors = ['#00b894', '#ff7675']; 
    if(totalMasuk == 0 && totalKeluar == 0) { chartData = [1]; chartColors = ['#e0e0e0']; }

    new Chart(ctx, {
        type: 'doughnut',
        data: { labels: ['Pemasukan', 'Pengeluaran'], datasets: [{ data: chartData, backgroundColor: chartColors, borderWidth: 0, hoverOffset: 15 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } } }
    });

    // --- LOGOUT CONFIRMATION ---
    function confirmLogout(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin mau logout?', text: "Kamu harus login lagi nanti.", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d63031', cancelButtonColor: '#b2bec3',
            confirmButtonText: 'Ya, Keluar'
        }).then((result) => { if (result.isConfirmed) window.location.href = "/logout"; });
    }

    // --- CRUD KATEGORI VIA SWEETALERT ---
    function addCategory(type) {
        Swal.fire({
            title: type == 'income' ? 'Tambah Pemasukan' : 'Tambah Pengeluaran',
            input: 'text', inputPlaceholder: 'Nama kategori baru...',
            showCancelButton: true, confirmButtonText: 'Simpan', confirmButtonColor: type == 'income' ? '#00b894' : '#d63031',
            showLoaderOnConfirm: true,
            preConfirm: (name) => {
                if(!name) Swal.showValidationMessage('Nama gak boleh kosong!');
                return $.ajax({ url: "<?= base_url('category/save') ?>", type: "POST", data: { name: name, type: type }, dataType: "JSON" });
            }
        }).then((result) => {
            if (result.isConfirmed && result.value.status == 'success') {
                Swal.fire({ icon: 'success', title: 'Berhasil', showConfirmButton: false, timer: 1000 }).then(() => location.reload());
            } else if (result.isConfirmed) {
                Swal.fire('Gagal', result.value.message, 'error');
            }
        });
    }

    function editCategory(id, currentName) {
        Swal.fire({
            title: 'Ubah Nama Kategori', input: 'text', inputValue: currentName,
            showCancelButton: true, confirmButtonText: 'Update',
            preConfirm: (name) => {
                return $.ajax({ url: "<?= base_url('category/update') ?>", type: "POST", data: { id: id, name: name }, dataType: "JSON" });
            }
        }).then((result) => {
            if (result.isConfirmed && result.value.status == 'success') {
                Swal.fire({ icon: 'success', title: 'Updated!', showConfirmButton: false, timer: 1000 }).then(() => location.reload());
            }
        });
    }

    function deleteCategory(id) {
        Swal.fire({
            title: 'Hapus kategori ini?', text: "Kategori yang dihapus hilang selamanya.", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d63031', confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('category/delete') ?>/" + id, type: "POST", dataType: "JSON",
                    success: function(res) {
                        if(res.status == 'success') location.reload();
                        else Swal.fire('Gagal', res.message, 'error');
                    }
                });
            }
        });
    }

    // --- AJAX TRANSAKSI ---
    $('#formIncome').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?= base_url('transaction/income') ?>", type: "POST", data: $(this).serialize(), dataType: "JSON",
            success: function(res) {
                if(res.status == 'success') Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, showConfirmButton: false, timer: 1500 }).then(() => { location.reload(); });
                else Swal.fire('Gagal', res.message, 'error');
            },
            error: function() { Swal.fire('Error', 'Gagal terhubung ke server', 'error'); }
        });
    });

    $('#formExpense').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?= base_url('transaction/expense') ?>", type: "POST", data: $(this).serialize(), dataType: "JSON",
            success: function(res) {
                if(res.status == 'success') Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, showConfirmButton: false, timer: 1500 }).then(() => { location.reload(); });
                else Swal.fire('Gagal', res.message, 'error');
            },
            error: function() { Swal.fire('Error', 'Gagal terhubung ke server', 'error'); }
        });
    });
</script>

</body>
</html>