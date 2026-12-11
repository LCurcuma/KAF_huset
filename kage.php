<?php
?>

<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">

    <title>Sigende titel</title>

    <meta name="robots" content="All">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="css/styles.css" rel="stylesheet" type="text/css">

    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="body">

<?php include('components/navbar.php');?>

<div class="kage-hero">
    <img src="img/hero/kage.png" alt="Kage" class="kage-hero-img">
    <h1>Kage</h1>
</div>

<div class="kage-search">
    <label for="kage-search-input" class="visually-hidden">Søg efter kage</label>
    <div class="kage-search__box">
        <i class="bi bi-search kage-search__icon" aria-hidden="true"></i>
        <input id="kage-search-input" type="search" class="kage-search__input" placeholder="Søg" autocomplete="off">
    </div>
</div>

<?php include __DIR__ . '/components/footer.php';?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

