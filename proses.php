<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['user'];
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

// --- LOGIKA TAMBAH DATA ---
if($aksi == 'tambah') {
    $merk = $_POST['merk'];
    $tipe = $_POST['tipe_spesifik'];
    $jenis = $_POST['jenis_barang'];
    $gedung = $_POST['gedung'];
    $ruangan = $_POST['ruangan'];
    $kondisi = $_POST['kategori'];
    $stok = $_POST['tipe_stok'];

    $query = mysqli_query($conn, "INSERT INTO inventaris (merk, tipe_spesifik, jenis_barang, gedung, ruangan, kategori, tipe_stok, admin_input) 
                  VALUES ('$merk', '$tipe', '$jenis', '$gedung', '$ruangan', '$kondisi', '$stok', '$admin')");

    if($query) {
        $new_id = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO log_maintenance (id_inventaris, kondisi_sebelum, kondisi_sesudah, keterangan, admin_eksekusi) 
                      VALUES ('$new_id', 'Data Baru', '$kondisi', 'Registrasi perangkat baru ke sistem', '$admin')");
        
        header("Location: index.php?pesan=tambah_berhasil");
    }
}

// --- LOGIKA UPDATE DATA ---
if($aksi == 'update') {
    $id = $_POST['id'];
    $old_data = mysqli_fetch_array(mysqli_query($conn, "SELECT kategori FROM inventaris WHERE id='$id'"));
    $kondisi_lama = $old_data['kategori'];
    $kondisi_baru = $_POST['kategori'];

    $update = mysqli_query($conn, "UPDATE inventaris SET 
                merk='$_POST[merk]', 
                tipe_spesifik='$_POST[tipe_spesifik]',
                jenis_barang='$_POST[jenis_barang]',
                gedung='$_POST[gedung]',
                ruangan='$_POST[ruangan]',
                kategori='$kondisi_baru',
                tipe_stok='$_POST[tipe_stok]',
                admin_input='$admin' 
              WHERE id='$id'");

    if($update) {
        $ket = ($kondisi_lama != $kondisi_baru) ? "Perubahan status kondisi perangkat" : "Update informasi detail perangkat";
        mysqli_query($conn, "INSERT INTO log_maintenance (id_inventaris, kondisi_sebelum, kondisi_sesudah, keterangan, admin_eksekusi) 
                      VALUES ('$id', '$kondisi_lama', '$kondisi_baru', '$ket', '$admin')");
        
        header("Location: index.php?pesan=update_berhasil");
    }
}

if($aksi == "hapus"){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM log_maintenance WHERE id_inventaris='$id'");
    $query = mysqli_query($conn, "DELETE FROM inventaris WHERE id='$id'");
    if($query) header("location:index.php?pesan=hapus_berhasil");
}

if($aksi == 'logout') {
    session_destroy();
    header("Location: login.php");
}
// Tambahkan logika tambah/update abang di sini jika belum ada

?>  