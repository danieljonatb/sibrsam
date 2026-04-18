<?php 
session_start(); 
if(!isset($_SESSION['user'])) header("Location: login.php"); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Inventaris | RSAM</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS KAMU TETAP SAMA */
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        body::before { content: ""; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 500px; height: 500px; background: url('rs.jpg') no-repeat center; background-size: contain; opacity: 0.03; z-index: -1; pointer-events: none; }
        .container { width: 100%; max-width: 500px; padding: 20px; } /* Lebar sedikit ditambah agar muat 2 kolom */
        .card-form { background: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .header-form { text-align: center; margin-bottom: 30px; }
        .header-form img { width: 60px; margin-bottom: 15px; }
        .header-form h2 { margin: 0; color: #1e293b; font-size: 20px; font-weight: 600; }
        .header-form p { color: #64748b; font-size: 14px; margin-top: 5px; }
        label { display: block; margin-bottom: 8px; color: #475569; font-weight: 500; font-size: 14px; }
        .input-group { margin-bottom: 15px; }
        input, select { width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid #e2e8f0; box-sizing: border-box; font-size: 14px; background: #f8fafc; transition: all 0.3s ease; }
        input:focus, select:focus { outline: none; border-color: #004aad; background: #fff; box-shadow: 0 0 0 3px rgba(0, 74, 173, 0.1); }
        .btn-submit { width: 100%; padding: 13px; margin-top: 10px; background: #004aad; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; font-weight: 600; transition: 0.3s; }
        .btn-submit:hover { background: #003680; transform: translateY(-1px); }
        .info-box { background: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .info-box p { margin: 0; font-size: 12px; color: #1e40af; line-height: 1.5; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 13px; transition: 0.2s; }
        .back-link:hover { color: #004aad; }
    </style>
</head>
<body>

    <div class="container">
        <div class="card-form">
            <div class="header-form">
                <img src="rs.jpg" alt="Logo RS">
                <h2>Registrasi Hardware</h2>
                <p>Input data maintenance sesuai standar SIRS</p>
            </div>

            <div class="info-box">
                <p><i class="fas fa-info-circle"></i> Input data detail (Merk, Tipe, Gedung) untuk memudahkan generate laporan per ruangan.</p>
            </div>

            <form action="proses.php?aksi=tambah" method="POST">
                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Merk</label>
                        <input type="text" name="merk" placeholder="Epson/Dell" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Tipe Spesifik</label>
                        <input type="text" name="tipe_spesifik" placeholder="L3110/Optiplex" required>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Jenis Barang</label>
                        <input type="text" name="jenis_barang" placeholder="PC/Printer" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Tipe Stok</label>
                        <select name="tipe_stok" required>
                            <option value="BELANJA MODAL">BELANJA MODAL</option>
                            <option value="PERSEDIAAN">PERSEDIAAN</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Gedung</label>
                        <input type="text" name="gedung" placeholder="IGD/Paviliun" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Ruangan</label>
                        <input type="text" name="ruangan" placeholder="Rekam Medis" required>
                    </div>
                </div>

                <div class="input-group">
                  <label>Kondisi Perangkat Saat Ini</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Bagus">🟢 Bagus</option>
                        <option value="Rusak Ringan">🟡 Rusak Ringan </option>
                        <option value="Rusak Berat">🔴 Rusak Berat </option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> SIMPAN KE SISTEM
                </button>
                
                <a href="index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </form>
        </div>
    </div>

</body>
</html>