<?php
header('Content-Type: application/json');

$host     = "localhost";
$user     = "root";
$password = "";
$database = "ghiras_db";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit();
}

// --------------------
// GET FORM DATA
// --------------------
$fullName     = $_POST['fullName']  ?? '';
$lastName     = $_POST['lastName']  ?? '';
$name         = trim($fullName . ' ' . $lastName);
$email        = $_POST['email']     ?? '';
$phone        = $_POST['phone']     ?? '';
$course_id    = intval($_POST['preferredDay'] ?? 0);
$price        = floatval($_POST['price']      ?? 0);
// FIXED
$billing_plan = in_array($_POST['billing_plan'] ?? '', ['monthly','3month','6month']) ? $_POST['billing_plan'] : 'monthly';

// --------------------
// FILE UPLOAD
// --------------------
$uploadDir      = "uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
$paymentProofPath = null;

$conn->begin_transaction();

try {

    // 1. FILE UPLOAD
    if (isset($_FILES['paymentProof']) && $_FILES['paymentProof']['error'] === 0) {
        $fileTmp      = $_FILES['paymentProof']['tmp_name'];
        $originalName = basename($_FILES['paymentProof']['name']);
        $fileExt      = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed      = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

        if (!in_array($fileExt, $allowed)) throw new Exception("Invalid file type");

        $newFileName = uniqid("proof_", true) . "." . $fileExt;
        $filePath    = $uploadDir . $newFileName;

        if (!move_uploaded_file($fileTmp, $filePath)) throw new Exception("File upload failed");
        $paymentProofPath = $filePath;
    }

    // 2. INSERT STUDENT
    $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);
    $stmt->execute();
    $student_id = $stmt->insert_id;
    $stmt->close();

    // 3. INSERT ENROLLMENT
    $stmt = $conn->prepare("
        INSERT INTO enrollments (student_id, course_id, payment_proof, amount, plan, paid_status)
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param("iisds", $student_id, $course_id, $paymentProofPath, $price, $billing_plan);
    $stmt->execute();
    $stmt->close();

    // 4. UPDATE COURSE
    $stmt = $conn->prepare("
        UPDATE courses
        SET current_students = current_students + 1,
            is_available = IF(current_students + 1 >= max_students, 0, 1)
        WHERE id = ?
    ");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $stmt->close();

    // 5. GET COURSE INFO
    $stmt = $conn->prepare("SELECT day, time, whatsapp_group_link FROM courses WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $courseRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $conn->commit();

    // Return JSON success
    echo json_encode([
        'status'   => 'success',
        'name'     => $name,
        'email'    => $email,
        'day'      => $courseRow['day']  ?? '',
        'time'     => $courseRow['time'] ?? '',
        'whatsapp' => $courseRow['whatsapp_group_link'] ?? '',
        'plan'     => $billing_plan,
        'price'    => $price,
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>