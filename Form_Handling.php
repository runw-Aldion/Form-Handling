<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Exercise with Forms</title>
</head>
<body>
    <h1>PHP Exercises in Form Handling</h1>

    <!-- 1. Introduce Yourself -->
    <h2>1. Introduce Yourself</h2>
    <form method="post">
        Name: <input type="text" name="name"><br>
        Age: <input type="number" name="age"><br>
        Favorite Color: <input type="text" name="color"><br>
        <input type="submit" name="intro_submit" value="Submit">
    </form>
    <?php
    if (isset($_POST['intro_submit'])) {
        $name = $_POST['name'];
        $age = $_POST['age'];
        $color = $_POST['color'];
        echo "<p>My name is $name, I'm $age years old, and my favorite color is $color.</p>";
    }
    ?>

    <!-- 2. Simple Math -->
    <h2>2. Simple Math</h2>
    <form method="post">
        A: <input type="number" name="a"><br>
        B: <input type="number" name="b"><br>
        <input type="submit" name="math_submit" value="Calculate">
    </form>
    <?php
    if (isset($_POST['math_submit'])) {
        $a = $_POST['a'];
        $b = $_POST['b'];
        echo "Sum: " . ($a + $b) . "<br>";
        echo "Difference: " . ($a - $b) . "<br>";
        echo "Product: " . ($a * $b) . "<br>";
        echo "Quotient: " . ($b != 0 ? $a / $b : "Undefined (division by zero)") . "<br>";
    }
    ?>

    <!-- 3. Area and Perimeter -->
    <h2>3. Area and Perimeter of a Rectangle</h2>
    <form method="post">
        Length: <input type="number" name="length"><br>
        Width: <input type="number" name="width"><br>
        <input type="submit" name="rect_submit" value="Calculate">
    </form>
    <?php
    if (isset($_POST['rect_submit'])) {
        $length = $_POST['length'];
        $width = $_POST['width'];
        $area = $length * $width;
        $perimeter = 2 * ($length + $width);
        echo "Area: $area<br>Perimeter: $perimeter<br>";
    }
    ?>

    <!-- 4. Temperature Converter -->
    <h2>4. Celsius to Fahrenheit</h2>
    <form method="post">
        Celsius: <input type="number" name="celsius"><br>
        <input type="submit" name="temp_submit" value="Convert">
    </form>
    <?php
    if (isset($_POST['temp_submit'])) {
        $c = $_POST['celsius'];
        $f = ($c * 9/5) + 32;
        echo "$c °C is equal to $f °F<br>";
    }
    ?>

    <!-- 5. Swapping Variables -->
    <h2>5. Swapping Variables</h2>
    <form method="post">
        X: <input type="number" name="x"><br>
        Y: <input type="number" name="y"><br>
        <input type="submit" name="swap_submit" value="Swap">
    </form>
    <?php
    if (isset($_POST['swap_submit'])) {
        $x = $_POST['x'];
        $y = $_POST['y'];
        $temp = $x;
        $x = $y;
        $y = $temp;
        echo "After swapping: x = $x, y = $y<br>";
    }
    ?>

    <!-- 6. Salary Calculator -->
    <h2>6. Salary Calculator</h2>
    <form method="post">
        Basic Salary: <input type="number" name="basic"><br>
        Allowance: <input type="number" name="allowance"><br>
        Deduction: <input type="number" name="deduction"><br>
        <input type="submit" name="salary_submit" value="Calculate">
    </form>
    <?php
    if (isset($_POST['salary_submit'])) {
        $net = $_POST['basic'] + $_POST['allowance'] - $_POST['deduction'];
        echo "Net Salary: ₱$net<br>";
    }
    ?>

    <!-- 7. BMI Calculator -->
    <h2>7. BMI Calculator</h2>
    <form method="post">
        Weight (kg): <input type="number" name="weight" step="0.01"><br>
        Height (m): <input type="number" name="height" step="0.01"><br>
        <input type="submit" name="bmi_submit" value="Calculate">
    </form>
    <?php
    if (isset($_POST['bmi_submit'])) {
        $w = $_POST['weight'];
        $h = $_POST['height'];
        if ($h > 0) {
            $bmi = $w / ($h * $h);
            echo "BMI: " . number_format($bmi, 2) . "<br>";
        } else {
            echo "Height must be greater than 0.";
        }
    }
    ?>

    <!-- 8. String Manipulation -->
    <h2>8. String Manipulation</h2>
    <form method="post">
        Enter a Sentence: <input type="text" name="sentence"><br>
        <input type="submit" name="string_submit" value="Analyze">
    </form>
    <?php
    if (isset($_POST['string_submit'])) {
        $s = $_POST['sentence'];
        echo "Characters: " . strlen($s) . "<br>";
        echo "Words: " . str_word_count($s) . "<br>";
        echo "Uppercase: " . strtoupper($s) . "<br>";
        echo "Lowercase: " . strtolower($s) . "<br>";
    }
    ?>

    <!-- 9. Bank Account Simulation -->
    <h2>9. Bank Account Simulation</h2>
    <form method="post">
        Starting Balance: <input type="number" name="balance"><br>
        Deposit: <input type="number" name="deposit"><br>
        Withdraw: <input type="number" name="withdraw"><br>
        <input type="submit" name="bank_submit" value="Calculate">
    </form>
    <?php
    if (isset($_POST['bank_submit'])) {
        $balance = $_POST['balance'] + $_POST['deposit'] - $_POST['withdraw'];
        echo "Current Balance: ₱" . number_format($balance, 2) . "<br>";
    }
    ?>

    <!-- 10. Grading System -->
    <h2>10. Grading System</h2>
    <form method="post">
        Math: <input type="number" name="math"><br>
        English: <input type="number" name="english"><br>
        Science: <input type="number" name="science"><br>
        <input type="submit" name="grade_submit" value="Compute Grade">
    </form>
    <?php
    if (isset($_POST['grade_submit'])) {
        $avg = ($_POST['math'] + $_POST['english'] + $_POST['science']) / 3;
        if ($avg >= 90) $grade = "A";
        elseif ($avg >= 80) $grade = "B";
        elseif ($avg >= 70) $grade = "C";
        elseif ($avg >= 60) $grade = "D";
        else $grade = "F";
        echo "Average: " . number_format($avg, 2) . "<br>Grade: $grade<br>";
    }
    ?>

    <!-- 11. Currency Converter -->
    <h2>11. Currency Converter (from PHP)</h2>
    <form method="post">
        Amount in PHP: <input type="number" name="php_amount"><br>
        <input type="submit" name="currency_submit" value="Convert">
    </form>
    <?php
    if (isset($_POST['currency_submit'])) {
        $php = $_POST['php_amount'];
        echo "$php PHP is:<br>";
        echo number_format($php * 0.018, 2) . " USD<br>";
        echo number_format($php * 0.017, 2) . " EUR<br>";
        echo number_format($php * 2.4, 2) . " JPY<br>";
    }
    ?>

    <!-- 12. Travel Cost Estimator -->
    <h2>12. Travel Cost Estimator</h2>
    <form method="post">
        Distance (km): <input type="number" name="distance"><br>
        Fuel Efficiency (km/l): <input type="number" name="kmpl"><br>
        Fuel Price (per liter): <input type="number" name="price"><br>
        <input type="submit" name="travel_submit" value="Estimate Cost">
    </form>
    <?php
    if (isset($_POST['travel_submit'])) {
        $distance = $_POST['distance'];
        $kmpl = $_POST['kmpl'];
        $price = $_POST['price'];

        if ($kmpl > 0) {
            $cost = ($distance / $kmpl) * $price;
            echo "Estimated Travel Cost: ₱" . number_format($cost, 2) . "<br>";
        } else {
            echo "Fuel efficiency must be greater than 0.";
        }
    }
    ?>

</body>
</html>