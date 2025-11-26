<?php
session_start();

if (!isset($_POST['languages'])) {
    die("Select at least one language!");
}

$languages = $_POST['languages'];
$_SESSION['languages'] = $languages;

// Load questions
$data = json_decode(file_get_contents("data/questions.json"), true);

$selectedQuestions = [];

foreach ($languages as $lang) {
    if (isset($data[$lang])) {
        // Pick first 5 questions from each language
        $selectedQuestions = array_merge($selectedQuestions, array_slice($data[$lang], 0, 5));
    }
}

// Shuffle final question set
shuffle($selectedQuestions);

$_SESSION['questions'] = $selectedQuestions;
$_SESSION['current'] = 0;
$_SESSION['score'] = 0;

header("Location: test.php");
exit;
?>
