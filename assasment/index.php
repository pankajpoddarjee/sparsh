<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Technical Assessment - Select Languages</title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">
    <h2>Select Preferred Programming Languages</h2>

    <form action="start_test.php" method="POST">
        <label><input type="checkbox" name="languages[]" value="JavaScript"> JavaScript</label><br>
        <label><input type="checkbox" name="languages[]" value="PHP"> PHP</label><br>
        <label><input type="checkbox" name="languages[]" value="Python"> Python</label><br>
        <label><input type="checkbox" name="languages[]" value="Java"> Java</label><br>

        <button type="submit">Start Test</button>
    </form>
</div>

</body>
</html>
