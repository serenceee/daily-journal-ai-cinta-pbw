<?php
//Endpoint AJAX: dipanggil saat tombol "Analisis AI" diklik di halaman article.
//Menerima id artikel, meminta AI menganalisis, lalu menyimpan hasilnya ke database.
session_start();

//hanya admin yang sudah login yang boleh memakai fitur ini
if (!isset($_SESSION['username'])) {
    exit("Silakan login terlebih dahulu");
}

//id artikel wajib dikirim dengan method POST
if (!isset($_POST['id'])) {
    exit("Id artikel tidak dikirim");
}

include "koneksi.php";
include "ai_helper.php";

$id = $_POST['id'];

//1. ambil artikel dari database
$stmt = $conn->prepare("SELECT * FROM article WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (empty($row)) {
    exit("Artikel tidak ditemukan");
}

//2. jika sudah pernah dianalisis atau diisi manual, tidak perlu memanggil AI lagi (hemat kuota)
if ($row['status_ai'] == "sukses" || $row['status_ai'] == "manual") {
    exit("Artikel ini sudah punya tag dan mood");
}

//3. panggil AI lewat fungsi di ai_helper.php
$hasil = analisis_jurnal($row['judul'], $row['isi']);

if ($hasil['status']) {
    //4a. jika berhasil, simpan hasilnya ke tabel article
    $status_ai = "sukses";
    $stmt = $conn->prepare("UPDATE article SET tag = ?, mood = ?, suasana = ?, status_ai = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $hasil['tag'], $hasil['mood'], $hasil['suasana'], $status_ai, $id);
    $stmt->execute();

    echo "Analisis berhasil. Tag: " . htmlspecialchars($hasil['tag'])
        . " | Mood: " . htmlspecialchars($hasil['mood'])
        . " | Suasana: " . htmlspecialchars($hasil['suasana']);
} else {
    //4b. jika gagal, catat penyebabnya ke tabel ai_log. Artikel tetap aman
    $tanggal = date("Y-m-d H:i:s");
    $stmt = $conn->prepare("INSERT INTO ai_log (article_id, pesan, tanggal) VALUES (?,?,?)");
    $stmt->bind_param("iss", $id, $hasil['message'], $tanggal);
    $stmt->execute();

    $status_ai = "gagal";
    $stmt = $conn->prepare("UPDATE article SET status_ai = ? WHERE id = ?");
    $stmt->bind_param("si", $status_ai, $id);
    $stmt->execute();

    echo "Analisis AI gagal. Tag dan mood bisa diisi manual lewat tombol edit.";
}
?>
