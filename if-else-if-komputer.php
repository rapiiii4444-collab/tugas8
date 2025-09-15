<?php
$resultMessage = "";
$num1 = $num2 = $operation = "";

if (isset($_POST['calculate'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'] ?? '';

    if (!is_numeric($num1) || !is_numeric($num2)) {
        $resultMessage = "⚠️ Input harus berupa angka valid!";
    } else {
        switch ($operation) {
            case "add":
                $result = $num1 + $num2;
                $symbol = "+";
                break;
            case "subtract":
                $result = $num1 - $num2;
                $symbol = "−";
                break;
            case "multiply":
                $result = $num1 * $num2;
                $symbol = "×";
                break;
            case "divide":
                if ($num2 == 0) {
                    $resultMessage = "❌ Pembagian dengan nol tidak diperbolehkan!";
                    break;
                }
                $result = $num1 / $num2;
                $symbol = "÷";
                break;
            default:
                $resultMessage = "⚠️ Operasi tidak valid!";
        }

        if (!isset($resultMessage) || $resultMessage == "") {
            $resultMessage = "{$num1} {$symbol} {$num2} = <strong>{$result}</strong>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Versi Baru</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #eef2f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .calculator {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 360px;
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 16px;
            border: 2px solid #ccc;
            border-radius: 6px;
            transition: border 0.3s ease;
        }

        input[type="number"]:focus {
            border-color: #3b82f6;
            outline: none;
        }

        .operations {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .operations label {
            flex: 1 1 45%;
            margin-bottom: 8px;
            cursor: pointer;
        }

        .operations input[type="radio"] {
            margin-right: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2563eb;
            color: white;
            border: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        .reset-btn {
            background-color: #9ca3af;
            margin-top: 10px;
        }

        .reset-btn:hover {
            background-color: #6b7280;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background: #e0f2fe;
            border-radius: 6px;
            text-align: center;
            color: #0c4a6e;
            font-size: 18px;
            min-height: 40px;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Modern</h2>
        <form method="POST" action="">
            <input type="number" name="num1" placeholder="Masukkan angka pertama" required step="any" value="<?= htmlspecialchars($num1) ?>" />

            <div class="operations">
                <label><input type="radio" name="operation" value="add" <?= $operation == 'add' ? 'checked' : '' ?>>Tambah (+)</label>
                <label><input type="radio" name="operation" value="subtract" <?= $operation == 'subtract' ? 'checked' : '' ?>>Kurang (−)</label>
                <label><input type="radio" name="operation" value="multiply" <?= $operation == 'multiply' ? 'checked' : '' ?>>Kali (×)</label>
                <label><input type="radio" name="operation" value="divide" <?= $operation == 'divide' ? 'checked' : '' ?>>Bagi (÷)</label>
            </div>

            <input type="number" name="num2" placeholder="Masukkan angka kedua" required step="any" value="<?= htmlspecialchars($num2) ?>" />

            <button type="submit" name="calculate">Hitung</button>
            <button type="reset" class="reset-btn">Reset</button>
        </form>

        <div class="result">
            <?= $resultMessage ?: "Silakan masukkan angka dan pilih operasi." ?>
        </div>
    </div>
</body>
</html>
