<?php
include "db_connect.php";

$sql = "SELECT M.MATCH_ID, M.MATCH_DATE, M.GROUND, 
               T1.TEAM_NAME AS HOME_TEAM, 
               T2.TEAM_NAME AS AWAY_TEAM, 
               S.HOME_SCORE, S.AWAY_SCORE, T3.TEAM_NAME AS WIN_TEAM
        FROM MATCHES M
        JOIN TEAMS T1 ON M.HOME_TEAM_ID = T1.TEAM_ID
        JOIN TEAMS T2 ON M.AWAY_TEAM_ID = T2.TEAM_ID
        JOIN SCORE S ON M.MATCH_ID = S.MATCH_ID
        JOIN TEAMS T3 ON S.WIN_TEAM = T3.TEAM_ID";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Matches & Scores</title>
    <style>
        table { width: 90%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background: #2c3e50; color: white; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Matches & Scores</h2>
    <table>
        <tr>
            <th>Match ID</th>
            <th>Date</th>
            <th>Ground</th>
            <th>Home Team</th>
            <th>Away Team</th>
            <th>Home Score</th>
            <th>Away Score</th>
            <th>Winner</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['MATCH_ID']; ?></td>
            <td><?php echo $row['MATCH_DATE']; ?></td>
            <td><?php echo $row['GROUND']; ?></td>
            <td><?php echo $row['HOME_TEAM']; ?></td>
            <td><?php echo $row['AWAY_TEAM']; ?></td>
            <td><?php echo $row['HOME_SCORE']; ?></td>
            <td><?php echo $row['AWAY_SCORE']; ?></td>
            <td><?php echo $row['WIN_TEAM']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
