<?php 
session_start(); 
include 'koneksi.php'; 
if(!isset($_SESSION['user'])) header("Location: login.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Maintenance | RSAM</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Mengambil core style dari index.php agar seragam */
        :root { --primary: #004aad; --sidebar-width: 280px; --transition: all 0.3s ease; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; }
        
        .sidebar { width: var(--sidebar-width); height: 100vh; background: #fff; position: fixed; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; }
        .brand { padding: 20px; background: var(--primary); color: #fff; display: flex; align-items: center; gap: 15px; height: 70px; box-sizing: border-box; }
        .sidebar a { display: flex; align-items: center; gap: 15px; color: #475569; padding: 12px 25px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #eff6ff; color: var(--primary); border-left: 4px solid var(--primary); font-weight: 600; }
        
        .main-content { flex: 1; margin-left: var(--sidebar-width); min-width: 0; }
        .top-bar { height: 70px; background: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 30px; border-bottom: 1px solid #e2e8f0; }
        
        .content-body { padding: 30px; }
        .card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 15px 20px; text-align: left; font-size: 12px; color: #64748b; text-transform: uppercase; }
        td { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        
        .badge { padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .bg-old { background: #f1f5f9; color: #64748b; }
        .bg-new { background: #dcfce7; color: #15803d; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"><img src="rs.jpg" width="30"> <span>SIB - RSAM</span></div>
        <div style="padding: 10px 25px; font-size: 11px; color: #94a3b8; font-weight: 700;">MENU</div>
        <a href="index.php"><i class="fas fa-th-large"></i> <span>Inventaris</span></a>
        <a href="log_aktivitas.php" class="active"><i class="fas fa-history"></i> <span>Riwayat</span></a>
        <a href="proses.php?aksi=logout" style="margin-top: auto; color: #e11d48;"><i class="fas fa-power-off"></i> <span>Keluar</span></a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h2 style="margin: 0; font-size: 20px;">Riwayat Maintenance</h2>
            <div style="font-size: 14px;">User: <b><?= $_SESSION['user'] ?></b></div>
        </div>

        <div class="content-body">
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Perangkat</th>
                            <th>Kondisi Lama</th>
                            <th>Kondisi Baru</th>
                            <th>Keterangan</th>
                            <th>Teknisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // JOIN untuk mengambil Nama Barang dari tabel inventaris
                        $query = "SELECT log_maintenance.*, inventaris.merk 
                                  FROM log_maintenance 
                                  LEFT JOIN inventaris ON log_maintenance.id_inventaris = inventaris.id 
                                  ORDER BY tanggal_log DESC";
                        $result = mysqli_query($conn, $query);
                        while($l = mysqli_fetch_array($result)) {
                        ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($l['tanggal_log'])) ?></td>
                            <td><b><?= $l['merk'] ?? '<span style="color:red">Terhapus</span>' ?></b></td>
                            <td><span class="badge bg-old"><?= $l['kondisi_sebelum'] ?></span></td>
                            <td><span class="badge bg-new"><?= $l['kondisi_sesudah'] ?></span></td>
                            <td><small><?= $l['keterangan'] ?></small></td>
                            <td><i class="fas fa-user-check"></i> <?= $l['admin_eksekusi'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>