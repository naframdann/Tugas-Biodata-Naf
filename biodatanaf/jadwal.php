<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal - Nafi'u</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #1a1a2e; color: #e0e0e0; font-family: sans-serif; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: #16213e; padding: 25px; border-radius: 15px; }
        h2 { color: #a29bfe; border-bottom: 2px solid #4831d4; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; background: #0f3460; }
        th, td { border: 1px solid #4831d4; padding: 12px; text-align: center; }
        th { background: #4831d4; color: white; }
        .highlight { background-color: #f1c40f !important; color: #000; font-weight: bold; }
        .nav-link { color: #a29bfe; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="nav-link"><i class="fas fa-arrow-left"></i> Kembali ke Biodata</a>
    
    <h2><i class="fas fa-calendar-alt"></i> Jadwal Pelajaran (X PPLG 1)</h2>
    <table>
        <tr>
            <th>Jam Ke</th><th>Senin</th><th>Selasa</th><th>Rabu</th><th>Kamis</th><th>Jumat</th>
        </tr>
        <?php
        $jadwal = [
            1 => ["B. Inggris", "Matematika", "Agama", "B. Inggris", "IPAS"],
            2 => ["B. Inggris", "Matematika", "Agama", "B. Inggris", "IPAS"],
            3 => ["Informatika", "Seni Musik", "Agama", "PGD", "Matematika"],
            4 => ["Informatika", "Seni Musik", "Olahraga", "PGD", "Matematika"],
            5 => ["KKA", "IPAS", "Olahraga", "PGD", "Pancasila"],
            6 => ["KKA", "IPAS", "Olahraga", "PGD", "Pancasila"],
            7 => ["GIM", "IPAS", "B. Jawa", "PGD", "B. Indonesia"],
            8 => ["GIM", "IPAS", "B. Jawa", "PGD", "B. Indonesia"],
            9 => ["GIM", "B. Indonesia", "Sejarah", "PGD", "-"],
            10 => ["GIM", "B. Indonesia", "Sejarah", "PGD", "-"]
        ];

        for ($i = 1; $i <= 10; $i++) {
            echo "<tr>";
            echo "<td>$i</td>";
            foreach ($jadwal[$i] as $mapel) {
                echo "<td>$mapel</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>

    <h2><i class="fas fa-broom"></i> Jadwal Piket</h2>
    <table>
        <tr><th>Senin</th><th>Selasa</th><th>Rabu</th><th>Kamis</th><th>Jumat</th></tr>
        <?php
        $piket = [
            ["Fanezza", "Love", "Ines", "Jihan", "Alin"],
            ["Cahaya", "Diva", "Nashwa", "Valen", "Ihsan"],
            ["Aca", "Angel", "Olive", "Jason", "Virda"],
            ["Azka", "Galuh", "Kirey", "Tata", "Windy"],
            ["Rama", "Teo", "Yanamarta", "Bunga", "Nove"],
            ["Nafi'u", "Syaarif", "Khoyru", "Qais", "Ubay"],
            ["Ridwan", "Zidni", "Reizo", "Gavian", "Michael"],
            ["", "", "", "", "Leon"]
        ];

        foreach ($piket as $row) {
            echo "<tr>";
            foreach ($row as $nama) {
                $class = ($nama == "Nafi'u") ? "class='highlight'" : "";
                echo "<td $class>$nama</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</div>

</body>
</html>