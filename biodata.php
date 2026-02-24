<?php
$nama_lengkap = "Naila Aprinza"; 
$nama_panggilan = "Naila"; 
$agama = "Islam"; 
$tempat_lahir = "Semarang"; 
$tgl = 9; $bln = "April"; $thn_lahir = 2009; 
$alamat = "Jl. Mawar VII RT 03 RW 01 Penggaron Lor Genuk Semarang"; 
$hobi = ["Menyanyi", "Membaca", "Menggambar"]; 
$skills = ["UI Design" => 95, "PHP" => 70, "Public Speaking" => 83]; 
$gender = "Perempuan"; 
$kewarganegaraan = "WNI"; 
$no_telp = "08973072241"; 
$email = "nailaaprinza94@gmail.com"; 
$makanan_fav = ["Ayam Goreng Rempah", "Ayam Goreng Tepung", "Semua Olahan Ayam"]; 
$minuman_fav = ["Lemon Tea", "White Coffee", "Capucinno Coffee"]; 
$foto = "cihuy.jpeg";
$motto_hidup = "Ga Tau Males Pen Beli Truk"; 

$thn_sekarang = date("Y"); 
$umur = $thn_sekarang - $thn_lahir; 
$thn_10_lagi = $thn_sekarang + 10; 
$umur_10_lagi = $umur + 10; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata | <?php echo $nama_panggilan; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --pink: #ffc2d1; --blue: #bde0fe; --yellow: #ffeaae; 
            --accent: #fb6f92; --text: #4a4a4a;
        }
        body { background: #ffffff; font-family: 'Segoe UI', sans-serif; color: var(--text); margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: auto; }
        
        .profile-header { display: flex; align-items: center; gap: 30px; padding: 30px; border-bottom: 5px solid var(--blue); margin-bottom: 30px; }
        .profile-img { width: 160px; height: 160px; border-radius: 20px; border: 5px solid var(--pink); object-fit: cover; }
        
        .nav-link { background: var(--yellow); color: #856404; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; float: right; border: 2px solid transparent; transition: 0.3s; }
        .nav-link:hover { border-color: var(--accent); background: white; }

        .motto-banner { background: var(--pink); padding: 10px 0; margin: 20px 0; border-radius: 5px; clear: both; }
        marquee { font-weight: bold; color: #fff; text-shadow: 1px 1px 2px rgba(0,0,0,0.1); }

        .main-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { padding: 20px; border-radius: 15px; border: 1px solid #eee; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .card h3 { margin-top: 0; color: var(--accent); border-bottom: 2px solid var(--blue); padding-bottom: 10px; }

        .info-list { list-style: none; padding: 0; }
        .info-list li { padding: 8px 0; border-bottom: 1px solid #f9f9f9; }
        .info-list b { color: var(--accent); width: 140px; display: inline-block; }

        .list-123 { list-style-type: decimal; padding-left: 20px; } 
        .list-sq { list-style-type: square; padding-left: 20px; color: var(--accent); } 
        .list-abc { list-style-type: upper-alpha; padding-left: 20px; } 

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border: 1px solid #eee; text-align: left; }
        th { background: var(--yellow); } 

        .range-container { background: #f0f0f0; height: 10px; border-radius: 10px; margin: 10px 0; position: relative; }
        .range-fill { background: var(--blue); height: 100%; border-radius: 10px; }
    </style>
</head>
<body>

<div class="container">
    <a href="jadwal.php" class="nav-link"><i class="fa-solid fa-calendar-alt"></i> Ke Halaman Jadwal</a> 

    <header class="profile-header">
        <img src="<?php echo $foto; ?>" class="profile-img" alt="Foto Profil"> <div>
            <h1 style="margin:0;"><?php echo $nama_lengkap; ?></h1>
            <p><i class="fa-solid fa-phone"></i> <?php echo $no_telp; ?> | <i class="fa-solid fa-envelope"></i> <?php echo $email; ?></p>
        </div>
    </header>

    <div class="motto-banner">
        <marquee direction="left"><?php echo $motto_hidup; ?></marquee> </div>

    <div class="main-grid">
        <div class="card">
            <h3><i class="fa-solid fa-user"></i> Biodata Pribadi</h3>
            <ul class="info-list">
                <li><b>Panggilan:</b> <?php echo $nama_panggilan; ?></li>
                <li><b>Agama:</b> <?php echo $agama; ?></li>
                <li><b>TTL:</b> <?php echo "$tempat_lahir, $tgl $bln $thn_lahir"; ?></li>
                <li><b>Usia:</b> <?php echo $umur; ?> Tahun</li>
                <li><b>Gender:</b> <?php echo $gender; ?></li>
                <li><b>Warga Negara:</b> <?php echo $kewarganegaraan; ?></li>
                <li><b>Alamat:</b> <?php echo $alamat; ?></li>
            </ul>
        </div>

        <div class="card">
            <h3><i class="fa-solid fa-graduation-cap"></i> Riwayat Pendidikan</h3>
            <table> <tr><th>Tingkat</th><th>Sekolah</th><th>Mulai</th><th>Lulus</th></tr>
                <tr><td>SD</td><td>SDN Karangroto 02</td><td>2016</td><td>2022</td></tr>
                <tr><td>SMP</td><td>SMPN 43 Semarang</td><td>2022</td><td>2025</td></tr>
            </table>
        </div>

        <div class="card">
            <h3><i class="fa-solid fa-star"></i> Skills & Favorit</h3>
            <?php foreach($skills as $s => $v): ?> 
                <label><?php echo $s; ?> (<?php echo $v; ?>%)</label>
                <div class="range-container"><div class="range-fill" style="width:<?php echo $v; ?>%"></div></div>
            <?php endforeach; ?>

            <p><b>Hobi (123):</b></p>
            <ol class="list-123"><?php foreach($hobi as $h) echo "<li>$h</li>"; ?></ol> 
            
            <p><b>Makanan (Persegi):</b></p>
            <ul class="list-sq"><?php foreach($makanan_fav as $m) echo "<li>$m</li>"; ?></ul> 
            
            <p><b>Minuman (ABC):</b></p>
            <ol class="list-abc"><?php foreach($minuman_fav as $mi) echo "<li>$mi</li>"; ?></ol> 
        </div>

        <div class="card">
            <h3><i class="fa-solid fa-rocket"></i> Impian 10 Tahun Lagi</h3>
            <p style="line-height: 1.6; background: #fafafa; padding: 15px; border-radius: 10px; border-left: 5px solid var(--pink);">
                Hai namaku <b><?php echo $nama_panggilan; ?></b>, saat ini tahun <b><?php echo $thn_sekarang; ?></b>, 
                aku adalah seorang siswa yang berumur <b><?php echo $umur; ?></b> tahun. 
                10 tahun lagi di tahun <b><?php echo $thn_10_lagi; ?></b>, di umur <b><?php echo $umur_10_lagi; ?></b> tahun aku ingin bekerja di perusahaan besar. 
                Agar dapat membanggakan dan membahagiakan kedua orang tua ku
            </p>
        </div>
    </div>
</div>

<script>
    console.log("Halaman Biodata Berhasil Dimuat!");
</script>

</body>
</html>