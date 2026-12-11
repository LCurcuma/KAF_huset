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

<!-- Hero -->
<div class="kage-hero">
    <img src="img/hero/kage.png" alt="Kage" class="kage-hero-img">
    <h1>Kage</h1>
</div>

<!-- Søgefelt -->
<div class="kage-search">
    <label for="kage-search-input" class="visually-hidden">Søg efter kage</label>
    <div class="kage-search__box">
        <i class="bi bi-search kage-search__icon" aria-hidden="true"></i>
        <input id="kage-search-input" type="search" class="kage-search__input" placeholder="Søg" autocomplete="off">
    </div>
</div>

<!-- Produktkort -->
<section class="kage-cards" aria-label="Udvalg af kager">

    <!-- Kort 1 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/pistacie.png" alt="Pistaciesnurre" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Pistaciesnurre</h2>
                <span class="kage-card__price">30 kr.</span>
            </div>
            <p class="kage-card__text">Er du vild med pistacie? Så skal du prøve vores lækre pistaciesnurre! Den bløde dej er...</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
        <span class="kage-card__badge">Månedens<br>kage</span>
    </article>

    <!-- Kort 2 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/julekage.png" alt="Julekage" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Julekage</h2>
                <span class="kage-card__price">40 kr.</span>
            </div>
            <p class="kage-card__text">Der er noget særligt ved julekager, der spreder hygge og julestemning. Nyd en....</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
    </article>

    <!-- Kort 3 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/kanel.png" alt="Kanelsnurre" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Kanelsnurre</h2>
                <span class="kage-card__price">30 kr.</span>
            </div>
            <p class="kage-card__text">Blød, lun kanelsnurre med sød kanelremonce - hygge i hver bid...</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
    </article>

    <!-- Kort 4 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/mandel.png" alt="Mandelsmåkager" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Mandelsmåkager</h2>
                <span class="kage-card__price">20 kr.</span>
            </div>
            <p class="kage-card__text">Er du til den dejlige smag af mandler? Så er denne småkage lige noget til dig. Den...</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
    </article>

    <!-- Kort 5 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/pina.png" alt="Pina colada" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Pina colada</h2>
                <span class="kage-card__price">20 kr.</span>
            </div>
            <p class="kage-card__text">En lækker småkage med inspiration fra den klassiske piña colada. Den søde, tropiske...</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
    </article>

    <!-- Kort 6 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/brownie.png" alt="Brownie cookie" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Brownie cookie</h2>
                <span class="kage-card__price">25 kr.</span>
            </div>
            <p class="kage-card__text">En lækker, chewy cookie med intens chokoladesmag og en blød, brownieagtig midte...</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
    </article>

    <!-- Kort 7 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/choko.png" alt="Chokolade cookie" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Chokolade cookie</h2>
                <span class="kage-card__price">25 kr.</span>
            </div>
            <p class="kage-card__text">En sprød og lækker cookie fyldt med chokolade – en klassiker for alle chokoladeelskere...</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
    </article>

    <!-- Kort 8 -->
    <article class="kage-card">
        <div class="kage-card__img-wrap">
            <img src="img/kage/bolle.png" alt="Bolle med ost" class="kage-card__img">
        </div>
        <div class="kage-card__content">
            <div class="kage-card__header">
                <h2 class="kage-card__title">Bolle med ost</h2>
                <span class="kage-card__price">20 kr.</span>
            </div>
            <p class="kage-card__text">En lun og nybagt bolle med smør og lækker ost – enkel, frisk og fuld af hygge...</p>
            <button type="button" class="kage-card__btn">Mere</button>
        </div>
    </article>

</section>

<?php include __DIR__ . '/components/footer.php';?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

