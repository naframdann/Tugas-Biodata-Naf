<?php

$nama_lengkap = "Nafi'u Ramdan Wibowo";
$nama_panggilan = "Nafi'u";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tgl_lahir = 27;
$bln_lahir = "Agustus";
$thn_lahir = 2010;
$alamat = "Jl. Blambangan 1 RT 07 RW 06 Bangetayu Wetan, Genuk, Semarang";
$gender = "Laki-laki";
$kewarganegaraan = "Indonesia";
$no_wa = "0881-1880-005";
$email = "fiuwibowo10@gmail.com";
$hobi = ["Futsal", "Lari", "Badminton"];
$skills = ["Futsal" => 70, "Lari" => 70, "Badminton" => 75];
$makanan_fav = ["Nasi goreng", "Nasi padang", "Sate ayam"];
$minuman_fav = ["Matcha", "Susu Vanilla", "Kopi"];
$motto = "Kesuksesan adalah satu-satunya balas dendam yang elegan.";
$rencana = "Menjadi programmer dan sukses";

$tahun_sekarang = date("Y"); // Akan menghasilkan 2026 sesuai instruksi sistem
$umur_sekarang = $tahun_sekarang - $thn_lahir;
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur_sekarang + 10;

$pendidikan = [
    ["SD", "SDN Tlogosari Kulon 05", "2016", "2022"],
    ["SMP", "SMP N 43 Semarang", "2022", "2025"],
    ["SMK", "SMK N 8 Semarang", "2025", "Sekarang"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata - <?php echo $nama_panggilan; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #1a1a2e;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0; padding: 20px;
        }
        .container { max-width: 800px; margin: auto; background: #16213e; padding: 30px; border-radius: 15px; border-left: 10px solid #4831d4; }
        h1, h2 { color: #a29bfe; text-align: center; }
        .foto-box { text-align: center; margin-bottom: 20px; }
        .foto-box img { width: 150px; height: 150px; border-radius: 50%; border: 4px solid #4831d4; object-fit: cover; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: #0f3460; padding: 15px; border-radius: 10px; }
        .marquee { background: #4831d4; padding: 10px; margin: 20px 0; border-radius: 5px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #4831d4; padding: 10px; text-align: left; }
        th { background: #4831d4; }
        .skill-bar { background: #1a1a2e; border-radius: 10px; height: 10px; margin-top: 5px; }
        .skill-fill { background: #a29bfe; height: 10px; border-radius: 10px; }
        ul.square { list-style-type: square; }
        ol.alphabet { list-style-type: upper-alpha; }
        .nav-link { display: block; text-align: center; margin-top: 20px; color: #a29bfe; text-decoration: none; font-weight: bold; }
        .nav-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div class="foto-box">
        <img src="foto.jpg" alt="Foto Nafi'u">
        <h1><i class="fas fa-user-circle"></i> Biodata Siswa</h1>
    </div>

    <div class="marquee">
        <marquee direction="left"><?php echo $motto; ?></marquee>
    </div>

    <div class="card" style="margin-bottom: 20px;">
        <h3><i class="fas fa-bullseye"></i> 10 Tahun Lagi...</h3>
        <p>Hai namaku <strong><?php echo $nama_panggilan; ?></strong>, saat ini tahun <strong><?php echo $tahun_sekarang; ?></strong>, aku adalah laki-laki yang berumur <strong><?php echo $umur_sekarang; ?></strong> tahun. 10 tahun lagi di tahun <strong><?php echo $tahun_10_lagi; ?></strong>, di umur <strong><?php echo $umur_10_lagi; ?></strong> aku adalah seorang yang sukses, aku ingin <strong><?php echo $rencana; ?></strong> sebagai rencana yang akan aku tempuh.</p>
    </div>

    <div class="grid">
        <div class="card">
            <h3><i class="fas fa-id-card"></i> Informasi Dasar</h3>
            <p><strong>Nama:</strong> <?php echo $nama_lengkap; ?></p>
            <p><strong>Agama:</strong> <?php echo $agama; ?></p>
            <p><strong>TTL:</strong> <?php echo "$tempat_lahir, $tgl_lahir $bln_lahir $thn_lahir"; ?></p>
            <p><strong>Alamat:</strong> <?php echo $alamat; ?></p>
            <p><strong>WA/Email:</strong> <?php echo "$no_wa / $email"; ?></p>
        </div>

        <div class="card">
            <h3><i class="fas fa-code"></i> Skills</h3>
            <?php foreach($skills as $s => $val): ?>
                <p><?php echo $s; ?> (<?php echo $val; ?>%)</p>
                <div class="skill-bar"><div class="skill-fill" style="width: <?php echo $val; ?>%;"></div></div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="grid" style="margin-top: 20px;">
        <div class="card">
            <h3><i class="fas fa-swimmer"></i> Hobi</h3>
            <ol>
                <?php foreach($hobi as $h) echo "<li>$h</li>"; ?>
            </ol>
        </div>
        <div class="card">
            <h3><i class="fas fa-utensils"></i> Favorit</h3>
            <p><strong>Makanan:</strong></p>
            <ul class="square">
                <?php foreach($makanan_fav as $m) echo "<li>$m</li>"; ?>
            </ul>
            <p><strong>Minuman:</strong></p>
            <ol class="alphabet">
                <?php foreach($minuman_fav as $min) echo "<li>$min</li>"; ?>
            </ol>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h3><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h3>
        <table>
            <tr><th>Tingkat</th><th>Sekolah</th><th>Masuk</th><th>Lulus</th></tr>
            <?php foreach($pendidikan as $p): ?>
                <tr><td><?php echo $p[0]; ?></td><td><?php echo $p[1]; ?></td><td><?php echo $p[2]; ?></td><td><?php echo $p[3]; ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>

    <a href="jadwal.php" class="nav-link">Lihat Jadwal Pelajaran & Piket <i class="fas fa-arrow-right"></i></a>
</div>

</body>
</html>