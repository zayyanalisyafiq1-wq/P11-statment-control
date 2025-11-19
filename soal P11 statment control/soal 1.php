<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Saldo Akhir Tabungan</title>
</head>
<body>
    <h2>Perhitungan Saldo Akhir Tabungan</h2>
    <form method="post">
        Saldo Awal (Rp): <input type="number" name="saldo_awal" value="1000000" required><br><br>
        Jangka Waktu (Bulan): <input type="number" name="bulan" required><br><br>
        <input type="submit" name="hitung" value="Hitung">
    </form>
<?php
if(isset($_POST['hitung'])){
    $saldo = floatval($_POST['saldo_awal']);
    $n = intval($_POST['bulan']);
    $admin = 9000;

    for($i=1;$i<=$n;$i++){
        $bunga = ($saldo < 1100000) ? 0.03 : 0.04;
        $saldo += $saldo * ($bunga/12) - $admin;
    }

    echo "<h3>Saldo akhir setelah $n bulan: Rp " . number_format($saldo,0,',','.') . "</h3>";
}
?>
</body>
</html>

