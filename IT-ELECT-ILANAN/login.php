<?php
session_start();
require "connection.php";

if (isset($_SESSION["username"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $ok = false;
    if ($user) {
        $stored = $user["password"];
        $ok = password_verify($password, $stored) || hash_equals($stored, $password);
    }

    if ($ok) {
        session_regenerate_id(true);
        $_SESSION["username"] = $user["username"];
        $_SESSION["name"]     = $user["name"] ?? $user["username"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Incorrect username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>User Login</title>
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background:rgb(255, 0, 0); font-family: Arial, Helvetica, sans-serif;
  }
  .card {
    width: 460px; max-width: 92%; background: #fff; border-radius: 14px;
    padding: 40px 30px 36px; box-shadow: 0 2px 14px rgba(20,40,80,.08);
  }
  .badge {
    width: 60px; height: 60px; border-radius: 50%; background: #111; color: #fff;
    margin: 0 auto 18px; display: flex; align-items: center; justify-content: center;
    font-size: 8px; letter-spacing: 1.5px; font-weight: bold;
  }
  h2 { text-align: center; color: #17375e; margin: 0 0 26px; font-size: 26px; }
  input {
    width: 100%; padding: 13px 12px; margin-bottom: 14px; font-size: 16px;
    border: 1px solid #cfd8e6; border-radius: 6px; outline: none;
  }
  input:focus { border-color: #2f6fed; }
  button {
    width: 100%; padding: 13px; border: 0; border-radius: 6px; cursor: pointer;
    background: #2f6fed; color: #fff; font-size: 16px; font-weight: bold;
  }
  button:hover { background: #1f5bd6; }
  button.secondary {
    margin-top: 12px; background: #fff; color: #2f6fed; border: 2px solid #2f6fed;
  }
  button.secondary:hover { background: #eef3fe; }
  .error {
    background: #fdecec; color: #b3261e; border-radius: 6px;
    padding: 10px 12px; margin-bottom: 14px; font-size: 14px;
  }
  .switch { text-align: center; margin-top: 18px; font-size: 14px; color: #55627a; }
  .switch a { color: #2f6fed; text-decoration: none; font-weight: bold; }
</style>
</head>
<body>
  <form class="card" method="POST" action="login.php">
    <div class="badge">LOGIN</div>
    <h2>USER LOGIN</h2>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <input type="text" name="username" placeholder="Username" required
           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autofocus>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">LOGIN</button>

    <button type="button" class="secondary" onclick="window.location.href='register.php';">REGISTER</button>
  </form>
</body>
</html>