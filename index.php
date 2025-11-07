<?php 
 include 'database.php';
?>

<?php
    if(isset($_POST['add'])){
        $task = $_POST['task'];
        if(!empty($task)){
            $sql = "INSERT INTO tasks(task) VALUES('$task')";
            mysqli_query($conn, $sql);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📋 Mini-TODO-List App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2> Welcome to My Mini-TODO-List App !</h2>

    <form method="POST" action="">
        <input type="text" name="task" placeholder="Enter your task...">
        <button type="submit" name="add">Add Task</button>
    </form>

    <table>
        <tr>
            <th>No.</th>
            <th>Task</th>
        </tr>

        <?php
            $tasks = mysqli_query($conn, "SELECT * FROM tasks");
            $i = 1;
            while($row = mysqli_fetch_array($tasks)) { ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['task']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
