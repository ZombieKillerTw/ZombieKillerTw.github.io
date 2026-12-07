<?php
$page = $_GET['page'] ?? 'home';

$allowedPages = [
    'home',
    'about',
    'projects'
];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mijn Portfolio</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <main>
        <?php include "pages/$page.php"; ?>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>

</body>
</html>