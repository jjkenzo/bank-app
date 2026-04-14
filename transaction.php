<?php
session_start();

if (isset($_POST['type'])) {
    $amount = floatval($_POST['amount']);
    
    if ($_POST['type'] == 'deposit') {
        $_SESSION['balance'] += $amount;
    } elseif ($_POST['type'] == 'withdraw') {
        if ($amount <= $_SESSION['balance']) {
            $_SESSION['balance'] -= $amount;
        } else {
            echo "<script>alert('Not enough money');</script>";
        }
    }
}
header("Location: index.php");
?>