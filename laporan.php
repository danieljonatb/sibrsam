<?php 
session_start(); 
include 'koneksi.php'; 
if(!isset($_SESSION['user'])) header("Location: login.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Inventaris | RSAM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f1f5f9; padding: 40px; }
        .container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn-print { background: #004aad; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 12px; text-align: left; }
        .btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.2s;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    margin-bottom: 20px;
}

.btn-back:hover {
    background: #f1f5f9;
    color: #004aad;
    border-color: #004aad;
    transform: translateX(-3px);
}
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-file-alt"></i> Laporan Inventaris Hardware</h2>
        
        
        
        <form method="GET" style="margin-bottom: 20px;">
            <select name="filter_kondisi" style="padding: 10px;">
                <option value="">-- Semua Kondisi --</option>
                <option value="Bagus">Bagus</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
            </select>
            <button type="submit" style="padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 5px;">Filter</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Merk/Tipe</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $kondisi = isset($_GET['filter_kondisi']) ? $_GET['filter_kondisi'] : '';
                $sql = "SELECT * FROM inventaris";
                if($kondisi != '') {
                    $sql .= " WHERE kategori='$kondisi'";
                }
                $res = mysqli_query($conn, $sql);
                while($d = mysqli_fetch_array($res)){
                ?>
                <tr>
                    <td><?= $d['merk'] ?> - <?= $d['tipe_spesifik'] ?></td>
                    <td><?= $d['gedung'] ?> (<?= $d['ruangan'] ?>)</td>
                    <td><?= $d['kategori'] ?></td>
                    <td><?= $d['admin_input'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    
 <a href="index.php" class="btn-back">
    <i class="fas fa-arrow-left"></i> 
    Kembali ke Dashboard
</a>
   
</body>
</html>