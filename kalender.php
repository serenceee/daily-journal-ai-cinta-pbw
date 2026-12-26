<?php
//halaman ini hanya boleh dibuka lewat admin.php oleh user yang sudah login
if (!isset($_SESSION['username'])) {
    exit;
}
//Halaman kalender mood: tiap tanggal berisi artikel pada hari itu, diberi warna sesuai mood

//bulan dan tahun diambil dari alamat, jika tidak ada pakai bulan sekarang
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : (int) date("n");
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date("Y");
if ($bulan < 1 || $bulan > 12 || $tahun < 2000 || $tahun > 2100) {
    $bulan = (int) date("n");
    $tahun = (int) date("Y");
}

$nama_bulan = array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
$warna = array("positif" => "success", "netral" => "secondary", "negatif" => "danger");

//ambil artikel pada bulan itu yang sudah punya mood
$stmt = $conn->prepare("SELECT judul, tanggal, mood, suasana FROM article
                        WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ? AND mood != ''
                        ORDER BY tanggal");
$stmt->bind_param("ii", $bulan, $tahun);
$stmt->execute();
$hasil = $stmt->get_result();

//kelompokkan artikel berdasarkan tanggalnya, sekaligus hitung jumlah tiap mood
$data = array();
$jumlah = array("positif" => 0, "netral" => 0, "negatif" => 0);
while ($row = $hasil->fetch_assoc()) {
    if (isset($jumlah[$row['mood']])) {
        $hari = (int) date("j", strtotime($row['tanggal']));
        $data[$hari][] = $row;
        $jumlah[$row['mood']]++;
    }
}

//hitung bentuk kalender
$tanggal_satu = mktime(0, 0, 0, $bulan, 1, $tahun);
$jumlah_hari = (int) date("t", $tanggal_satu);
$kosong = (int) date("N", $tanggal_satu) - 1; //kotak kosong sebelum tanggal 1, minggu dimulai Senin

//bulan sebelum dan sesudahnya untuk tombol navigasi
$sebelum = mktime(0, 0, 0, $bulan - 1, 1, $tahun);
$sesudah = mktime(0, 0, 0, $bulan + 1, 1, $tahun);
?>

<div class="d-flex justify-content-between align-items-center my-3">
    <a class="btn btn-outline-secondary" title="Bulan sebelumnya" href="admin.php?page=kalender&bulan=<?= date("n", $sebelum) ?>&tahun=<?= date("Y", $sebelum) ?>"><i class="bi bi-chevron-left"></i></a>
    <h4 class="mb-0"><?= $nama_bulan[$bulan] . " " . $tahun ?></h4>
    <a class="btn btn-outline-secondary" title="Bulan berikutnya" href="admin.php?page=kalender&bulan=<?= date("n", $sesudah) ?>&tahun=<?= date("Y", $sesudah) ?>"><i class="bi bi-chevron-right"></i></a>
</div>

<!-- keterangan warna dan jumlah artikel tiap mood -->
<div class="mb-3 text-center">
    <?php foreach ($warna as $mood => $w) { ?>
        <span class="badge text-bg-<?= $w ?>"><?= $mood ?>: <?= $jumlah[$mood] ?></span>
    <?php } ?>
</div>

<div class="table-responsive">
    <table class="table table-bordered" style="table-layout: fixed; min-width: 700px">
        <thead class="table-dark text-center">
            <tr>
                <th>Senin</th>
                <th>Selasa</th>
                <th>Rabu</th>
                <th>Kamis</th>
                <th>Jumat</th>
                <th>Sabtu</th>
                <th>Minggu</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php
                for ($i = 0; $i < $kosong; $i++) {
                    echo '<td class="bg-body-tertiary"></td>';
                }

                for ($hari = 1; $hari <= $jumlah_hari; $hari++) {
                    //tanggal hari ini diberi latar biru muda
                    $kelas = "";
                    if (date("Y-n-j") == $tahun . "-" . $bulan . "-" . $hari) {
                        $kelas = "bg-primary-subtle";
                    }
                ?>
                    <td class="<?= $kelas ?>" style="height: 90px">
                        <strong><?= $hari ?></strong>
                        <?php
                        if (isset($data[$hari])) {
                            foreach ($data[$hari] as $a) {
                        ?>
                                <span class="badge text-bg-<?= $warna[$a['mood']] ?> d-block text-truncate mt-1" title="<?= htmlspecialchars($a['judul'] . " (" . $a['mood'] . ", " . $a['suasana'] . ")") ?>"><?= htmlspecialchars($a['judul']) ?></span>
                        <?php
                            }
                        }
                        ?>
                    </td>
                <?php
                    //setelah hari Minggu, pindah ke baris baru
                    if (($hari + $kosong) % 7 == 0 && $hari < $jumlah_hari) {
                        echo "</tr><tr>";
                    }
                }

                //kotak kosong setelah tanggal terakhir
                while (($hari - 1 + $kosong) % 7 != 0) {
                    echo '<td class="bg-body-tertiary"></td>';
                    $hari++;
                }
                ?>
            </tr>
        </tbody>
    </table>
</div>
