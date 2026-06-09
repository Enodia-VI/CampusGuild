<?php
require_once("session.php");

require_once("header.php");
?>


    <div class="container py-5 vh-100">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-7">
                <div class="fs-1 text-center">404</div>
                <div class="text-center">
                    <h3>Pagina Non Trovata</h3>
                </div>
                <div class="text-center">
                    Sei salpato per terre sconosciute.<br>Forse è meglio tornare al reame.
                </div>
                <div class="d-flex justify-content-center text-center">
                    <a href="<?= HOME_PATH ?>"
                       class="btn-custom-primary p-4 mt-4 text-decoration-none">
                        Torna a CampusGuild
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php require_once("footer.php"); ?>