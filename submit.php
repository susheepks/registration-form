<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="form-wrapper">
        <div class="form-container">
            <h2>Registration Successful</h2>

            <p><strong>Name:</strong> <?php echo htmlspecialchars($_POST['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_POST['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($_POST['phone']); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($_POST['gender']); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($_POST['course']); ?></p>
            <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($_POST['address'])); ?></p>

            <a href="index.html">
                <button style="margin-top: 25px;">Back to Form</button>
            </a>
        </div>
    </div>
</body>
</html>
