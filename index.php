<?php 
session_start(); 
include 'koneksi.php'; 
if(!isset($_SESSION['user'])) header("Location: login.php"); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventaris | RSAM</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #004aad; --sidebar-width: 280px; --sidebar-mini: 85px; --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; }
        .sidebar { width: var(--sidebar-width); height: 100vh; background: #ffffff; position: fixed; left: 0; top: 0; border-right: 1px solid #e2e8f0; transition: var(--transition); z-index: 1000; overflow-x: hidden; display: flex; flex-direction: column; }
        body.sidebar-toggled .sidebar { width: var(--sidebar-mini); }
        .brand { padding: 15px 20px; background: var(--primary); color: white; display: flex; align-items: center; gap: 12px; height: 70px; flex-shrink: 0; }
        .brand img { width: 35px; border-radius: 5px; }
        .brand-text { display: flex; flex-direction: column; transition: 0.3s; }
        body.sidebar-toggled .brand-text { opacity: 0; visibility: hidden; }
        .menu-scroll { flex: 1; overflow-y: auto; }
        .menu-label { padding: 20px 25px 10px; font-size: 11px; color: #94a3b8; font-weight: 700; text-transform: uppercase; }
        .sidebar a { display: flex; align-items: center; gap: 15px; color: #475569; padding: 12px 25px; text-decoration: none; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #f8fafc; color: var(--primary); }
        .sidebar a.active { border-left: 4px solid var(--primary); background: #eff6ff; font-weight: 600; }
        .main-content { flex: 1; margin-left: var(--sidebar-width); transition: var(--transition); }
        body.sidebar-toggled .main-content { margin-left: var(--sidebar-mini); }
        .top-bar { height: 70px; background: white; display: flex; align-items: center; justify-content: space-between; padding: 0 30px; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 99; }
        .hamburger-btn { cursor: pointer; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px; border: 1px solid #e2e8f0; }
        .content-body { padding: 30px; }
        .card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 15px 25px; text-align: left; font-size: 12px; color: #64748b; }
        td { padding: 15px 25px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .st-bagus { background: #dcfce7; color: #15803d; }
        .st-rusak { background: #fef9c3; color: #854d0e; }
        .st-berat { background: #fee2e2; color: #b91c1c; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <img src="rs.jpg">
            <div class="brand-text">
                <span style="font-weight: 800;">SIB - RSAM</span>
                <small style="font-size: 9px; opacity: 0.8;">Sistem Inventarisasi Barang Rumah Sakit Adam Malik</small>
            </div>
        </div>
        <div class="menu-scroll">
            <div class="menu-label">Menu Utama</div>
            <a href="index.php" class="active"><i class="fas fa-th-large"></i> <span>Inventaris Hardware</span></a>
            <a href="tambah.php"><i class="fas fa-plus-circle"></i> <span>Tambah Perangkat</span></a>
            <a href="laporan.php"><i class="fas fa-file-alt"></i> <span>Laporan Inventaris</span></a>
            <a href="log_aktivitas.php"><i class="fas fa-history"></i> <span>Riwayat Maintenance</span></a>
            <div class="menu-label">Master Data</div>
            <a href="data_ruangan.php"><i class="fas fa-map-marker-alt"></i> <span>Data Ruangan</span></a>
            <a href="data_admin.php"><i class="fas fa-users-cog"></i> <span>Kelola Admin</span></a>
            <div class="menu-label">Sistem</div>
            <a href="proses.php?aksi=logout" style="color: #e11d48;"><i class="fas fa-power-off"></i> <span>Keluar</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div class="hamburger-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></div>
                <h2 style="margin: 0; font-size: 20px;">Data Inventaris</h2>
            </div>
            <div>TS : <b><?= $_SESSION['user'] ?></b></div>
        </div>

        <div class="content-body">
            <div class="card">
                <table id="myTable">
                    <thead>
                        <tr>
                            <th>Hardware</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Admin Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $data = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY waktu_input DESC");
                        while($d = mysqli_fetch_array($data)){
                            $st = ($d['kategori'] == 'Bagus') ? 'st-bagus' : (($d['kategori'] == 'Rusak Ringan') ? 'st-rusak' : 'st-berat');
                        ?>
                        <tr>
                            <td><b><?= $d['merk'] ?></b><br><small><?= $d['tipe_spesifik'] ?></small></td>
                            <td><?= $d['jenis_barang'] ?></td>
                            <td><?= $d['gedung'] ?><br><small><?= $d['ruangan'] ?></small></td>
                            <td><span class="badge <?= $st ?>"><?= $d['kategori'] ?></span></td>
                            <td><?= $d['admin_input'] ?></td>
                            <td>
                                <a href="edit.php?id=<?= $d['id'] ?>" style="color: #f59e0b; margin-right: 15px;"><i class="fas fa-edit"></i></a>
                                <a href="#" onclick="konfirmasiHapus(event, <?= $d['id'] ?>)" style="color: #e11d48;"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function toggleSidebar() { document.body.classList.toggle('sidebar-toggled'); }
    function konfirmasiHapus(e, id) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { window.location.href = "proses.php?aksi=hapus&id=" + id; }
        });
    }
    </script>
</body>
</html>