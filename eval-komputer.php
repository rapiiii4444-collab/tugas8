<?php
$hasil = "";
if (isset($_POST['tampil'])) {
    $ekspresi = $_POST['ekspresi'];
    try {
        // Validasi input hanya boleh angka, operator dan spasi
        if (preg_match('/^[0-9+\-.*\/() ]+$/', $ekspresi)) {
            // Evaluasi ekspresi secara hati-hati
            eval("\$hasil = $ekspresi;");
        } else {
            $hasil = "⚠️ Input tidak valid!";
        }
    } catch (Throwable $e) {
        $hasil = "❌ Terjadi kesalahan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Kalkulator Minimalis</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Reset dan font */
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0; padding: 0;
            background: #f7fafc;
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #222;
        }
        .kalkulator {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(100, 100, 100, 0.1);
            width: 320px;
            padding: 30px 25px;
            text-align: center;
        }
        h2 {
            margin: 0 0 25px;
            font-weight: 600;
            font-size: 28px;
            color: #3b82f6;
            letter-spacing: 1.2px;
        }
        input[type=text] {
            width: 100%;
            font-size: 22px;
            padding: 12px 15px;
            border: 2px solid #d1d5db;
            border-radius: 14px;
            margin-bottom: 22px;
            text-align: right;
            font-weight: 600;
            color: #111827;
            background-color: #f9fafb;
            user-select: none;
        }
        input[type=text]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 6px #93c5fd;
            background-color: #fff;
        }
        .tombol {
            width: 60px;
            height: 60px;
            margin: 6px 6px 6px 0;
            font-size: 20px;
            font-weight: 600;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: background-color 0.25s ease, transform 0.15s ease;
            color: #1e293b;
            background-color: #e0e7ff;
            box-shadow: 0 3px 6px rgba(99, 102, 241, 0.3);
            user-select: none;
        }
        .tombol:last-child {
            margin-right: 0;
        }
        .tombol:hover {
            background-color: #a5b4fc;
            transform: translateY(-2px);
        }
        .tombol:active {
            transform: translateY(1px);
        }
        .tombol-clear {
            background-color: #f87171;
            color: white;
            box-shadow: 0 3px 6px rgba(244, 63, 94, 0.6);
        }
        .tombol-clear:hover {
            background-color: #ef4444;
        }
        .tombol-equal {
            width: 260px;
            background-color: #22c55e;
            color: white;
            font-size: 22px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(34, 197, 94, 0.6);
        }
        .tombol-equal:hover {
            background-color: #16a34a;
        }
        .hasil {
            margin-top: 20px;
            font-size: 20px;
            color: #2563eb;
            font-weight: 700;
            min-height: 28px;
            user-select: text;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>Kalkulator Minimalis</h2>
        <form method="post" autocomplete="off">
            <input type="text" name="ekspresi" value="<?= isset($_POST['ekspresi']) ? htmlspecialchars($_POST['ekspresi']) : ''; ?>" readonly />
            <br />
            <?php
            $tombol = [
                ['7','8','9','/'],
                ['4','5','6','*'],
                ['1','2','3','-'],
                ['0','.','C','+'],
            ];
            foreach ($tombol as $row) {
                foreach ($row as $btn) {
                    if ($btn === "C") {
                        echo "<button class='tombol tombol-clear' type='button' onclick='clearInput()'>C</button>";
                    } else {
                        echo "<button class='tombol' type='button' onclick='addInput(\"$btn\")'>$btn</button>";
                    }
                }
                echo "<br>";
            }
            ?>
            <button class="tombol tombol-equal" type="submit" name="tampil">=</button>
        </form>

        <div class="hasil">
            <?= $hasil !== "" ? "✨ Hasil: $hasil" : ""; ?>
        </div>
    </div>

    <script>
        function addInput(val) {
            const input = document.querySelector("input[name=ekspresi]");
            input.value += val;
        }
        function clearInput() {
            document.querySelector("input[name=ekspresi]").value = "";
        }
    </script>
</body>
</html>
