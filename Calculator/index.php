<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f8f9fa, #e0c3fc, #8ec5fc);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calculator {
            background: #FFFFFF;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            width: 320px;
            text-align: center;
        }
        h2 {
            color: #6C3483;
            margin-bottom: 20px;
            font-size: 22px;
        }
        input, select {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            font-size: 15px;
            border: 1px solid #D7BDE2;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }
        input:focus, select:focus {
            border-color: #8E44AD;
            box-shadow: 0 0 8px rgba(142, 68, 173, 0.3);
        }
        button {
            font-weight: bold;
            width: 90%;
            padding: 12px;
            margin-top: 12px;
            background: #8E44AD;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        button:hover {
            background: #732d91;
        }
        .result {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            background: #F39C12;
            color: #FFFFFF;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="calculator">
    <h2>Calculator</h2>
    <form method="post">
        <input type="number" step="any" name="num1" placeholder="Enter First Number" required>
        
        <input type="number" step="any" name="num2" placeholder="Enter Second Number" required>
        
        <select name="operation" required>
            <option value="">-- Select Operation --</option>
            <option value="+">Addition (+)</option>
            <option value="-">Subtraction (-)</option>
            <option value="*">Multiplication (×)</option>
            <option value="/">Division (÷)</option>
        </select>
        
        <button type="submit" name="calculate">Calculate</button>
    </form>

    <?php
    if (isset($_POST['calculate'])) {
        $num1 = (float)$_POST['num1'];
        $num2 = (float)$_POST['num2'];
        $operation = $_POST['operation'];
        $result = "";

        switch ($operation) {
            case "+":
                $result = $num1 + $num2;
                break;
            case "-":
                $result = $num1 - $num2;
                break;
            case "*":
                $result = $num1 * $num2;
                break;
            case "/":
                if ($num2 != 0) {
                    $result = $num1 / $num2;
                } else {
                    $result = "Error: Division by zero!";
                }
                break;
            default:
                $result = "Invalid operation!";
        }

        echo "<div class='result'>Result: $result</div>";
    }
    ?>
</div>

</body>
</html> 