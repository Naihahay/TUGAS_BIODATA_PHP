<?php
$nama_panggilan = "Naila"; 
$highlight_nama = "Naila"; 

$jadwal_pelajaran = [
    1  => ["MTK", "IPAS", "PGD", "POR", "INF"],
    2  => ["MTK", "IPAS", "PGD", "POR", "INF"],
    3  => ["SJR", "IPAS", "PGD", "POR", "KKA"],
    4  => ["PABP", "IPAS", "PGD", "SJR", "KKA"],
    5  => ["PABP", "PPS", "PGD", "BNG", "IPAS"],
    6  => ["PABP", "PPS", "PGD", "BNG", "IPAS"],
    7  => ["BNG", "BJW", "GIM", "MTK", "PGD"],
    8  => ["BNG", "BJW", "GIM", "MTK", "PGD"],
    9  => ["BIN", "SNM", "GIM", "BIN", "-"],
    10 => ["BIN", "SNM", "GIM", "BIN", "-"],
];

$piket = [
    "Senin"  => ["Cindy", "Nata", "Tsabita", "Naila", "Kartika", "Rasya", "Yusuf", "Habibi"],
    "Selasa" => ["Keisha", "Shafanira", "Aurora", "Sila", "Syauqi", "Nail", "Wahyu"],
    "Rabu"   => ["Anin", "Shifa", "Tania", "Fasya", "Eka", "Dzaky", "Vino"],
    "Kamis"  => ["Aida", "Maharani", "Alya", "Denia", "Ravid", "Ibnu", "Tegar"],
    "Jumat"  => ["Aqila", "Alais", "Gendhis", "Cloudya", "Aziz", "Raka", "Rayhan"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal | <?php echo $nama_panggilan; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --pink: #ffc2d1; --blue: #bde0fe; --yellow: #ffeaae; 
            --accent: #fb6f92; --text: #4a4a4a;
        }
        body { background: #ffffff; font-family: 'Segoe UI', sans-serif; color: var(--text); margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: auto; }
        
        .nav-link { background: var(--blue); color: #004085; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; float: right; border: 2px solid transparent; transition: 0.3s; }
        .nav-link:hover { border-color: var(--accent); background: white; }

        .card { padding: 30px; border-radius: 15px; border: 1px solid #eee; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-top: 60px; clear: both; }
        .card h2 { color: var(--accent); border-bottom: 5px solid var(--blue); padding-bottom: 10px; margin-bottom: 25px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { 
            padding: 12px; 
            border: 1.5px solid #ddd; 
            text-align: center; 
        }
        th { background: var(--yellow); font-weight: bold; }
        
        .highlight { 
            background-color: var(--accent); 
            color: white; 
            font-weight: bold; 
            padding: 2px 10px; 
            border-radius: 5px; 
            display: inline-block;
        }
        
        .name-item { margin-bottom: 8px; }
        .section-title { margin-top: 30px; margin-bottom: 10px; display: block; font-size: 1.2rem; font-weight: bold; color: var(--accent); }
    </style>
</head>
<body>

<div class="container">
    <a href="biodata.php" class="nav-link"><i class="fa-solid fa-user"></i> Kembali ke Biodata</a> <div class="card">
        <h2><i class="fa-solid fa-calendar-days"></i> Jadwal Pelajaran & Piket</h2>

        <span class="section-title">Jadwal Pelajaran (X PPLG 2)</span> <table>
            <tr>
                <th style="width: 10%;">Jam</th>
                <th>Senin</th><th>Selasa</th><th>Rabu</th><th>Kamis</th><th>Jumat</th>
            </tr>
            <?php foreach($jadwal_pelajaran as $jam => $mapel): ?>
            <tr>
                <td><?php echo $jam; ?></td>
                <?php foreach($mapel as $m) echo "<td>$m</td>"; ?>
            </tr>
            <?php endforeach; ?>
        </table>

        <span class="section-title">Jadwal Piket Kelas</span> <table>
            <tr>
                <th>Senin</th><th>Selasa</th><th>Rabu</th><th>Kamis</th><th>Jumat</th>
            </tr>
            <tr valign="top">
                <?php foreach(["Senin", "Selasa", "Rabu", "Kamis", "Jumat"] as $hari): ?>
                <td>
                    <?php foreach($piket[$hari] as $nama): ?>
                        <div class="name-item">
                            <?php if($nama == $highlight_nama): ?>
                                <span class="highlight"><?php echo $nama; ?></span>
                            <?php else: ?>
                                <?php echo $nama; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </td>
                <?php endforeach; ?>
            </tr>
        </table>
    </div>
</div>

</body>
</html>