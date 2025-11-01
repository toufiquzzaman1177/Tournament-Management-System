<?php include "db_connect.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sports Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f8f9fa;
            color: #333;
        }
        header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        nav {
            background: #34495e;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        iframe {
            width: 100%;
            height: 80vh;
            border: none;
        }
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Sports Management System</h1>
    </header>
    <nav>
        <a href="teams.php" target="contentFrame">Teams</a>
        <a href="players.php" target="contentFrame">Players</a>
        <a href="matches.php" target="contentFrame">Matches & Scores</a>
    </nav>

    <!-- Content load হবে এখানে -->
    <iframe name="contentFrame"></iframe>

    <footer>
        <p>© 2025 Sports Management System</p>
    </footer>
</body>
</html>
