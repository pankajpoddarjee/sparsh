<?php
session_start();

if (!isset($_SESSION['questions'])) {
    header("Location: index.php");
    exit;
}

$questions = $_SESSION['questions'];
$current = $_SESSION['current'];
$total = count($questions);

if ($current >= $total) {
    header("Location: submit_test.php");
    exit;
}

$q = $questions[$current];
?>

<!DOCTYPE html>
<html>
<head>
<title>Test</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h3>Question <?= $current + 1 ?> of <?= $total ?></h3>
    <p><?= $q['question'] ?></p>

    <form action="submit_test.php" method="POST">

        <?php foreach ($q['options'] as $option): ?>
            <label><input type="radio" name="answer" value="<?= $option ?>" required> <?= $option ?></label><br>
        <?php endforeach; ?>

        <br>
        <button type="submit">Next</button>
    </form>
</div>

</body>
</html>
