<?php
require_once("../session.php");

requireGuest();

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);
$error = '';

if (isset($_POST["email"]) && isset($_POST["password"])) {
    $login_result = $dbh->checkLogin($_POST["email"], $_POST["password"]);

    if (count($login_result) === 0) {
        // Login fallito
        $error = "Email o password incorretti";
    } else {
        registerLoggedUser($login_result);       // registra la sessione
        header('Location: ' . USER_PROFILE_PATH);
    }
}

require_once("../header.php");
?>

<div class="bg-custom-dark d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="row pb-5 justify-content-center">
            <div class="col-12 col-sm-10 col-md-6 col-lg-5">

                <!-- Logo / titolo -->
                <div class="text-center mb-4">
                    <img class="img-logo-login" src="<?= PAGE_LOGO ?>" alt="CampusGuild Logo">
                    <h1 class="h3 mt-2 text-white fw-bold">CampusGuild</h1>
                    <p class="text-white-50 small">Accedi alla tua gilda</p>
                </div>

                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-start my-3">
                            <button class="btn btn-outline-secondary me-3"
                                    aria-label="Pulsante: torna alla pagina precedente"
                                    onclick="history.back()">
                                <i class="bi-arrow-left"></i>
                            </button>
                            <h2 class="h5 mb-0 fw-semibold">Accedi</h2>
                        </div>

                        <form action="#" method="POST">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input
                                        type="email"
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        value=""
                                        autocomplete="email"
                                        required
                                        placeholder="es. mario.rossi@studio.unibo.it"
                                >
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-medium">Password</label>
                                <div class="input-group">
                                    <input
                                            type="password"
                                            class="form-control"
                                            id="password"
                                            name="password"
                                            autocomplete="current-password"
                                            required
                                            placeholder="*********"
                                    >
                                    <button
                                            class="btn btn-outline-secondary"
                                            type="button"
                                            id="toggle-pw"
                                            aria-label="Mostra o nascondi password"
                                            aria-pressed="false"
                                    >

                                        <i class="bi-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <?php if ($error): ?>
                                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                                    <i class="bi-danger" aria-hidden="true"></i>
                                    <span><?= $error ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-custom-primary btn-lg fw-semibold">
                                    Entra nella gilda
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <p class="text-center text-muted small mb-0">
                            Non hai un account?
                            <a href="register.php" class="fw-semibold text-decoration-none">Registrati</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.getElementById('toggle-pw').addEventListener('click', (e) => {
            const pw = document.getElementById('password');
            const button = e.currentTarget; // Usa e.currentTarget invece di this
            const icon = button.querySelector('i');

            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';

            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            button.setAttribute('aria-label', show ? 'Nascondi password' : 'Mostra password');

            // Cambia anche l'icona da occhio aperto a chiuso
            icon.className = show ? 'bi-eye-slash' : 'bi-eye';
        });
    </script>
</div>

<?php require_once __DIR__ . "/../footer.php"; ?>
