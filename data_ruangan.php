<?php 
session_start(); 
include 'koneksi.php'; 
if(!isset($_SESSION['user'])) header("Location: login.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Ruangan | RSAM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 40px; }
        .container { background: white; padding: 30px; border-radius: 12px; }
        .grid-ruangan { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .card-ruang { background: #eff6ff; border: 1px solid #bfdbfe; padding: 20px; border-radius: 10px; text-align: center; }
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
        <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        <h2><i class="fas fa-map-marker-alt"></i> Persebaran Perangkat Per Ruangan</h2>
        
        <div class="grid-ruangan">
            <?php 
            // Mengelompokkan jumlah perangkat berdasarkan ruangan
            $sql = "SELECT gedung, ruangan, COUNT(*) as total FROM inventaris GROUP BY gedung, ruangan";
            $res = mysqli_query($conn, $sql);
            while($d = mysqli_fetch_array($res)){
            ?>
            <div class="card-ruang">
                <i class="fas fa-hospital-alt" style="font-size: 24px; color: #004aad; margin-bottom: 10px;"></i>
                <h4 style="margin: 5px 0;"><?= $d['ruangan'] ?></h4>
                <small style="color: #64748b;"><?= $d['gedung'] ?></small>
                <div style="margin-top: 10px; font-weight: 700; color: #004aad;"><?= $d['total'] ?> Perangkat</div>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>