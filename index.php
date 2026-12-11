<?php
/**
 * @var db $db
 */

require "settings/init.php";
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    
    <title>Sigende titel</title>
    
    <meta name="robots" content="All">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">
    
    <link href="css/styles.css" rel="stylesheet" type="text/css">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="body">
<?php include('components/navbar.php');?>
<img src="img/hero/forside.png" class="hero_img"/>
<div class="d-flex flex-column gap-5 hero_div">
    <div>
        <h1 class="h1_mobile">Velkommen til <br/>KAF Huset</h1>
        <h1 class="h1_desktop">Velkommen til KAF Huset</h1>
        <p class="hero_text">Et hyggeligt sted at mødes</p>
    </div>
    <div class="d-flex flex-row gap-3">
        <div class="buy_button">Køb billet</div>
        <div class="buy_button">Book bord</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
