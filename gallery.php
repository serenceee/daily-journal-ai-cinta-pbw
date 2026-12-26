<?php
//halaman ini hanya boleh dibuka lewat admin.php oleh user yang sudah login
if (!isset($_SESSION['username'])) {
    exit;
}
?>
<div class="container">
    <!-- Button tambah data -->
    <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Gallery
    </button>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th class="w-25">Judul</th>
                    <th class="w-50">Gambar</th>
                    <th class="w-25">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM gallery ORDER BY tanggal DESC";
                $hasil = $conn->query($sql);

                $no = 1;
                while ($row = $hasil->fetch_assoc()) {
                    //amankan data sebelum ditampilkan ke HTML
                    $judul = htmlspecialchars($row["judul"]);
                    $gambar = htmlspecialchars($row["gambar"]);
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= $judul ?></strong>
                            <br>pada : <?= $row["tanggal"] ?>
                            <br>oleh : <?= htmlspecialchars($row["username"]) ?>
                        </td>
                        <td><img src="img/<?= $gambar ?>" class="img-fluid" width="250" alt="<?= $judul ?>"></td>
                        <td>
                            <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
                            <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>

                            <!-- Awal Modal Edit -->
                            <div class="modal fade" id="modalEdit<?= $row["id"] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Edit Gallery</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="post" action="" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Judul</label>
                                                    <input type="text" class="form-control" name="judul" value="<?= $judul ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Ganti Gambar</label>
                                                    <input type="file" class="form-control" name="gambar">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Gambar Lama</label>
                                                    <br><img src="img/<?= $gambar ?>" class="img-fluid" alt="<?= $judul ?>">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Akhir Modal Edit -->

                            <!-- Awal Modal Hapus -->
                            <div class="modal fade" id="modalHapus<?= $row["id"] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5">Konfirmasi Hapus Gallery</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="post" action="">
                                            <div class="modal-body">
                                                Yakin akan menghapus gambar "<strong><?= $judul ?></strong>"?
                                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                                                <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Akhir Modal Hapus -->
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Awal Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5">Tambah Gallery</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Gambar" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" name="gambar" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Akhir Modal Tambah -->
</div>

<?php
include "upload_foto.php";

//fungsi untuk menampilkan pesan lalu kembali ke halaman gallery
function kembali($pesan)
{
    echo "<script>
        alert('" . $pesan . "');
        document.location='admin.php?page=gallery';
    </script>";
    exit;
}

//fungsi untuk mengambil nama file gambar dari database
function ambil_gambar($conn, $id)
{
    $stmt = $conn->prepare("SELECT gambar FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (empty($row)) {
        return '';
    }
    return $row['gambar'];
}

//jika tombol simpan diklik (tambah atau edit)
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';

    //jika ada file yang dikirim, upload dulu
    if ($_FILES['gambar']['name'] != '') {
        $cek_upload = upload_foto($_FILES['gambar']);

        if (!$cek_upload['status']) {
            kembali($cek_upload['message']);
        }
        $gambar = $cek_upload['message'];
    }

    if (isset($_POST['id'])) {
        //jika ada id, lakukan update data
        $id = $_POST['id'];
        $gambar_lama = ambil_gambar($conn, $id);

        if ($gambar == '') {
            //tidak ganti gambar
            $gambar = $gambar_lama;
        } else if ($gambar_lama != '' && file_exists("img/" . $gambar_lama)) {
            //ganti gambar, hapus file yang lama
            unlink("img/" . $gambar_lama);
        }

        $stmt = $conn->prepare("UPDATE gallery SET judul = ?, gambar = ?, tanggal = ?, username = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $judul, $gambar, $tanggal, $username, $id);
    } else {
        //jika tidak ada id, lakukan insert data baru
        if ($gambar == '') {
            kembali('Gambar wajib diisi');
        }

        $stmt = $conn->prepare("INSERT INTO gallery (judul,gambar,tanggal,username) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $judul, $gambar, $tanggal, $username);
    }

    if ($stmt->execute()) {
        kembali('Simpan data sukses');
    } else {
        kembali('Simpan data gagal');
    }
}

//jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = ambil_gambar($conn, $id);

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        //hapus file gambar setelah data terhapus
        if ($gambar != '' && file_exists("img/" . $gambar)) {
            unlink("img/" . $gambar);
        }
        kembali('Hapus data sukses');
    } else {
        kembali('Hapus data gagal');
    }
}
?>
