<?php
session_start();

$score = $_SESSION['score'];
$total = count($_SESSION['questions']);

?>

<!DOCTYPE html>
<html>
<head>
<title>Result</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <h2>Your Score: <?= $score ?> / <?= $total ?></h2>

    <?php if ($score >= ($total * 0.6)): ?>
        <h3>Congratulations! You passed!</h3>
        <p>Please upload your resume:</p>

        <form action="upload_resume.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
            <button type="submit">Upload Resume</button>
        </form>

    <?php else: ?>
        <h3>Unfortunately, you did not qualify.</h3>
        <p>Please try again later.</p>
    <?php endif; ?>

</div>

</body>
</html>
