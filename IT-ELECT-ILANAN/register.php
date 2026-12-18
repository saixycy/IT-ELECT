<?php
include "connection.php";

$message = "";

if (isset($_POST["reg_btn"])) {
    $id_number      = trim($_POST["id_number"]);
    $name           = trim($_POST["name"]);
    $address        = trim($_POST["address"]);
    $age            = (int) $_POST["age"];
    $gender         = trim($_POST["gender"]);
    $contact_number = trim($_POST["contact_number"]);
    $username       = trim($_POST["username"]);
    $hashed_password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT 1 FROM users WHERE username = ? LIMIT 1");
    $check->bind_param("s", $username);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $message = "That username is already taken. Try another one.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO users (id_number, name, address, age, gender, contact_number, username, password)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssissss", $id_number, $name, $address, $age, $gender,
                          $contact_number, $username, $hashed_password);

        if ($stmt->execute()) {
            echo "<script>
                alert('Registration successful!');
                window.location.href = 'login.php';
            </script>";
            exit;
        }
        $message = "Registration failed. Please check your details and try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration</title>
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0; min-height: 100vh; padding: 20px 0;
    display: flex; align-items: center; justify-content: center;
    background:rgb(255, 0, 0); font-family: Arial, Helvetica, sans-serif;
  }
  .card {
    width: 460px; max-width: 92%; background: #fff; border-radius: 14px;
    padding: 40px 30px 36px; box-shadow: 0 2px 14px rgba(20,40,80,.08);
  }
  .logo { display: block; width: 60px; height: 60px; margin: 0 auto 18px; }
  h1 { text-align: center; color: #17375e; margin: 0 0 26px; font-size: 26px; }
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
  .error {
    background: #fdecec; color: #b3261e; border-radius: 6px;
    padding: 10px 12px; margin-bottom: 14px; font-size: 14px;
  }
  .switch { text-align: center; margin-top: 18px; font-size: 14px; color: #55627a; }
  .switch a { color: #2f6fed; text-decoration: none; font-weight: bold; }
</style>
</head>
<body>

<form class="card" method="POST" action="">
    <svg class="logo" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-label="Logo">
        <circle cx="30" cy="30" r="30" fill="#111"/>
        <circle cx="30" cy="22" r="12" fill="none" stroke="#fff" stroke-width="2"/>
        <circle cx="30" cy="19" r="4" fill="#fff"/>
        <path d="M22 29c1.5-4 14.5-4 16 0a11 11 0 0 1-16 0z" fill="#fff"/>
        <text x="30" y="47" text-anchor="middle" font-size="6" font-weight="bold"
              letter-spacing="1.5" fill="#fff" font-family="Arial">LOGIN</text>
    </svg>

    <h1>USER REGISTRATION</h1>

    <?php if ($message): ?>
        <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <input type="text"     name="id_number"      placeholder="Your ID number" required>
    <input type="text"     name="name"           placeholder="Name" required>
    <input type="text"     name="address"        placeholder="Address" required>
    <input type="number"   name="age"            placeholder="Age" required>
    <input type="text"     name="gender"         placeholder="Gender" required>
    <input type="text"     name="contact_number" placeholder="Contact Number" required>
    <input type="text"     name="username"       placeholder="Username" required>
    <input type="password" name="password"       placeholder="Password" required>

    <button type="submit" name="reg_btn">REGISTER</button>

    <div class="switch"><a href="login.php">Login here</a></div>
</form>

</body>
</html>