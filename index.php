<?php
require_once("session.php");

$page_title = "Home";
$active_nav = "home";
require_once __DIR__ . '/header.php';
?>


<section class="hero-section py-5"
         aria-labelledby="hero-heading">
    <div class="container">
        <div class="row align-items-center g-4">

            <!-- Testo hero -->
            <div class="hm-text text-white col-12 col-lg-6">
                <p class="small fw-semibold mb-2">
                    CAMPUS GUILD
                </p>
                <h1 class="display-5 fw-bold mb-3 lh-sm">
                    Il tuo campus<br>
                    <span>diventa un'avventura</span>
                </h1>
                <p class="lead mb-4 text-white-75">
                    Studia, super esami, aiuta i tuoi compagni.
                    Ogni azione reale diventa XP per la tua gilda
                    e danni al boss del mese.
                </p>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= REGISTER_PATH ?>"
                       class="btn btn-custom-home-reverse btn-lg fw-bold px-4">
                        Avventurati
                    </a>
                    <a href="<?= LOGIN_PATH ?>"
                       class="btn btn-outline-light btn-lg px-4">
                        Accedi
                    </a>
                </div>

                <!-- Contatori hero -->
                <div class="d-flex gap-4 mt-4 flex-wrap">
                    <div>
                        <div class="fw-bold fs-4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white" aria-labelledby="how-heading">
    <div class="container">
        <h2 id="how-heading" class="h4 fw-bold text-center mb-5">
            Come funziona
        </h2>
        <div class="row g-4 text-center">
            <?php foreach (HOME_PAGE_ICONS as $step => [$title,$desc,$icon]):
            ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3">
                    <img class="main-page-img" src="<?= $icon ?>" alt="">
                    <h3 class="h6 fw-bold mb-2"><?= $title ?></h3>
                    <p class="text-muted small mb-0"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= REGISTER_PATH ?>" class="btn btn-custom-primary btn-lg fw-semibold px-5">
                Inizia l'avventura
            </a>
        </div>
    </div>
</section>



<?php require_once __DIR__ . '/footer.php'; ?>