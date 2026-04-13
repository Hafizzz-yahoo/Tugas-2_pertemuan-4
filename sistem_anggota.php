<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
require_once 'functions_anggota.php';

// Data anggota
$anggota_list = [
    [
        "id"=>"AGT-001",
        "nama"=>"Budi Santoso",
        "email"=>"budi@email.com",
        "status"=>"Aktif",
        "tanggal_daftar"=>"2024-01-15",
        "total_pinjaman"=>5
    ],
    [
        "id"=>"AGT-002",
        "nama"=>"Siti Aminah",
        "email"=>"siti@email.com",
        "status"=>"Aktif",
        "tanggal_daftar"=>"2024-02-10",
        "total_pinjaman"=>8
    ],
    [
        "id"=>"AGT-003",
        "nama"=>"Andi Saputra",
        "email"=>"andi@email.com",
        "status"=>"Non-Aktif",
        "tanggal_daftar"=>"2024-03-05",
        "total_pinjaman"=>2
    ],
    [
        "id"=>"AGT-004",
        "nama"=>"Dewi Lestari",
        "email"=>"dewi@email.com",
        "status"=>"Aktif",
        "tanggal_daftar"=>"2024-01-25",
        "total_pinjaman"=>10
    ],
    [
        "id"=>"AGT-005",
        "nama"=>"Rizky Pratama",
        "email"=>"rizky@email.com",
        "status"=>"Non-Aktif",
        "tanggal_daftar"=>"2024-04-01",
        "total_pinjaman"=>3
    ]
];

// Search & sort
$keyword = $_GET['search'] ?? "";
$data_tampil = $anggota_list;

if ($keyword) {
    $data_tampil = search_nama($anggota_list, $keyword);
}

$data_tampil = sort_nama($data_tampil);

// Statistik
$total = hitung_total_anggota($anggota_list);
$aktif = hitung_anggota_aktif($anggota_list);
$rata = hitung_rata_rata_pinjaman($anggota_list);
$teraktif = cari_anggota_teraktif($anggota_list);

$nonaktif = $total - $aktif;
?>

<div class="container mt-5">
    <h2 class="mb-4">Sistem Anggota Perpustakaan</h2>

    <!-- Statistik -->
    <div class="row mb-4 text-center">
        <div class="col-md-3"><div class="card p-3 shadow">Total<br><b><?= $total ?></b></div></div>
        <div class="col-md-3"><div class="card p-3 shadow text-success">Aktif<br><b><?= $aktif ?></b></div></div>
        <div class="col-md-3"><div class="card p-3 shadow text-danger">Non-Aktif<br><b><?= $nonaktif ?></b></div></div>
        <div class="col-md-3"><div class="card p-3 shadow">Rata-rata<br><b><?= number_format($rata,1) ?></b></div></div>
    </div>

    <!-- Search -->
    <form class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="<?= $keyword ?>">
    </form>

    <!-- Tabel -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Daftar Anggota</div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th><th>Nama</th><th>Email</th><th>Status</th><th>Tanggal</th><th>Pinjaman</th>
                </tr>
                <?php foreach ($data_tampil as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= $a['nama'] ?></td>
                    <td><?= $a['email'] ?></td>
                    <td><span class="badge bg-<?= $a['status']=="Aktif"?"success":"secondary" ?>">
                        <?= $a['status'] ?></span></td>
                    <td><?= format_tanggal_indo($a['tanggal_daftar']) ?></td>
                    <td><?= $a['total_pinjaman'] ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <!-- Teraktif -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">Anggota Teraktif</div>
        <div class="card-body">
            <h5><?= $teraktif['nama'] ?></h5>
            <p>Total Pinjaman: <?= $teraktif['total_pinjaman'] ?></p>
        </div>
    </div>

    <!-- Aktif vs Nonaktif -->
    <div class="row">
        <div class="col-md-6">
            <h5>Anggota Aktif</h5>
            <ul class="list-group">
                <?php foreach (filter_by_status($anggota_list,"Aktif") as $a): ?>
                    <li class="list-group-item"><?= $a['nama'] ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="col-md-6">
            <h5>Anggota Non-Aktif</h5>
            <ul class="list-group">
                <?php foreach (filter_by_status($anggota_list,"Non-Aktif") as $a): ?>
                    <li class="list-group-item"><?= $a['nama'] ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

</div>

</body>
</html>