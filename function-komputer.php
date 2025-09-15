<?php
function kalkulasi($a, $b, $op) {
    switch ($op) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/': return ($b != 0) ? $a / $b : "🛑 Error: Bagi nol!";
        default: return "❌ Operasi tidak valid!";
    }
}

$hasil = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = $_POST['angka1'];
    $b = $_POST['angka2'];
    $op = $_POST['operator'];
    $hasil = kalkulasi($a, $b, $op);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Kalkulator Minimalis</title>
    <style>
        /* Reset dan dasar */
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: #f7f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        .container {
            background: #fff;
            padding: 30px 35px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            width: 320px;
        }
        h2 {
            margin: 0 0 24px 0;
            font-weight: 700;
            font-size: 26px;
            color: #1e40af;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
            color: #4b5563;
        }
        input[type="number"], select {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 20px;
            border: 2px solid #cbd5e1;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            color: #1e293b;
        }
        input[type="number"]:focus, select:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 6px #93c5fd;
        }
        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background-color: #2563eb;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease;
            user-select: none;
        }
        input[type="submit"]:hover {
            background-color: #1e40af;
        }
        .hasil-box {
            margin-top: 24px;
            padding: 16px;
            background-color: #e0e7ff;
            border-left: 5px solid #2563eb;
            border-radius: 8px;
            font-weight: 700;
            font-size: 18px;
            color: #1e3a8a;
            text-align: center;
            user-select: text;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Minimalis</h2>
        <form method="POST" autocomplete="off">
            <label for="angka1">Angka Pertama</label>
            <input type="number" step="any" name="angka1" id="angka1" required />

            <label for="angka2">Angka Kedua</label>
            <input type="number" step="any" name="angka2" id="angka2" required />

            <label for="operator">Pilih Operasi</label>
            <select name="operator" id="operator" required>
                <option value="+">Tambah (+)</option>
                <option value="-">Kurang (-)</option>
                <option value="*">Kali (*)</option>
                <option value="/">Bagi (/)</option>
            </select>

            <input type="submit" value="Hitung Sekarang!" />
        </form>

        <?php if ($hasil !== ""): ?>
            <div class="hasil-box">
                Hasil: <?= htmlspecialchars((string)$hasil); ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
