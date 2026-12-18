<?php
session_start();
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User';
$current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: #f4f6fb;
            color: #1f2937;
        }

        /* Navbar */
        .navbar {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 32px;
            height: 64px;
            background: #111827;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
            position: sticky;
            top: 0;
        }

        .brand {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            margin-right: 32px;
            letter-spacing: 0.5px;
        }

        .navbar a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }

        .navbar a:hover {
            background: #1f2937;
            color: #fff;
        }

        .navbar a.active {
            background: #3b82f6;
            color: #fff;
        }

        .navbar .logout {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
        }

        .navbar .logout:hover {
            background: #dc2626;
        }

        /* Content */
        .content {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: #fff;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            border-left: 6px solid #3b82f6;
        }

        .card h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        .card p {
            margin: 0;
            color: #4b5563;
        }

        .success {
            display: inline-block;
            margin-bottom: 16px;
            padding: 6px 14px;
            background: #dcfce7;
            color: #166534;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        /* Mobile */
        @media (max-width: 700px) {
            .navbar {
                flex-wrap: wrap;
                height: auto;
                padding: 12px 16px;
            }
            .brand { width: 100%; margin: 0 0 8px; }
            .navbar .logout { margin-left: 0; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <span class="brand">Dashboard</span>
        <a href="dashboard.php" class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">Home</a>
        <a href="items.php"     class="<?= $current === 'items.php' ? 'active' : '' ?>">Items</a>
        <a href="borrow.php"    class="<?= $current === 'borrow.php' ? 'active' : '' ?>">Borrow</a>
        <a href="return.php"    class="<?= $current === 'return.php' ? 'active' : '' ?>">Return</a>
        <a href="reports.php"   class="<?= $current === 'reports.php' ? 'active' : '' ?>">Reports</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>

    <main class="content">
        <div class="card">
            <span class="success">✔ Logged in successfully</span>
            <h1>Welcome, <?= $username ?>!</h1>
            <p>Your credentials have been verified. Use the menu above to get started.</p>
        </div>
    </main>

</body>
</html>