<?php
$conn = new mysqli("localhost", "root", "", "ghiras_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =========================
   ADD NEW COURSE
========================= */
if (isset($_POST['add_course'])) {

    $program_id = $_POST['program_id'];
    $day = $_POST['day'];
    $time = $_POST['time'];
    $max_students = $_POST['max_students'];
    $whatsapp = $_POST['whatsapp_group_link'];
    $is_available = $_POST['is_available'];

    $sql = "INSERT INTO courses 
            (program_id, day, time, max_students, whatsapp_group_link, is_available)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issisi", $program_id, $day, $time, $max_students, $whatsapp, $is_available);

    if ($stmt->execute()) {
        echo "<script>alert('Course added successfully'); window.location.href='admin_courses.php';</script>";
    } else {
        echo "<script>alert('Error adding course');</script>";
    }

    $stmt->close();
}

/* =========================
   DELETE COURSE (OPTIONAL)
========================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $conn->query("DELETE FROM courses WHERE id = $id");

    header("Location: admin.courses.php");
    exit;
}
?><?php
require "admin_auth.php";

$program_id = intval($_GET['program_id']);
$class_id = intval($_GET['class_id']); // for back button

if (isset($_POST['update_course'])) {

    // 1. ENABLE SAFE ERROR HANDLING
    try {

        // 2. GET VALUES SAFELY
        $id = intval($_POST['course_id']);
        $max_students = intval($_POST['max_students']);
        $is_available = intval($_POST['is_available']);

        $link = $_POST['whatsapp_group_link'] ?? '';
        $day = $_POST['day'] ?? '';
        $time = $_POST['time'] ?? '';

        // 3. PREPARE QUERY
        $stmt = $conn->prepare("
            UPDATE courses 
            SET 
                day = ?,
                time = ?,
                max_students = ?,
                is_available = ?,
                whatsapp_group_link = ?
            WHERE id = ?
        ");

        // 4. IMPORTANT: NO SPACES HERE (THIS WAS YOUR ERROR)
        $stmt->bind_param(
            "ssiisi",
            $day,
            $time,
            $max_students,
            $is_available,
            $link,
            $id
        );

        // 5. EXECUTE
        $stmt->execute();
        $stmt->close();

        // 6. REDIRECT BACK (IMPORTANT)
        header("Location: admin_courses.php?program_id=" . $_GET['program_id'] . "&class_id=" . $_GET['class_id']);
        exit();

    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage();
    }
}

$stmt = $conn->prepare("SELECT * FROM courses WHERE program_id=?");
$stmt->bind_param("i", $program_id);
$stmt->execute();
$courses = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Courses</title>

    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* Container & topbar already handled by admin_style.css */

        /* Modern table */
        .courses-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 15px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .courses-table th {
            background: #2f5d50;
            color: #fff;
            padding: 12px;
            text-align: left;
        }

        .courses-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .courses-table tr:hover {
            background: #faf7f1;
        }

        input,
        select {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            width: 100%;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #3d7a6b;
        }

        button {
            background: linear-gradient(135deg, #2f5d50, #3d7a6b);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        /* Inline form */
        form.inline {
            display: flex;
            gap: 6px;
            align-items: center;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="topbar">
            <h2>Courses</h2>
            <a class="btn" href="admin_programs.php?class_id=<?php echo $class_id ?>">⬅ Back</a>
        </div>

</form>

        <table class="courses-table">
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Max Students</th>
                <th>Current Students</th>
                <th>Availability</th>
                <th>WhatsApp</th>
                <th>Students</th>
                <th>Update</th>
            </tr>

            <?php while ($course = $courses->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $course['day']; ?></td>
                    <td><?php echo $course['time']; ?></td>
                    <td>
                        <form method="POST" class="inline">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                             <input type="text" name="day" value="<?php echo $course['day']; ?>" required>
        <input type="text" name="time" value="<?php echo $course['time']; ?>" required>
                            <input type="number" name="max_students" value="<?php echo $course['max_students']; ?>" required>
                    </td>
                    <td><?php echo $course['current_students']; ?></td>
                    <td>
                        <select name="is_available">
                            <option value="1" <?php echo $course['is_available'] ? 'selected' : ''; ?>>Available</option>
                            <option value="0" <?php echo !$course['is_available'] ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="whatsapp_group_link" value="<?php echo $course['whatsapp_group_link']; ?>">
                    </td>
                    <td>
                        <!-- When linking to students page, include course_id, program_id, and class_id -->
                        <a href="admin_students.php?course_id=<?php echo $course['id']; ?>&program_id=<?php echo $program_id; ?>&class_id=<?php echo $class_id; ?>">View</a>
                    </td>
                    <td>
                        <button name="update_course">Update</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <br><br>
        <div style="max-width:900px; margin:30px auto; background:white; border-radius:20px; padding:30px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">

    <h2 style="text-align:center; color:#8b7355; margin-bottom:25px;">
        ➕ Add New Course
    </h2>

    <form method="POST">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            <!-- Program ID -->
            <div>
                <label style="font-weight:600; color:#6b4f3a;">Program ID</label>
                <input type="number" name="program_id" required
                    style="width:100%; padding:12px; border:1px solid #e0d3c2; border-radius:10px;">
            </div>

            <!-- Day -->
            <div>
                <label style="font-weight:600; color:#6b4f3a;">Day</label>
                <select name="day" required
                    style="width:100%; padding:12px; border:1px solid #e0d3c2; border-radius:10px;">
                    <option>Monday</option>
                    <option>Tuesday</option>
                    <option>Wednesday</option>
                    <option>Thursday</option>
                    <option>Friday</option>
                    <option>Saturday</option>
                    <option>Sunday</option>
                </select>
            </div>

            <!-- Time -->
            <div>
                <label style="font-weight:600; color:#6b4f3a;">Time</label>
                <input type="time" name="time" required
                    style="width:100%; padding:12px; border:1px solid #e0d3c2; border-radius:10px;">
            </div>

            <!-- Max Students -->
            <div>
                <label style="font-weight:600; color:#6b4f3a;">Max Students</label>
                <input type="number" name="max_students" value="10" required
                    style="width:100%; padding:12px; border:1px solid #e0d3c2; border-radius:10px;">
            </div>

            <!-- WhatsApp -->
            <div style="grid-column: span 2;">
                <label style="font-weight:600; color:#6b4f3a;">WhatsApp Group Link</label>
                <input type="text" name="whatsapp_group_link"
                    style="width:100%; padding:12px; border:1px solid #e0d3c2; border-radius:10px;">
            </div>

            <!-- Availability -->
            <div style="grid-column: span 2;">
                <label style="font-weight:600; color:#6b4f3a;">Availability</label>
                <select name="is_available"
                    style="width:100%; padding:12px; border:1px solid #e0d3c2; border-radius:10px;">
                    <option value="1">🟢 Open</option>
                    <option value="0">🔴 Closed</option>
                </select>
            </div>

        </div>

        <button type="submit" name="add_course"
            style="margin-top:25px; width:100%; padding:14px; background:linear-gradient(135deg,#8b7355,#6b4f3a); color:white; border:none; border-radius:50px; font-size:1.1em; cursor:pointer;">
            ➕ Add Course
        </button>

    </form>
</div>

    </div>
</body>

</html>