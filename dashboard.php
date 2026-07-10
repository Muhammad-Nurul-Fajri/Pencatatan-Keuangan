<?php
include 'koneksi.php';

// Simpan data
if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama_transaksi']);
    $jenis = trim($_POST['jenis']);
    $nominal = intval($_POST['nominal']);
    $tanggal = $_POST['tanggal'];

    if ($nama == "" || $jenis == "" || $tanggal == "" || $nominal <= 0) {
        echo "<script>alert('Semua field wajib diisi dan nominal harus lebih dari 0!');</script>";
    } else {

        $cek = mysqli_query($conn, "SELECT * FROM mini_cashflow WHERE nama_transaksi='$nama'");

        if (mysqli_num_rows($cek) > 0) {

            echo "<script>alert('Nama transaksi sudah digunakan!');</script>";
        } else {

            mysqli_query($conn, "INSERT INTO mini_cashflow
            (nama_transaksi,jenis,nominal,tanggal)
            VALUES
            ('$nama','$jenis','$nominal','$tanggal')");

            echo "<script>
            alert('Data berhasil disimpan');
            window.location='dashboard.php';
            </script>";
        }
    }
}
// Simpan Data end

// Hapus data

if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    mysqli_query($conn, "DELETE FROM mini_cashflow WHERE id='$id'");

    echo "<script>
    alert('Data berhasil dihapus');
    window.location='dashboard.php';
    </script>";
}
// Hapus data end

//Dashboard

$totalMasuk = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT SUM(nominal) as total
FROM mini_cashflow
WHERE jenis='Masuk'
"));

$totalKeluar = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT SUM(nominal) as total
FROM mini_cashflow
WHERE jenis='Keluar'
"));

$masuk = $totalMasuk['total'] ?? 0;
$keluar = $totalKeluar['total'] ?? 0;
$saldo = $masuk - $keluar;
// Dashboard end

/* Filter*/

$where = "";

if (isset($_GET['filter'])) {

    $bulan = $_GET['bulan'];
    $tahun = $_GET['tahun'];

    if ($bulan != "" && $tahun != "") {

        $where = "WHERE MONTH(tanggal)='$bulan'
        AND YEAR(tanggal)='$tahun'";
    }
}
$query = mysqli_query($conn, "
SELECT *
FROM mini_cashflow
$where
ORDER BY tanggal DESC,id DESC
");

// filter end
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mini Cashflow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2 class="text-center mb-4">
            Mini Cashflow
        </h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card text-bg-success">
                    <div class="card-body">
                        <h5>Total Masuk</h5>
                        <h3>
                            Rp <?= number_format($masuk, 0, ',', '.') ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-danger">
                    <div class="card-body">
                        <h5>Total Keluar</h5>
                        <h3>
                            Rp <?= number_format($keluar, 0, ',', '.') ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-primary">
                    <div class="card-body">
                        <h5>Saldo</h5>
                        <h3>
                            Rp <?= number_format($saldo, 0, ',', '.') ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="card">
            <div class="card-header">
                Tambah Transaksi
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Transaksi</label>
                        <input
                            type="text"
                            name="nama_transaksi"
                            class="form-control"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Jenis</label>
                        <select
                            name="jenis"
                            class="form-control"
                            required>
                            <option value="">--Pilih--</option>
                            <option value="Masuk">Masuk</option>
                            <option value="Keluar">Keluar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Nominal</label>
                        <input
                            type="number"
                            name="nominal"
                            class="form-control"
                            min="1"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            required>
                    </div>
                    <button
                        class="btn btn-success"
                        name="simpan">
                        Simpan
                    </button>
                </form>
            </div>
        </div>
        <hr>
        <div class="card">
            <div class="card-header">
                Filter Data
            </div>
            <div class="card-body">
                <form method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <select
                                name="bulan"
                                class="form-control">
                                <option value="">Semua Bulan</option>
                                <?php
                                for ($i = 1; $i <= 12; $i++) {
                                    $namaBulan = date("F", mktime(0, 0, 0, $i, 1));
                                    echo "<option value='$i'>$namaBulan</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input
                                type="number"
                                name="tahun"
                                class="form-control"
                                placeholder="Tahun">
                        </div>
                        <div class="col-md-4">
                            <button
                                class="btn btn-primary"
                                name="filter">
                                Filter
                            </button>
                            <a href="dashboard.php"
                                class="btn btn-secondary">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <hr>
        <div class="card">
            <div class="card-header">
                Riwayat Transaksi
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($d = mysqli_fetch_array($query)) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $d['nama_transaksi'] ?></td>
                                <td><?= $d['jenis'] ?></td>
                                <td>
                                    Rp <?= number_format($d['nominal'], 0, ',', '.') ?>
                                </td>
                                <td><?= $d['tanggal'] ?></td>
                                <td>
                                    <a
                                        href="?hapus=<?= $d['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>