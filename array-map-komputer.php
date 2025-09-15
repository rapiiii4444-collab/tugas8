<?php
$hasil = "";
if (isset($_POST['tampil'])) {
    $ekspresi = $_POST['ekspresi'];
    if (preg_match('/^[0-9+\-.*\/() ]+$/', $ekspresi)) {
        try {
            eval("\$hasil = $ekspresi;");
        } catch (Throwable $e) {
            $hasil = "⚠️ Terjadi kesalahan!";
        }
    } else {
        $hasil = "❌ Ekspresi tidak valid!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Pastel Cerah</title>
    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            color: #333;
        }

        .kalkulator {
            background-color: #ffffff;
            padding: 30px 25px;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(100, 100, 111, 0.2);
            width: 280px;
            text-align: center;
            user-select: none;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #6b7280; /* abu-abu lembut */
            font-weight: 700;
            letter-spacing: 1.1px;
        }

        input[type=text] {
            width: 100%;
            height: 45px;
            font-size: 22px;
            border: 2px solid #d1d5db;
            border-radius: 12px;
            padding: 0 15px;
            margin-bottom: 20px;
            text-align: right;
            font-weight: 600;
            background-color: #f9fafb;
            color: #111827;
            box-shadow: inset 0 0 6px #e5e7eb;
        }
        input[type=text]:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 8px #93c5fd;
            background-color: #fff;
        }

        .tombol {
            width: 55px;
            height: 55px;
            margin: 5px 6px 5px 0;
            font-size: 18px;
            font-weight: 600;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            background-color: #dbeafe; /* biru pastel */
            color: #1e40af;
            transition: background-color 0.3s ease, transform 0.15s ease;
            box-shadow: 0 3px 6px rgba(59, 130, 246, 0.3);
            user-select: none;
        }
        .tombol:last-child {
            margin-right: 0;
        }
        .tombol:hover {
            background-color: #bfdbfe;
            transform: translateY(-3px);
        }
        .tombol:active {
            transform: translateY(1px);
        }

        .clear {
            background-color: #fecaca; /* merah pastel */
            color: #b91c1c;
            box-shadow: 0 3px 6px rgba(220, 38, 38, 0.3);
        }
        .clear:hover {
            background-color: #f87171;
            color: white;
        }

        .sama-dengan {
            width: 230px;
            height: 48px;
            margin-top: 10px;
            background-color: #6ee7b7; /* hijau pastel */
            color: #065f46;
            font-size: 22px;
            font-weight: 700;
            border-radius: 14px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.3);
            transition: background-color 0.3s ease;
        }
        .sama-dengan:hover {
            background-color: #34d399;
            color: white;
        }

        .hasil {
            margin-top: 20px;
            font-size: 20px;
            font-weight: 700;
            color: #2563eb;
            min-height: 28px;
            user-select: text;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>Kalkulator Pastel Cerah</h2>
        <form method="post" autocomplete="off">
            <input type="text" name="ekspresi" readonly value="<?= isset($_POST['ekspresi']) ? htmlspecialchars($_POST['ekspresi']) : ''; ?>">

            <br>
            <?php
            $tombol = [
                ['7','8','9','/'],
                ['4','5','6','*'],
                ['1','2','3','-'],
                ['0','.','C','+'],
            ];
            foreach ($tombol as $baris) {
                foreach ($baris as $btn) {
                    if ($btn === 'C') {
                        echo "<button type='button' class='tombol clear' onclick='clearInput()'>$btn</button>";
                    } else {
                        echo "<button type='button' class='tombol' onclick='addInput(\"$btn\")'>$btn</button>";
                    }
                }
                echo "<br>";
            }
            ?>
            <button type="submit" name="tampil" class="sama-dengan">=</button>
        </form>

        <?php if ($hasil !== ""): ?>
            <div class="hasil">🔹 Hasil: <?= $hasil; ?></div>
        <?php endif; ?>
    </div>

    <script>
        function addInput(val) {
            const input = document.querySelector("input[name=ekspresi]");
            input.value += val;
        }

        function clearInput() {
            document.querySelector("input[name=ekspresi]").value = '';
        }
    </script>
</body>
</html>
