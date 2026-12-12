<?php

$judul = 'Tambah Jadwal Dokter';
$zona = 'user';
$judul = 'Data Jadwal Dokter';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$jadwal = $jadwal ?? [];
$statistik = $statistik ?? [];
$totalJadwal = (int) ($statistik['total_jadwal'] ?? count($jadwal));
$totalDokter = (int) ($statistik['total_dokter'] ?? 0);
$totalHari = (int) ($statistik['total_hari'] ?? 0);
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.stat-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);height:100%}
.stat-card .card-body{padding:20px;display:flex;align-items:center;gap:15px}
.stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:21px;flex-shrink:0}
.stat-label{color:#888;font-size:12px;margin-bottom:4px}
.stat-value{color:#333;font-size:23px;font-weight:700;margin-bottom:0}
.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);margin-top:22px;max-width:100%}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
.data-card .card-header h6{font-weight:700;margin:0;color:#333}
.data-card .card-body{padding:20px;min-width:0}
.search-box{max-width:280px;width:100%}
.search-box .form-control{font-size:12px}
.table-jadwal{font-size:12px;vertical-align:middle;margin-bottom:0}
.table-jadwal thead th{background:#f8f9fa;color:#666;font-weight:600;border-bottom:1px solid #eee;padding:13px 12px;white-space:nowrap}
.table-jadwal tbody td{padding:12px;color:#555}
.dokter-info{display:flex;align-items:center;gap:10px;min-width:180px}
.dokter-initial{width:38px;height:38px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:#e8f0fe;color:#0d6efd;font-weight:700;font-size:15px}
.dokter-name{font-weight:600;color:#333;margin-bottom:3px}
.dokter-id{font-size:10px;color:#999}
.hari-badge{display:inline-block;padding:5px 10px;border-radius:6px;background:#e8f0fe;color:#0d6efd;font-weight:600;font-size:11px}
.jam-praktik{font-weight:600;color:#444;white-space:nowrap}
.btn-action{width:29px;height:29px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;font-size:12px;padding:0}
.empty-data{text-align:center;padding:35px 15px!important;color:#999!important}
.empty-data i{display:block;font-size:35px;margin-bottom:8px}
@media (max-width:768px){.dashboard-content{padding:15px}.data-card .card-body{padding:12px}.page-heading{align-items:flex-start}.search-box{max-width:100%}}
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show small">
                    <?= htmlspecialchars($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <!-- =====================================
                 HEADING HALAMAN
            ====================================== -->
            <div class="page-heading">
                <div>
                    <h4>
                        <i class="bi bi-calendar-week text-primary me-2"></i>
                        Data Jadwal Dokter
                    </h4>
                    <p>Kelola jadwal praktik dokter KlinikAhmadi.</p>
                </div>
                <a
                    href="index.php?module=jadwaldokter&action=create"
                    class="btn btn-primary btn-sm"
                >
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Jadwal
                </a>
            </div>
            <!-- =====================================
                 STATISTIK JADWAL DOKTER
            ====================================== -->
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-calendar-week"></i>
                            </div>
                            <div>
                                <p class="stat-label">Total Jadwal</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalJadwal) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-success-subtle text-success">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div>
                                <p class="stat-label">Dokter dengan Jadwal</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalDokter) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-warning-subtle text-warning">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div>
                                <p class="stat-label">Hari Praktik</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalHari) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 TABEL DATA JADWAL DOKTER
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-table text-primary me-2"></i>
                        Daftar Jadwal Dokter
                    </h6>
                    <div class="search-box">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input
                                type="text"
                                id="searchJadwal"
                                class="form-control"
                                placeholder="Cari dokter, spesialis, hari..."
                            >
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table
                            class="table table-hover table-jadwal"
                            id="tableJadwal"
                        >
                            <thead>
                                <tr>
                                    <th width="50">No.</th>
                                    <th>Dokter</th>
                                    <th>Spesialis</th>
                                    <th>Hari Praktik</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th width="135" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jadwal)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($jadwal as $row): ?>
                                        <?php
                                        if (is_object($row)) {
                                            $row = (array) $row;
                                        }
                                        $id = (int) ($row['idjadwal'] ?? 0);
                                        $idDokter = (int) ($row['iddokter'] ?? 0);
                                        $nama = $row['namadokter'] ?? '-';
                                        $spesialis = $row['spesialis'] ?? '-';
                                        $hari = $row['haripraktik'] ?? '-';
                                        $jamMulai = $row['jam_mulai'] ?? '-';
                                        $jamSelesai = $row['jam_selesai'] ?? '-';
                                        $inisial = function_exists('mb_substr')
                                            ? mb_strtoupper(mb_substr($nama, 0, 1))
                                            : strtoupper(substr($nama, 0, 1));
                                        $jamMulai = $jamMulai !== '-'
                                            ? substr($jamMulai, 0, 5)
                                            : '-';
                                        $jamSelesai = $jamSelesai !== '-'
                                            ? substr($jamSelesai, 0, 5)
                                            : '-';
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <div class="dokter-info">
                                                    <div class="dokter-initial">
                                                        <?= htmlspecialchars($inisial) ?>
                                                    </div>
                                                    <div>
                                                        <div class="dokter-name">
                                                            <?= htmlspecialchars($nama) ?>
                                                        </div>
                                                        <div class="dokter-id">
                                                            ID Dokter: #<?= $idDokter ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?= !empty($spesialis) && $spesialis !== '-'
                                                    ? htmlspecialchars($spesialis)
                                                    : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td>
                                                <span class="hari-badge">
                                                    <?= htmlspecialchars($hari) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="jam-praktik">
                                                    <i class="bi bi-clock text-success me-1"></i>
                                                    <?= htmlspecialchars($jamMulai) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="jam-praktik">
                                                    <i class="bi bi-clock text-danger me-1"></i>
                                                    <?= htmlspecialchars($jamSelesai) ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <!-- Detail -->
                                                    <a
                                                        href="index.php?module=jadwaldokter&action=show&id=<?= $id ?>"
                                                        class="btn btn-outline-info btn-action"
                                                        title="Detail Jadwal"
                                                    >
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <!-- Edit -->
                                                    <a
                                                        href="index.php?module=jadwaldokter&action=edit&id=<?= $id ?>"
                                                        class="btn btn-outline-primary btn-action"
                                                        title="Edit Jadwal"
                                                    >
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <!-- Hapus -->
                                                    <form
                                                        action="index.php?module=jadwaldokter&action=delete"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal dokter ini?')"
                                                    >
                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= htmlspecialchars(csrfToken()) ?>"
                                                        >
                                                        <input
                                                            type="hidden"
                                                            name="idjadwal"
                                                            value="<?= $id ?>"
                                                        >
                                                        <button
                                                            type="submit"
                                                            class="btn btn-outline-danger btn-action"
                                                            title="Hapus Jadwal"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="empty-data">
                                            <i class="bi bi-calendar-x"></i>
                                            Belum ada data jadwal dokter.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div
                            id="hasilPencarianKosong"
                            class="text-center text-muted small py-4 d-none"
                        >
                            <i class="bi bi-search fs-4 d-block mb-2"></i>
                            Data jadwal dokter yang dicari tidak ditemukan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // =========================================
    // PENCARIAN DATA JADWAL DOKTER
    // =========================================
    const inputCari = document.getElementById('searchJadwal');
    const tabel = document.getElementById('tableJadwal');
    const baris = tabel.querySelectorAll('tbody tr');
    const hasilKosong = document.getElementById('hasilPencarianKosong');
    inputCari.addEventListener('input', function () {
        const kataKunci = this.value.toLowerCase().trim();
        let jumlahTampil = 0;
        baris.forEach(function (row) {
            const teks = row.innerText.toLowerCase();
            // Baris pesan data kosong tidak dihitung sebagai hasil.
            if (row.querySelector('.empty-data')) {
                return;
            }
            if (teks.includes(kataKunci)) {
                row.style.display = '';
                jumlahTampil++;
            } else {
                row.style.display = 'none';
            }
        });
        hasilKosong.classList.toggle(
            'd-none',
            jumlahTampil > 0 || baris.length === 0
        );
    });
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>

require_once __DIR__ . '/../component/header.php';

$flash = getFlash();

$dokter = $dokter ?? [];

$daftarDokter = [];

foreach ($dokter as $item) {
    $daftarDokter[] = is_object($item) ? (array) $item : $item;
}

$daftarHari = $hari ?? [
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu'
];

?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh;width:100%}
.dashboard-main{flex:1;min-width:0;display:flex;flex-direction:column}
.dashboard-content{flex:1;min-width:0;padding:25px;width:100%}
.page-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);max-width:100%;margin-bottom:22px}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px}
.data-card .card-header h6{font-weight:700;margin:0;color:#333}
.data-card .card-body{padding:22px;min-width:0}
.data-card .card-footer{background:white;border-top:1px solid #eee;padding:15px 20px}
.form-label{color:#444}
.form-select,.form-control{font-size:13px}
.form-text{font-size:11px;color:#999}
.table-jadwal{font-size:12px;vertical-align:middle;margin-bottom:0;min-width:650px}
.table-jadwal thead th{background:#f8f9fa;color:#666;font-weight:600;border-bottom:1px solid #eee;padding:13px 12px;white-space:nowrap}
.table-jadwal tbody td{padding:10px}
.table-jadwal .form-control,.table-jadwal .form-select{min-width:100px;font-size:12px}
.nomorJadwal{font-weight:600;color:#555}
.btn-hapus-jadwal{width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;padding:0;border-radius:6px}
.jadwal-summary{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-top:15px}
.jadwal-summary small{color:#888;font-size:11px}
.data-card .alert{font-size:12px;border-radius:8px}
@media (max-width:768px){.dashboard-layout,.dashboard-main{width:100%}.dashboard-content{padding:15px}.data-card .card-body{padding:15px}.page-heading{align-items:flex-start}.data-card .card-header{padding:15px}.data-card .card-footer{padding:12px}}
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show small">
                    <i class="bi bi-info-circle me-1"></i>
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <!-- =====================================
                 HEADING HALAMAN
            ====================================== -->
            <div class="page-heading">
                <div>
                    <h4>
                        <i class="bi bi-calendar-plus text-primary me-2"></i>
                        Tambah Jadwal Dokter
                    </h4>
                    <p>Tambahkan satu atau beberapa jadwal praktik dokter KlinikAhmadi.</p>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item">
                            <a href="index.php?module=dashboard&action=index">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="index.php?module=jadwaldokter&action=index">Jadwal Dokter</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah Jadwal</li>
                    </ol>
                </nav>
            </div>
            <!-- =====================================
                 FORM TAMBAH JADWAL
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-calendar-week text-primary me-2"></i>
                        Form Tambah Jadwal Praktik
                    </h6>
                </div>
                <form action="index.php?module=jadwaldokter&action=store" method="POST" id="formJadwal">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="card-body">
                        <div class="alert alert-info d-flex align-items-start">
                            <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                            <div>
                                Silakan pilih dokter dan tambahkan satu atau beberapa jadwal praktik. Semua jadwal akan otomatis terhubung dengan dokter yang dipilih.
                            </div>
                        </div>
                        <!-- Pilih Dokter -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label for="iddokter" class="form-label fw-semibold">
                                    <i class="bi bi-person-badge text-success me-1"></i>
                                    Nama Dokter <span class="text-danger">*</span>
                                </label>
                                <select name="iddokter" id="iddokter" class="form-select" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    <?php foreach ($daftarDokter as $item): ?>
                                        <?php
                                        $id = (int) ($item['iddokter'] ?? 0);
                                        $nama = $item['namadokter'] ?? '-';
                                        $spesialis = $item['spesialis'] ?? '-';
                                        ?>
                                        <?php if ($id > 0): ?>
                                            <option value="<?= $id ?>">
                                                <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>
                                                <?php if ($spesialis !== '-'): ?>
- <?= htmlspecialchars($spesialis, ENT_QUOTES, 'UTF-8') ?>
                                                <?php endif; ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Pilih dokter yang akan memiliki jadwal praktik.</div>
                            </div>
                        </div>
                        <hr>
                        <!-- Daftar Jadwal -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    <i class="bi bi-list-ul text-success me-1"></i>
                                    Daftar Jadwal Praktik
                                </h6>
                                <small class="text-muted">Masukkan hari dan jam praktik dokter.</small>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm mt-2 mt-md-0" id="tambahJadwal">
                                <i class="bi bi-plus-circle me-1"></i>
                                Tambah Jadwal
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-jadwal">
                                <thead>
                                    <tr>
                                        <th width="7%" class="text-center">No.</th>
                                        <th width="30%">Hari Praktik</th>
                                        <th width="23%">Jam Mulai</th>
                                        <th width="23%">Jam Selesai</th>
                                        <th width="17%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="daftarJadwal"></tbody>
                            </table>
                        </div>
                        <!-- Total Jadwal -->
                        <div class="jadwal-summary">
                            <small>
                                <i class="bi bi-info-circle me-1"></i>
                                Setiap jadwal wajib memiliki hari, jam mulai, dan jam selesai.
                            </small>
                            <div>
                                <strong class="small">Total Jadwal:</strong>
                                <span id="totalJadwal" class="badge bg-success">0</span>
                            </div>
                        </div>
                        <!-- Perhatian -->
                        <div class="alert alert-warning mt-4 mb-0">
                            <h6 class="fw-bold">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Perhatian!
                            </h6>
                            <ul class="mb-0 ps-3">
                                <li>Jam selesai harus lebih besar daripada jam mulai.</li>
                                <li>Pastikan jadwal tidak bertabrakan dengan jadwal praktik lainnya.</li>
                                <li>Semua jadwal akan disimpan sekaligus.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="index.php?module=jadwaldokter&action=index" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-success btn-sm" id="simpanJadwal">
                            <i class="bi bi-save me-1"></i>
                            Simpan Semua Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const daftarJadwal = document.getElementById('daftarJadwal');
    const tombolTambah = document.getElementById('tambahJadwal');
    const totalJadwal = document.getElementById('totalJadwal');
    const formJadwal = document.getElementById('formJadwal');
    const daftarHari = <?= json_encode(
        array_values($daftarHari),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    function hitungJadwal() {
        const baris = daftarJadwal.querySelectorAll('tr');
        totalJadwal.textContent = baris.length;
        baris.forEach(function (item, index) {
            item.querySelector('.nomorJadwal').textContent = index + 1;
        });
    }

    function buatJadwal() {
        const baris = document.createElement('tr');

        const kolomNomor = document.createElement('td');
        kolomNomor.className = 'text-center nomorJadwal align-middle';

        const kolomHari = document.createElement('td');
        const selectHari = document.createElement('select');
        selectHari.name = 'haripraktik[]';
        selectHari.className = 'form-select form-select-sm';
        selectHari.required = true;

        const pilihanAwal = document.createElement('option');
        pilihanAwal.value = '';
        pilihanAwal.textContent = '-- Pilih Hari --';
        selectHari.appendChild(pilihanAwal);

        daftarHari.forEach(function (hari) {
            const option = document.createElement('option');
            option.value = hari;
            option.textContent = hari;
            selectHari.appendChild(option);
        });
        kolomHari.appendChild(selectHari);

        const kolomMulai = document.createElement('td');
        const inputMulai = document.createElement('input');
        inputMulai.type = 'time';
        inputMulai.name = 'jam_mulai[]';
        inputMulai.className = 'form-control form-control-sm';
        inputMulai.required = true;
        kolomMulai.appendChild(inputMulai);

        const kolomSelesai = document.createElement('td');
        const inputSelesai = document.createElement('input');
        inputSelesai.type = 'time';
        inputSelesai.name = 'jam_selesai[]';
        inputSelesai.className = 'form-control form-control-sm';
        inputSelesai.required = true;
        kolomSelesai.appendChild(inputSelesai);

        const kolomAksi = document.createElement('td');
        kolomAksi.className = 'text-center align-middle';
        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.className = 'btn btn-outline-danger btn-sm btn-hapus-jadwal hapusJadwal';
        tombolHapus.title = 'Hapus Jadwal';
        tombolHapus.innerHTML = '<i class="bi bi-trash"></i>';
        kolomAksi.appendChild(tombolHapus);

        baris.appendChild(kolomNomor);
        baris.appendChild(kolomHari);
        baris.appendChild(kolomMulai);
        baris.appendChild(kolomSelesai);
        baris.appendChild(kolomAksi);
        daftarJadwal.appendChild(baris);
        hitungJadwal();
    }

    tombolTambah.addEventListener('click', function () {
        buatJadwal();
    });

    daftarJadwal.addEventListener('click', function (event) {
        const tombol = event.target.closest('.hapusJadwal');
        if (!tombol) {
            return;
        }
        const jumlahBaris = daftarJadwal.querySelectorAll('tr').length;
        if (jumlahBaris <= 1) {
            alert('Minimal harus ada satu jadwal praktik.');
            return;
        }
        tombol.closest('tr').remove();
        hitungJadwal();
    });

    formJadwal.addEventListener('submit', function (event) {
        const iddokter = document.getElementById('iddokter').value;
        const baris = daftarJadwal.querySelectorAll('tr');

        if (!iddokter) {
            event.preventDefault();
            alert('Silakan pilih dokter terlebih dahulu.');
            document.getElementById('iddokter').focus();
            return;
        }

        if (baris.length < 1) {
            event.preventDefault();
            alert('Minimal harus ada satu jadwal praktik.');
            return;
        }

        for (let i = 0; i < baris.length; i++) {
            const mulai = baris[i].querySelector('[name="jam_mulai[]"]').value;
            const selesai = baris[i].querySelector('[name="jam_selesai[]"]').value;

            if (mulai && selesai && selesai <= mulai) {
                event.preventDefault();
                alert(
                    'Jadwal nomor ' + (i + 1) +
                    ': Jam selesai harus lebih besar daripada jam mulai.'
                );
                baris[i].querySelector('[name="jam_selesai[]"]').focus();
                return;
            }
        }
    });

    buatJadwal();
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
