<?php
require "admin_auth.php";

$class_id = intval($_GET['class_id']);

$stmt = $conn->prepare("SELECT * FROM programs WHERE class_id=?");
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Programs</title>

    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">

</head>

<body>

    <div class="container">

        <div class="topbar">
            <h2>Programs</h2>
            <a class="btn" href="admin_classes.php">⬅ Back</a>
        </div>

        <?php while ($row = $result->fetch_assoc()) { ?>

            <!-- When linking to courses page, include both program_id and class_id -->
            <a href="admin_courses.php?program_id=<?php echo $row['id']; ?>&class_id=<?php echo $class_id; ?>" class="card">
                <?php echo $row['name']; ?> ($<?php echo $row['price']; ?>)
            </a>

        <?php } ?>

    </div>

</body>

</html>