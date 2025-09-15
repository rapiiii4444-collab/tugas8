<?php
$pesan = "";
$angkaSatu = $angkaDua = $operasi = "";

if (isset($_POST['submit'])) {
    $angkaSatu = $_POST['angkaSatu'];
    $angkaDua = $_POST['angkaDua'];
    $operasi = $_POST['operasi'];

    if (!is_numeric($angkaSatu) || !is_numeric($angkaDua)) {
        $pesan = "⚠️ Mohon masukkan angka yang valid!";
    } else {
        switch ($operasi) {
            case "tambah":
                $hasil = $angkaSatu + $angkaDua;
                $pesan = "$angkaSatu + $angkaDua = <strong>$hasil</strong>";
                break;
            case "kurang":
                $hasil = $angkaSatu - $angkaDua;
                $pesan = "$angkaSatu - $angkaDua = <strong>$hasil</strong>";
                break;
            case "kali":
                $hasil = $angkaSatu * $angkaDua;
                $pesan = "$angkaSatu × $angkaDua = <strong>$hasil</strong>";
                break;
            case "bagi":
                if ($angkaDua == 0) {
                    $pesan = "❌ Tidak bisa membagi dengan nol!";
                } else {
                    $hasil = $angkaSatu / $angkaDua;
                    $pesan = "$angkaSatu ÷ $angkaDua = <strong>$hasil</strong>";
                }
                break;
            default:
                $pesan = "⚠️ Operasi tidak dikenali!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Kalkulator Maskulin</title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap');

    body {
        background-color: #121212;
        font-family: 'Orbitron', monospace, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        color: #f0f0f0;
        margin: 0;
        padding: 20px;
    }

    .box-kalkulator {
        background: linear-gradient(145deg, #1f2937, #111827);
        padding: 40px 50px;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.8);
        width: 360px;
        text-align: center;
        border: 2px solid #2563eb;
    }

    h1 {
        margin-bottom: 30px;
        font-weight: 700;
        font-size: 2.5rem;
        color: #2563eb;
        text-transform: uppercase;
        letter-spacing: 3px;
    }

    input[type="number"], select {
        width: 100%;
        padding: 14px 18px;
        margin: 15px 0;
        font-size: 1.1rem;
        border-radius: 12px;
        border: none;
        background-color: #1f2937;
        color: #e0e7ff;
        transition: box-shadow 0.3s ease;
    }

    input[type="number"]:focus, select:focus {
        outline: none;
        box-shadow: 0 0 8px #2563eb;
        background-color: #374151;
    }

    input[type="submit"] {
        width: 100%;
        padding: 16px 0;
        background-color: #2563eb;
        border: none;
        border-radius: 15px;
        font-weight: 800;
        font-size: 1.3rem;
        color: white;
        cursor: pointer;
        letter-spacing: 1.2px;
        transition: background-color 0.3s ease;
        margin-top: 10px;
    }

    input[type="submit"]:hover {
        background-color: #1e40af;
    }

    .hasil {
        margin-top: 30px;
        font-size: 1.4rem;
        font-weight: 700;
        min-height: 50px;
        color: #60a5fa; /* soft blue */
        word-wrap: break-word;
    }
</style>
</head>
<body>
    <div class="box-kalkulator">
        <h1>Kalkulator</h1>
        <form method="POST" action="">
            <input type="number" name="angkaSatu" placeholder="Masukkan angka pertama" required step="any" value="<?= htmlspecialchars($angkaSatu) ?>" />
            
            <select name="operasi" required>
                <option value="" disabled <?= $operasi == "" ? "selected" : "" ?>>Pilih Operasi</option>
                <option value="tambah" <?= $operasi == "tambah" ? "selected" : "" ?>>Tambah (+)</option>
                <option value="kurang" <?= $operasi == "kurang" ? "selected" : "" ?>>Kurang (-)</option>
                <option value="kali" <?= $operasi == "kali" ? "selected" : "" ?>>Kali (×)</option>
                <option value="bagi" <?= $operasi == "bagi" ? "selected" : "" ?>>Bagi (÷)</option>
            </select>
            
            <input type="number" name="angkaDua" placeholder="Masukkan angka kedua" required step="any" value="<?= htmlspecialchars($angkaDua) ?>" />
            
            <input type="submit" name="submit" value="Hitung Sekarang" />
        </form>

        <div class="hasil">
            <?= $pesan ?: "Hasil akan muncul di sini." ?>
        </div>
    </div>
</body>
</html>
