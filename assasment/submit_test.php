<?php
session_start();

if (!isset($_SESSION['questions'])) {
    header("Location: index.php");
    exit;
}

$answer = $_POST['answer'];
$current = $_SESSION['current'];
$questions = $_SESSION['questions'];

if ($answer == $questions[$current]['correctAnswer']) {
    $_SESSION['score']++;
}

$_SESSION['current']++;

if ($_SESSION['current'] >= count($questions)) {
    header("Location: result.php");
} else {
    header("Location: test.php");
}
?>
