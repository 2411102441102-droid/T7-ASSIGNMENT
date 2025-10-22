<html>
<head>
    <title>Menghitung Komisi Salesman</title>
</head>
<body>
    <h1>Menghitung Komisi Salesman</h1>
    <?php
    /**
    */
    $nilaiJual = 1500000; // nilai penjualan yang didapat salesman
    $komisi = 0.05 * $nilaiJual; // menghitung komisi yaitu 5% dari nilai penjualan
    echo "<p>Nilai penjualan salesman : Rp. ".$nilaiJual."</p>"; // menampilkan nilai penjualan salesman
    echo "<p>Komisi yang didapat salesman adalah Rp. ".$komisi."</p>";
    // menampilkan hasil perhitungan komisi
    ?>
</body>
</html>
<html>
<head>
    <title>Menghitung Gaji Bersih Karyawan</title>
</head>
<body>
    <h1>Menghitung Gaji Bersih Karyawan</h1>
    <?php
    /*
    Script ini akan menghitung gaji bersih karyawan yang dirumuskan dengan Gaji Bersih = Gaji Pokok + tunjangan - pajak;
    Misalkan gaji pokoknya Rp. 1.000.000, tunjangan Rp. 500.000 dan pajaknya 15% dari (gaji kotor = gaji pokok + tunjangan)
    Berikut ini ada beberapa cara pembuatan script yang akan menghasilkan output yang sama
    */
    // CARA KE - 1
    $gajiPokok = 1000000; // gaji pokok
    $tunjangan = 500000; // tunjangan
    $gajikotor = $gajiPokok + $tunjangan; // hitung gaji kotor
    $pajak = 0.15 * $gajikotor; // hitung pajak
    $gajibersih = $gajiPokok + $tunjangan - $pajak; // hitung gaji bersih
    echo "<p>Gaji bersih karyawan adalah Rp. ".$gajibersih."</p>"; // menampilkan gaji bersih
    
    // CARA KE - 2
    $gajipokok = 1000000; // gaji pokok
    $tunjangan = 500000; // tunjangan
    $gajikotor = $gajipokok + $tunjangan; // hitung gaji kotor
    $gajibersih = $gajikotor - (0.15 * $gajikotor); // hitung gaji bersih
    echo "<p>Gaji bersih karyawan adalah Rp. ".$gajibersih."</p>"; // menampilkan gaji bersih
    
    // CARA KE - 3
    $gajipokok = 1000000; // gaji pokok
    $tunjangan = 500000; // tunjangan
    $gajibersih = $gajipokok + $tunjangan - 0.15 * ($gajipokok + $tunjangan); // hitung gaji bersih
    echo "<p>Gaji bersih karyawan adalah Rp. ".$gajibersih."</p>"; // menampilkan gaji bersih
    ?>
</body>
</html>

<html>
<head>
    <title>Konversi Waktu Tempuh Ke Detik</title>
</head>
<body>
    <h1>Konversi Waktu Tempuh Ke Detik</h1>
    <?php
    /**
    */
    $jam = 10;
    $menit = 16;
    $detik = 42;
    $jamKeDetik = $jam * 3600; // konversi jam ke detik
    $menitKeDetik = $menit * 60; // konversi menit ke detik
    $detikKeDetik = $detik; // konversi ke detik
    $totalDetik = $jamKeDetik + $menitKeDetik + $detikKeDetik; // hitung total waktu dalam detik 
    echo "<p>Jika waktu ".$jam.":".$menit.":".$detik." dinyatakan dalam satuan detik adalah : ".$totalDetik."</p>";
    ?>
</body>
</html>

<html>
<head>
    <title>Konversi jumlah detik ke satuan jam-menit-detik</title>
</head>
<body>
    <h1>Konversi jumlah detik ke satuan jam-menit-detik</h1>
    <?php
    /**
    */
    $totalDetik = 15789; // jumlah total detik mula-mula
    
    // mencari waktu dalam jam
    $sisa = $totalDetik % 3600;
    $dalamJam = ($totalDetik - $sisa) / 3600;
    // sisa dari perhitungan jam digunakan untuk menghitung menitnya
    $totalDetik = $sisa;
    $sisa = $totalDetik % 60;
    $dalamMenit = ($totalDetik - $sisa) / 60;
    // sisa dalam perhitungan menit digunakan untuk menghitung detiknya
    $totalDetik = $sisa;
    $sisa = $totalDetik % 1;
    $dalamDetik = ($totalDetik - $sisa) / 1;
    echo "<p>Hasil konversinya adalah : ".$dalamJam." jam : ".$dalamMenit." menit : ".$dalamDetik." detik</p>";
    ?>
</body>
</html>

<html>
<head>
    <title>Menghitung selisih dua buah waktu</title>
</head>
<body>
    <h1>Menghitung selisih dua buah waktu</h1>
    <?php
    /**
    */
    $jam1 = 12;
    $menit1 = 25;
    $detik1 = 31;
    $jam2 = 10;
    $menit2 = 34;
    $detik2 = 45;
    $totalDetik1 = $jam1 * 3600 + $menit1 * 60 + $detik1; // menghitung total detik untuk waktu pertama
    $totalDetik2 = $jam2 * 3600 + $menit2 * 60 + $detik2; // menghitung total detik untuk waktu kedua
    $selisih = $totalDetik1 - $totalDetik2; // hitung selisih total detik dari kedua waktu
    echo "<p>Selisih dari kedua waktu adalah ".$selisih." detik</p>";
    ?>
</body>
</html>