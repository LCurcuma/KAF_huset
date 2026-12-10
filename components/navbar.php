<nav class="d-lg-none navbar mobile-navbar mx-3 pt-3">
    <div class="container-fluid">
        <img src="img/ikoner/cart.png" class="kurv_mobil" alt="kurv ikon" data-bs-toggle="offcanvas" data-bs-target="#kurvDrawer" aria-controls="navbarDrawer" aria-label="Toggle shopping cart"/>
        <div class="offcanvas offcanvas-top kurv_container_mobil" tabindex="1" id="kurvDrawer" aria-labelledby="kurvDrawerLabel">
<div class="offcanvas-header">
    <h2 class="kurv_h2">Kurv</h2>
</div>
            <div class="offcanvas-body mb-5">
                <p class="alt_tekst">I alt: <?php ?>kr.</p>
                <a href="betaling.php">
                    <div class="betaling_knap">
                        <p class="betaling_tekst">Til betaling</p>
                    </div>
                </a>
            </div>
        </div>
        <a href="index.php">
            <img src="img/logo/logo_morke.png" class="logo_mobil"/>
        </a>
        <img src="img/ikoner/Menu.png" class="burger_mobil" data-bs-toggle="offcanvas" data-bs-target="#burgerDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation"/>
        <div class="offcanvas offcanvas-end burger_mobil_list" tabindex="1" id="burgerDrawer" aria-labelledby="burgerDrawerLabel">
            <a class="burger_link" href="index.php">Forside</a>
            <a class="burger_link" href="kaffe.php">Kaffe</a>
            <a class="burger_link" href="kage.php">Kage</a>
            <a class="burger_link" href="om_os.php">Om os</a>
        </div>
    </div>
</nav>

<!--<nav class="navbar bg-1">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="navbarDrawerLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body mb-2">
                <ul class="nav navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Link</a>
                    </li>
                    <li class="nav-item">
                        <div class="dropdown">
                        <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <hr class="dropdown-divider">
                            <a class="dropdown-item" href="#">Something else here</a>
                        </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
                <form class="hstack gap-2" role="search">
                    <input class="form-control" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn-solid btn-icon theme-secondary" type="submit">
                        <svg class="bi" width="16" height="16"><use href="#search" /></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>-->
