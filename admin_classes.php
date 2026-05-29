<?php 
require "admin_auth.php"; 

$result = $conn->query("SELECT * FROM classes"); 
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Classes</title>

<link rel="stylesheet" href="admin_style.css">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">

<style>
/* Only include card/container styles if you want inline CSS or use your admin_style.css */
</style>

</head>
<body>

<div class="container">

    <div class="topbar">
        <h2>Classes</h2>
        <a class="btn" href="logout.php">Logout</a>
    </div>

    <?php while($row = $result->fetch_assoc()){ ?>
    
    <!-- Make the whole card clickable by wrapping the card in <a> -->
    <a href="admin_programs.php?class_id=<?php echo $row['id']; ?>" class="card">
        <?php echo $row['name']; ?>
    </a>

    <?php } ?>

</div>

</body>
</html>