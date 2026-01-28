<?php
require 'db.php';
require 'session.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome</h2>
<p>Email: <?= htmlspecialchars($user['email']) ?></p>

<form method="POST" action="logout.php">
    <button type="submit">Logout</button>
</form>

</body>
</html>
