<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    include 'templates/form.html.php';
} else {
    $val1 = $_POST['val1'] ?? null;
    $val2 = $_POST['val2'] ?? null;
    $calc = $_POST['calc'] ?? 'add';

    if (!is_numeric($val1) || !is_numeric($val2)) {
        $error = "Please enter numbers only.";
        include 'templates/error.html.php';
    } else {
        $val1 = (float)$val1;
        $val2 = (float)$val2;

        switch ($calc) {
            case "add": $result = $val1 + $val2; break;
            case "sub": $result = $val1 - $val2; break;
            case "mul": $result = $val1 * $val2; break;
            case "div":
                if ($val2 == 0) {
                    $error = "Cannot divide by zero.";
                    include 'templates/error.html.php';
                    exit;
                }
                $result = $val1 / $val2; 
                break;
        }

        $output = "Calculation result: " . $result;
        include 'templates/result.html.php';
    }
}
?>
