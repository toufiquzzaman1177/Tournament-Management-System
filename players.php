<?php
include "db_connect.php";

$sql = "SELECT * FROM PLAYERS";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Players</title>
    <style>
        table { width: 70%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background: #2c3e50; color: white; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Players List</h2>
    <table>
        <tr>
            <th>Player ID</th>
            <th>Name</th>
            <th>Position</th>
            <th>Team ID</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['PLY_ID']; ?></td>
            <td><?php echo $row['PLY_NAME']; ?></td>
            <td><?php echo $row['POSITION']; ?></td>
            <td><?php echo $row['TEAM_ID']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
