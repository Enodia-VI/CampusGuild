<?php
require_once __DIR__ . "/../session.php";

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$guilds = $dbh->getRows('SELECT id, name,faculty FROM guilds ORDER BY faculty ASC');
$classes = $dbh->getRows('SELECT * FROM classes');

// --- Gestione Richiesta di inserimento ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $errors = [];

    $email = strtolower(trim($_POST['email'] ?? ''));
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $class = $_POST['class'] ?? '';
    $guild_id = (int)($_POST['guild_id'] ?? 0);


    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = 'Indirizzo email non valido';
    }

    if(strlen($username) < 3 || strlen($username) > 20) {
        $errors[] = 'Username minimo 3 e massimo 20 caratteri';
    }

    if(!preg_match("/^[a-z0-9_\-.]*$/i", $username)) {
        $errors[] = 'Username non valido. Può contenere solo lettere,numeri, _,- e .';
    }

    if(strlen($password) < 8) {
        $errors[] = 'La password deve essere di almeno 8 caratteri.';
    }

    $validClasses = array_column($classes, 'name');
    if (!in_array($class, $validClasses, true)) {
        $errors[] = 'Classe non valida.';
    }


    if(empty($errors)) {
        if(!empty($dbh->doesEmailAlreadyExist($email))){
            $errors[] = 'Indirizzo email già registrato.';
        }
        if (!empty($dbh->doesUsernameAlreadyExist($username))) {
            $errors[] = 'Nome utente già in uso.';
        }
    }

    if(empty($errors)) {
        $user = $dbh->registerUser($email, $username, $password, $class, $guild_id);
        registerLoggedUser($user);
        header('Location: ' . USER_PROFILE_PATH);
        exit();
    }

    // Registrazione fallita -> Mostro errori
}

require_once("../header.php");
?>
    <div class="bg-custom-dark">

        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-7">

                    <div class="text-center mb-4">

                        <img class="img-logo-login" src="<?= PAGE_LOGO ?>" alt="CampusGuild Logo">
                        <h1 class="h3 mt-2 text-white fw-bold">CampusGuild</h1>
                        <p class="text-white-50 small">Crea il tuo personaggio e unisciti alla Gilda</p>
                    </div>

                    <div class="card border-0 shadow-lg rounded-4">
                        <div class="card-body p-4">

                            <div class="d-flex align-items-center justify-content-start my-3">
                                <button class="btn btn-outline-secondary me-3"
                                        aria-label="Pulsante: torna alla pagina precedente"
                                        onclick="history.back()">
                                    <i class="bi-arrow-left"></i>
                                </button>
                                <h2 class="h3 mb-0 fw-semibold"> Benvenuto Avventuriero! </h2>
                            </div>

                            <!-- Mostra gli errori (se presenti) -->
                            <?php if (!empty($errors)) : ?>
                                <div class="alert alert-danger" role="alert">
                                    <p class="fw-semibold mb-1">Errori nella registrazione:</p>
                                    <ul class="mb-0 ps-3">
                                        <?php foreach ($errors as $err) : ?>
                                            <li><?= $err ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>


                            <form method="POST" action="<?= REGISTER_PATH ?>" novalidate>

                                <!-- Dati account -->
                                <fieldset class="mb-4">

                                    <!-- Username -->
                                    <div class="mb-3 mt-4">
                                        <label for="username" class="form-label fw-medium">Nickname</label>
                                        <input
                                                type="text"
                                                class="form-control"
                                                id="username"
                                                name="username"
                                                value=""
                                                minlength="3" maxlength="20"
                                                autocomplete="username"
                                                required
                                                placeholder="es. ElenaM67"
                                                aria-describedby="username-hint"
                                        >
                                        <div id="username-hint" class="form-text">
                                            Tra 3 e 20 caratteri. Solo lettere, numeri, '_', '-' e '.'
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-medium">Email universitaria</label>
                                        <input
                                                type="email"
                                                class="form-control"
                                                id="email"
                                                name="email"
                                                value=""
                                                autocomplete="email"
                                                required
                                                placeholder="es. mario@studenti.unibo.it"
                                        >
                                    </div>

                                    <!-- Password -->
                                    <div class="row g-3">
                                        <div class="col-12 col-sm-6">
                                            <label for="password" class="form-label fw-medium">Password</label>
                                            <input
                                                    type="password"
                                                    class="form-control"
                                                    id="password"
                                                    name="password"
                                                    autocomplete="new-password"
                                                    minlength="8"
                                                    required
                                                    aria-describedby="password-hint"
                                            >
                                            <div id="password-hint" class="form-text">Minimo 8 caratteri.</div>
                                        </div>
                                        <!--
                                        <div class="col-12 col-sm-6">
                                            <label for="confirm" class="form-label fw-medium">Conferma password</label>
                                            <input
                                                    type="password"
                                                    class="form-control"
                                                    id="confirm"
                                                    name="confirm"
                                                    autocomplete="new-password"
                                                    required
                                            >
                                        </div>-->
                                    </div>
                                </fieldset>

                                <!-- Scelta classe -->
                                <fieldset class="mb-4">
                                    <legend class="h6 fw-semibold border-bottom pb-2 mb-3">
                                        Scegli la tua classe
                                    </legend>
                                    <div class="row g-2" role="group" aria-label="Classe di personaggio">
                                        <?php foreach ($classes as $key) : ?>
                                            <div class="col-12 col-sm-6">
                                                <input
                                                        type="radio"
                                                        class="btn-check"
                                                        name="class"
                                                        id="class-<?= $key['name'] ?>"
                                                        value="<?= $key['name'] ?>"
                                                >
                                                <label
                                                        class="btn btn-outline-secondary w-100 text-start p-3 rounded-3 border class-card"
                                                        for="class-<?= $key['name'] ?>"
                                                >
                                                    <img src="<?= CLASS_ICONS[$key['name']] ?>" class="img-class-register" alt="">
                                                    <span class="fw-semibold"><?= $key['label'] ?></span>
                                                    <span class="d-block text-muted small mt-1"><?= $key['description'] ?></span>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </fieldset>

                                <!-- Scelta gilda -->
                                <fieldset class="mb-4">
                                    <label for="guild_id" class="form-label fw-medium">Corso di Laurea </label>
                                    <select
                                            class="form-select"
                                            id="guild_id"
                                            name="guild_id"
                                            required>
                                        <option value="">
                                            Seleziona la tua gilda
                                        </option>
                                        <?php foreach ($guilds as $g): ?>
                                            <option value="<?= (int)$g['id'] ?>">
                                                <?= $g['name'] ?> - <?= $g['faculty'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </fieldset>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-custom-primary btn-lg fw-semibold">
                                        Crea personaggio e unisciti
                                    </button>
                                </div>
                            </form>

                            <hr class="my-4">
                            <p class="text-center text-muted small mb-0">
                                Hai già un account?
                                <a href="login.php" class="fw-semibold text-decoration-none">Accedi</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--
        <script>
            document.querySelector('form').addEventListener('submit', function (e) {
                const pw = document.getElementById('password').value;
                const cfm = document.getElementById('confirm').value;
                const cfmField = document.getElementById('confirm');

                if (pw !== cfm) {
                    cfmField.setCustomValidity('Le password non coincidono');
                    cmfField.reportValidity();
                    e.preventDefault();
                } else {
                    cmField.setCustomValidity('');
                }
            })
        </script> -->
    </div>

<?php require_once __DIR__ . "/../footer.php"; ?>