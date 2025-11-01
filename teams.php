

<?php
include "db_connect.php";

$sql = "SELECT * FROM TEAMS";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teams</title>
    <style>
        table { width: 70%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background: #2c3e50; color: white; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Teams List</h2>
    <table>
        <tr>
            <th>Team ID</th>
            <th>Team Name</th>
            <th>Coach Name</th>
            <th>Home Ground</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['TEAM_ID']; ?></td>
            <td><?php echo $row['TEAM_NAME.html']; ?></td>
            <td><?php echo $row['COACH_NAME']; ?></td>
            <td><?php echo $row['HOME_GROUND']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>


        <!--      2nd part        -->
       <?php
include "db_connect.php";

// Delete Function
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM TEAMS WHERE TEAM_ID=$id");
    header("Location: teams.php");
    exit;
}

$result = $conn->query("SELECT * FROM TEAMS");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teams Management</title>
    <style>
        table { width: 80%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background: #2c3e50; color: white; }
        h2 { text-align: center; }
        a.btn { padding: 6px 10px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
        a.btn:hover { background: #2980b9; }
        .actions a { margin: 0 5px; }
    </style>
</head>
<body>
    <h2>Teams Management</h2>
    <div style="text-align:center; margin-bottom: 15px;">
        <a href="teams_add.php" class="btn">+ Add New Team</a>
    </div>
    <table>
        <tr>
            <th>Team ID</th>
            <th>Team Name</th>
            <th>Coach Name</th>
            <th>Home Ground</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['TEAM_ID'] ?></td>
            <td><?= $row['TEAM_NAME'] ?></td>
            <td><?= $row['COACH_NAME'] ?></td>
            <td><?= $row['HOME_GROUND'] ?></td>
           
           
            <td class="actions">
                <a href="teams_edit.php?id=<?= $row['TEAM_ID'] ?>" class="btn">Edit</a>
                <a href="teams.php?delete=<?= $row['TEAM_ID'] ?>" class="btn" style="background:#e74c3c;">Delete</a>
            </td> 
        </tr>
        <?php } ?>
    </table>
</body>
</html>   
