<?php
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">

    <title>Om os</title>

    <meta name="robots" content="All">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="css/styles.css" rel="stylesheet" type="text/css">

    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="body">
<?php include('components/navbar.php');?>

<!-- Hero -->
<div class="om-os-hero">
    <img src="img/hero/om_os.png" alt="KAF Huset" class="om-os-hero__img">

    <div class="om-os-hero__content">
        <h1 class="om-os-hero__title">Om os</h1>
        <p class="om-os-hero__subtitle">Velkommen til KAF Huset</p>

        <div class="om-os-hero__divider" aria-hidden="true">
            <span class="om-os-hero__line"></span>
            <img src="img/ikoner/Heart.png" alt="" class="om-os-hero__heart">
            <span class="om-os-hero__line"></span>
        </div>
    </div>
</div>

    <!-- Historien bag KAF huset -->
    <div class="om-os-intro">
        <h2 class="om-os-intro__title">Historien bag KAF huset</h2>
        <p class="om-os-intro__subtitle">Livet er for kort til "hvad nu hvis".</p>
    </div>

    <!-- Portræt billede -->
    <div class="om-os-portrait">
        <div class="om-os-portrait__wrap">
            <img src="img/om_os/clara.png" alt="Clara Daae – stifter af KAF Huset" class="om-os-portrait__img">
        </div>
    </div>

<?php include __DIR__ . '/components/footer.php';?>