<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Dashboard</title>
    <style>
        body { font-family: sans-serif; text-align: center; background: #f0f2f5; }
        .container { background: white; display: inline-block; padding: 30px; margin-top: 50px; border-radius: 10px; }
        .balance { font-size: 32px; color: #28a745; margin: 20px 0; }
        input { padding: 10px; margin-right: 5px; }
        .btn { padding: 10px 20px; cursor: pointer; border: none; color: white; margin: 5px; }
        .dep { background: #28a745; }
        .wit { background: #dc3545; }
        .out { background: #6c757d; display: block; margin: 20px auto; width: 100px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hello, <?php echo $_SESSION['username']; ?></h1>
        <div class="balance">$<?php echo number_format($_SESSION['balance'], 2); ?></div>

        <form action="transaction.php" method="POST">
            <input type="number" name="amount" step="0.01" placeholder="Enter amount" required>
            <button type="submit" name="type" value="deposit" class="btn dep">Deposit</button>
            <button type="submit" name="type" value="withdraw" class="btn wit">Withdraw</button>
        </form>

        <a href="logout.php" class="btn out">Sign Out</a>
    </div>
</body>
</html>