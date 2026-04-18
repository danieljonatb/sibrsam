<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); 
include 'koneksi.php'; 
if(!isset($_SESSION['user'])) header("Location: login.php"); 

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM inventaris WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Perangkat | RSAM</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 40px; }
        .form-card { background: white; max-width: 600px; margin: 0 auto; padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: #475569; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box; }
        .btn-save { background: #004aad; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; width: 100%; font-weight: 600; }
    </style>
</head>
<body>

<div class="form-card">
    <h2 style="margin-top:0">Edit Data Inventaris</h2>
    <form action="proses.php?aksi=update" method="POST">
        <input type="hidden" name="id" value="<?= $d['id'] ?>">

        <div class="form-group">
            <label>Merk Hardware</label>
            <input type="text" name="merk" value="<?= $d['merk'] ?>" required>
        </div>

        <div class="form-group">
            <label>Tipe Spesifik (Model/Seri)</label>
            <input type="text" name="tipe_spesifik" value="<?= $d['tipe_spesifik'] ?>">
        </div>

        <div class="form-group">
            <label>Jenis Barang</label>
            <input type="text" name="jenis_barang" value="<?= $d['jenis_barang'] ?>" required>
        </div>

        <div class="form-group">
            <label>Lokasi (Gedung)</label>
            <input type="text" name="gedung" value="<?= $d['gedung'] ?>" required>
        </div>

        <div class="form-group">
            <label>Ruangan</label>
            <input type="text" name="ruangan" value="<?= $d['ruangan'] ?>" required>
        </div>

        <div class="form-group">
            <label>Tipe Stok</label>
            <select name="tipe_stok">
                <option value="BELANJA MODAL" <?= $d['tipe_stok'] == 'BELANJA MODAL' ? 'selected' : '' ?>>BELANJA MODAL</option>
                <option value="STOK RUTIN" <?= $d['tipe_stok'] == 'STOK RUTIN' ? 'selected' : '' ?>>STOK RUTIN</option>
            </select>
        </div>

        <div class="form-group">
            <label>Kondisi Saat Ini</label>
            <select name="kategori">
                <option value="Bagus" <?= $d['kategori'] == 'Bagus' ? 'selected' : '' ?>>Bagus</option>
                <option value="Rusak Ringan" <?= $d['kategori'] == 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                <option value="Rusak Berat" <?= $d['kategori'] == 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
            </select>
        </div>

        <button type="submit" class="btn-save">Simpan Perubahan & Catat Riwayat</button>
        <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#64748b; text-decoration:none; font-size:14px;">Batal</a>
    </form>
</div>

</body>
</html>