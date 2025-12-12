<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="calculator.php" method="get">
        <input type="number" name="number1" step="any">
        <input type="number" name="number2" step="any">
        <input type="text" name="operator">
        <button type="submit">Calculate</button>
    </form>

    <?php 


        if(isset($_GET["number1"]) && isset($_GET["number2"]) && isset($_GET["operator"])) {
            $num1 = floatval($_GET["number1"]);
            $num2 = floatval($_GET["number2"]);
            $op = $_GET["operator"];

            if ($op === "+") {
                $result = $num1 + $num2;
            } elseif ($op === "-") {
                $result = $num1 - $num2;
            } elseif ($op === "*") {
                $result = $num1 * $num2;
            } elseif ($op === "/") {
                // Evitar división por cero
                if ($num2 == 0) {
                    $result = "Error: division by zero";
            } else {
                $result = $num1 / $num2;
            }
            } else {
                $result = "Invalid operator";
            }
    }
        
    ?>

    <?php
if (isset($result)) {
    echo "<h2>Result: $result</h2>";
}
?>
</body>
</html>