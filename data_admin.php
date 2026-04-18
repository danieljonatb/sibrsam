<?php 
session_start(); 
include 'koneksi.php'; 
if(!isset($_SESSION['user'])) header("Location: login.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Admin | RSAM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 40px; }
        .container { background: white; padding: 30px; border-radius: 12px; max-width: 800px; margin: auto; border: 1px solid #e2e8f0; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; color: #64748b; text-decoration: none; font-size: 14px; padding: 8px 16px; border-radius: 8px; background: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 20px; transition: 0.2s; }
        .btn-back:hover { color: #004aad; border-color: #004aad; }
        .admin-card { display: flex; align-items: center; justify-content: space-between; padding: 15px; border-bottom: 1px solid #f1f5f9; }
        .avatar { width: 45px; height: 45px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #004aad; font-size: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        <h2 style="color: #1e293b; margin-bottom: 20px;"><i class="fas fa-users-cog"></i> Technical Support Team</h2>
        
        <?php 
        $res = mysqli_query($conn, "SELECT * FROM users");
        while($d = mysqli_fetch_array($res)){
        ?>
        <div class="admin-card">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div class="avatar"><i class="fas fa-user-shield"></i></div>
                <div>
                    <div style="font-weight: 600; color: #1e293b;"><?= $d['nama_lengkap'] ?></div>
                    <small style="color: #64748b;">Username: <?= $d['username'] ?></small>
                </div>
            </div>
            <span style="font-size: 11px; background: #dcfce7; color: #15803d; padding: 4px 12px; border-radius: 50px; font-weight: 600;">AKTIF</span>
        </div>
        <?php } ?>
    </div>
</body>
</html>