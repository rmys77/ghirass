<?php
// success.php
session_start();

// You can pass user info via GET or POST if needed
$name = isset($_GET['name']) ? $_GET['name'] : 'Student';
$day = isset($_GET['day']) ? $_GET['day'] : '--';
$whatsappLink = isset($_GET['whatsapp']) ? $_GET['whatsapp'] : '#';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Successful</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="/Style/CSS/responsive.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f0e8;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.modal {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    text-align:center;
    max-width: 400px;
}
.modal h2 {
    color: #8b7355;
    margin-bottom: 20px;
}
.modal p {
    color: #6b6b6b;
    margin-bottom: 30px;
}
.whatsapp-btn {
    display:inline-block;
    background: linear-gradient(135deg, #25D366, #128C7E);
    color:white;
    padding:15px 25px;
    border-radius: 50px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}
.whatsapp-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(37, 211, 102, 0.3);
}
</style>
</head>
<body>

<div class="modal">
    <i class="fas fa-check-circle" style="font-size: 50px; color: #4CAF50;"></i>
    <h2>Congrats, Payment Successful! 🎉</h2>
    <p>Hello <strong><?php echo htmlspecialchars($name); ?></strong>, your enrollment is confirmed.<br>
       Your class day: <strong><?php echo htmlspecialchars($day); ?></strong></p>
    <a href="<?php echo htmlspecialchars($whatsappLink); ?>" class="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i> Join Your Study Group
    </a>
</div>

</body>
</html>