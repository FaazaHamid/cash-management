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
                    <span class="nav-profile-role">Member</span>
                </div>
            </a>
        </li>

        <li class="nav-item">
          <a class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold" href="/dashboard" title="Kembali ke Dashboard">
             <i class="fas fa-arrow-left me-1"></i> Dashboard
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container page-header">
    <div class="row align-items-end">
        <div class="col-md-8">
            <h2 class="page-title">Riwayat Transaksi</h2>
            <p class="page-subtitle mb-0">Daftar lengkap semua pemasukan dan pengeluaranmu.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <button class="btn btn-filter shadow-sm" data-bs-toggle="modal" data-bs-target="#modalFilter">
                <i class="fas fa-calendar-alt me-2"></i> 
                <?php if(!empty($start_date)): ?>
                    <span class="text-primary"><?= date('d M', strtotime($start_date)) ?> - <?= date('d M', strtotime($end_date)) ?></span>
                <?php else: ?>
                    Filter Tanggal
                <?php endif; ?>
            </button>
            
            <?php if(!empty($start_date)): ?>
                <a href="/history" class="btn btn-sm btn-light text-danger ms-2 rounded-circle shadow-sm" title="Hapus Filter">
                    <i class="fas fa-times"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="history-card">
        <div class="table-responsive">
            <table class="table table-history">
                <thead>
                    <tr>
                        <th width="20%">Tanggal</th>
                        <th width="30%">Keterangan</th>
                        <th width="20%">Kategori</th>
                        <th width="20%" class="text-end">Nominal</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($transactions)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="opacity-50 mb-3"><i class="fas fa-folder-open fa-3x"></i></div>
                                <h6 class="text-muted">
                                    <?php if(!empty($start_date)): ?>
                                        Tidak ada transaksi di tanggal ini.
                                    <?php else: ?>
                                        Belum ada data transaksi.
                                    <?php endif; ?>
                                </h6>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($transactions as $row): ?>
                        <tr>
                            <td>
                                <div class="date-day"><?= date('d M Y', strtotime($row['transaction_date'])) ?></div>
                                <div class="date-full"><?= date('l', strtotime($row['transaction_date'])) ?></div>
                            </td>
                            
                            <td>
                                <div class="fw-bold text-dark"><?= $row['description'] ? $row['description'] : '-' ?></div>
                            </td>

                            <td>
                                <span class="cat-badge <?= ($row['type']=='income') ? 'cat-income' : 'cat-expense' ?>">
                                    <?= $row['category_name'] ?>
                                </span>
                            </td>

                            <td class="text-end">
                                <div class="amount-text <?= ($row['type']=='income') ? 'text-plus' : 'text-min' ?>">
                                    <?= ($row['type']=='income') ? '+ ' : '- ' ?> 
                                    Rp <?= number_format($row['amount'], 0, ',', '.') ?>
                                </div>
                            </td>

                            <td class="text-center">
                                <button onclick="editData('<?= $row['type'] ?>', <?= $row['id'] ?>)" class="btn-circle btn-edit" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button onclick="hapusData('<?= $row['type'] ?>', <?= $row['id'] ?>)" class="btn-circle btn-delete" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilter" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm"> 
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Pilih Periode</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="GET">
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>" required>
                    </div>
                    <button type="submit" class="btn w-100 py-2 fw-bold rounded-pill text-white shadow-sm" style="background: var(--dash-primary); border:none;">
                        TERAPKAN FILTER
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Edit Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formUpdate">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="edit_id" id="edit_id">
                    <input type="hidden" name="edit_type" id="edit_type">

                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Nominal (Rp)</label>
                        <input type="number" name="amount" id="edit_amount" class="form-control form-control-lg fw-bold" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Tanggal</label>
                            <input type="date" name="date" id="edit_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Kategori</label>
                            <select name="category_id" id="cat_income" class="form-select d-none" disabled>
                                <?php foreach($income_categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select name="category_id" id="cat_expense" class="form-select d-none" disabled>
                                <?php foreach($expense_categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small text-muted">Keterangan</label>
                        <textarea name="description" id="edit_desc" class="form-control" rows="2"></textarea>
                    </div>

                    <button type="submit" class="btn w-100 py-3 fw-bold rounded-pill text-white shadow-sm" style="background: var(--dash-primary); border:none;">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function editData(type, id) {
        $.ajax({
            url: "<?= base_url('transaction/get') ?>/" + type + "/" + id,
            type: "GET", dataType: "JSON",
            success: function(res) {
                if (res.status == 'success') {
                    $('#edit_id').val(res.data.id);
                    $('#edit_type').val(type);
                    $('#edit_amount').val(res.data.amount);
                    $('#edit_date').val(res.data.transaction_date);
                    $('#edit_desc').val(res.data.description);
                    if (type == 'income') {
                        $('#cat_income').removeClass('d-none').prop('disabled', false).val(res.data.category_id);
                        $('#cat_expense').addClass('d-none').prop('disabled', true);
                    } else {
                        $('#cat_expense').removeClass('d-none').prop('disabled', false).val(res.data.category_id);
                        $('#cat_income').addClass('d-none').prop('disabled', true);
                    }
                    $('#modalEdit').modal('show');
                }
            }
        });
    }

    $('#formUpdate').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?= base_url('transaction/update') ?>",
            type: "POST", data: $(this).serialize(), dataType: "JSON",
            success: function(res) {
                if(res.status == 'success') {
                    $('#modalEdit').modal('hide');
                    Swal.fire({icon: 'success', title: 'Tersimpan!', showConfirmButton: false, timer: 1000}).then(() => { location.reload(); });
                }
            }
        });
    });

    function hapusData(type, id) {
        Swal.fire({
            title: 'Hapus data?', text: "Saldo akan berubah.", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#ff7675', cancelButtonColor: '#b2bec3',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('transaction/delete') ?>/" + type + "/" + id,
                    type: "POST", dataType: "JSON",
                    success: function(res) {
                        if(res.status == 'success') location.reload();
                    }
                });
            }
        })
    }
</script>

</body>
</html>