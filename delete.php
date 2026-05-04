<?php
require_once 'config/database.php';

// TODO: Validasi ID dari GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id == 0){
    header("Location: index.php?pesan=error");
    exit();
}

// TODO: Cek keberadaan data
$cek = $conn->prepare("SELECT id_kategori FROM kategori WHERE id_kategori = ?");
$cek->bind_param("i", $id);
$cek->execute();
$cek->store_result();
if($cek->num_rows == 0){
    header("Location: index.php?pesan=error");
    exit();
}
$cek->close();
// TODO: Delete data
$hapus = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$hapus->bind_param("i", $id);
$hapus->execute();
// TODO: Redirect dengan pesan
if($hapus->affected_rows > 0){
    header("Location: index.php?pesan=sukses_hapus");
} else {
    header("Location: index.php?pesan=error");
}
$hapus->close();
exit();
?>