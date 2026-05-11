<?php

session_start();

// 🔒 zaštita (ako nisi ulogovana)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

?>

<h1>Dashboard</h1>

<p>Dobrodošao, <?php echo $_SESSION['username']; ?></p>
<p>Role: <?php echo $_SESSION['role']; ?></p>

<br>

<a href="logout.php">Logout</a>