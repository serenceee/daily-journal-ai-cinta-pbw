<?php
    session_start();

    //check jika belum login, jangan tampilkan data
    if (!isset($_SESSION['username'])) {
        exit;
    }
    include "koneksi.php";

    $keyword = $_POST['keyword'];

    //tag yang diklik, kosong berarti semua artikel ditampilkan
    $filter_tag = '';
    if (isset($_POST['tag'])) {
        $filter_tag = $_POST['tag'];
    }

    $sql = "SELECT * FROM article 
            WHERE (judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?)
            AND (? = '' OR FIND_IN_SET(?, REPLACE(tag, ', ', ',')))
            ORDER BY tanggal DESC";

    //FIND_IN_SET mencari satu tag yang sama persis di dalam teks yang dipisah koma,
    //jadi tag "kuliah" tidak ikut menampilkan tag "kuliah online"
    $stmt = $conn->prepare($sql);
    $search = "%" . $keyword . "%";
    $stmt->bind_param("ssssss", $search, $search, $search, $search, $filter_tag, $filter_tag);
    $stmt->execute();

    $hasil = $stmt->get_result();
    $keyword = htmlspecialchars($keyword);
                        $no = 1;
                        while ($row = $hasil->fetch_assoc()) {
                            $judul = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["judul"]));
                            $tanggal = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["tanggal"]));
                            $username = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["username"]));
                            $isi = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["isi"]));
                        ?>
                            <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= $judul ?></strong>
                                <br>pada : <?= $tanggal ?>
                                <br>oleh : <?= $username ?>
                            </td>
                            <td>
                                <?= $isi ?>
                                <!-- Hasil analisis AI atau isian manual -->
                                <div class="mt-2">
                                    <?php
                                    if ($row["tag"] != '') {
                                        //tag disimpan dipisah koma, dipecah supaya jadi satu badge per tag
                                        foreach (explode(",", $row["tag"]) as $tag) {
                                            echo '<button type="button" title="Filter tag ini" class="badge text-bg-secondary border-0 me-1 btn-tag">' . htmlspecialchars(trim($tag)) . '</button>';
                                        }
                                    }
                                    if ($row["mood"] != '') {
                                        echo '<br><small>Mood: ' . htmlspecialchars($row["mood"]) . ' | Suasana: ' . htmlspecialchars($row["suasana"] ?? '') . '</small>';
                                    }
                                    if ($row["status_ai"] == "gagal") {
                                        echo '<small class="text-danger">Analisis AI gagal, coba lagi atau isi manual lewat edit</small>';
                                    }
                                    ?>
                                </div>
                            </td>
                            <td>
                                <?php
                                    if ($row["gambar"] != '') {
                                        if (file_exists('img/' . $row["gambar"] . '')) { 
                                            echo '<img src="img/' . $row["gambar"] . '" class="img-fluid" alt="Gambar Artikel">'; 
                                        }
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
                                <?php if ($row["status_ai"] != "sukses" && $row["status_ai"] != "manual") { ?>
                                    <button type="button" title="Analisis AI" class="badge rounded-pill text-bg-primary border-0 btn-analisis" data-id="<?= $row["id"] ?>"><i class="bi bi-stars"></i> Analisis AI</button>
                                <?php } ?>
                                <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>
                                
                                <!-- Awal Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Article</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="judul" class="form-label">Judul</label>
                                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                        <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= htmlspecialchars($row["judul"]) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="isi">Isi</label>
                                                        <textarea class="form-control" placeholder="Tuliskan Isi Artikel" name="isi" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tag (pisahkan dengan koma)</label>
                                                        <input type="text" class="form-control" name="tag" placeholder="contoh: kuliah,olahraga" value="<?= htmlspecialchars($row["tag"] ?? '') ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Mood</label>
                                                        <select class="form-select" name="mood">
                                                            <option value="">- belum diisi -</option>
                                                            <?php foreach (array("positif", "netral", "negatif") as $mood) { ?>
                                                                <option value="<?= $mood ?>" <?php if ($row["mood"] == $mood) echo "selected"; ?>><?= $mood ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Suasana</label>
                                                        <input type="text" class="form-control" name="suasana" maxlength="50" placeholder="contoh: tenang" value="<?= htmlspecialchars($row["suasana"] ?? '') ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="gambar" class="form-label">Ganti Gambar</label>
                                                        <input type="file" class="form-control" name="gambar">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="formGroupExampleInput3" class="form-label">Gambar Lama</label>
                                                        <?php
                                                        if ($row["gambar"] != '') {
                                                            if (file_exists('img/' . $row["gambar"] . '')) { 
                                                                echo '<br><img src="img/' . $row["gambar"] . '" class="img-fluid" alt="Gambar Artikel">';
                                                            }
                                                        }
                                                        ?>
                                                        <input type="hidden" name="gambar_lama" value="<?= $row["gambar"] ?>">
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
                                <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Konfirmasi Hapus Article</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="formGroupExampleInput" class="form-label">Yakin akan menghapus artikel "<strong><?= htmlspecialchars($row["judul"]) ?></strong>"?</label>
                                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                        <input type="hidden" name="gambar" value="<?= $row["gambar"] ?>">
                                                    </div>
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