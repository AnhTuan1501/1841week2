<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    include 'templates/form.html.php';
} else {
    $val1 = isset($_POST['val1']) ? (float)$_POST['val1'] : 0;
    $val2 = isset($_POST['val2']) ? (float)$_POST['val2'] : 0;
    $calc = $_POST['calc'] ?? 'add';

    switch ($calc) {
        case "add": $result = $val1 + $val2; break;
        case "sub": $result = $val1 - $val2; break;
        case "mul": $result = $val1 * $val2; break;
        case 'div':
        if ($val2 == 0.0) {
            $error = 'Cannot divide by zero.';
        } else {
            $result = $val1 / $val2;
        }
        break;
    }

  $output = "Calculation result: " . $result;

    include 'templates/result.html.php';
}
?>