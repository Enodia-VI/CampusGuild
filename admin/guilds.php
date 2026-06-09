<?php
require_once("../session.php");

require_admin();

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$msg = '';
$errors = '';
$edit = null;


if($_SERVER["REQUEST_METHOD"] == "POST"){
    $action = $_POST["action"] ?? '';

    $id = (int)($_POST["id"] ?? 0);
    $name = trim($_POST["name"] ?? '');
    $faculty = trim($_POST["faculty"] ?? '');
    $desc = trim($_POST["description"] ?? '');


    // Creazione Gilda
    if($action === 'create'){
        if(strlen($name) < 2 || strlen($faculty) < 2) {
            $error = 'Nome e Facoltà sono obbligatori (min 8 caratteri).';
        } elseif ($dbh->checkGuild($name)) {
            $errors = "Esiste già una gilda con questo nome.";
        } else {
            $dbh->createGuild($name, $faculty, $desc);
            $msg = "Gilda inserita con successo.";
        }
    }

    // --- UPDATE
    elseif ($action === 'update'){
        if(!$id || strlen($name) < 2 || strlen($faculty) < 2 ) {
            $error = "Dati non validi";
        } else {
            $dup = $dbh->doesGuildAlreadyExist($name,$id);
        };
        if($dup) {
            $errors = "Nome già in uso da un'altra gilda.";
        } else {
            $dbh->upgradeGuild($name, $faculty, $desc, $id);
        };
        $msg = "Gilda aggiornata";
    }

    // ---- DELETE
    elseif($action === 'delete'){
        if($id) {
            $dbh->removeGuild($id);
            $msg = "Gilda eliminata";
        }
    }
}

$guilds = $dbh->getGuildWithCountUsers();

$page_title = "Gestisci gilde";
$active_nav= "admin";

require_once("../header.php");
?>

<div class="container py-4">

    <nav aria-label="Breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="<?= ADMIN_DASHBOARD_PATH ?>">Admin</a>
            </li>
            <li class="breadcrumb-item active">Gilde</li>
        </ol>
    </nav>

    <h1 class="h4 fw-bold mb-4">🛡️ Gestione Gilde</h1>

    <?php if($msg): ?>
    <div class="alert alert-success" role="alert" data-auto-dismiss><?= $msg ?></div>
    <?php endif; ?>
    <?php if($errors): ?>
    <div class="alert alert-danger" role="alert"><?= $errors ?></div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Form crea / modifica -->
        <div class="col-12 col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-semibold mb-3">
                        <?= $edit ? ' Modifica gilda' : 'Nuova gilda' ?>
                    </h2>
                    <form method="POST" action="<?= ADMIN_GUILD_PATH ?>" data-once>
                        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                        <?php if($edit): ?>
                        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">Nome gilda</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   maxlength="100" required
                                   value="<?= $edit['name'] ?? $_POST['name'] ?? '' ?>"
                                   placeholder="es. Informatica">
                        </div>

                        <div class="mb-3">
                            <label for="faculty" class="form-label fw-medium">Facoltà</label>
                            <input type="text" class="form-control" id="faculty" name="faculty"
                                   maxlength="100" required
                                   value="<?= $edit['faculty'] ?? $_POST['name'] ?? '' ?>"
                                   placeholder="es. Informatica">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-medium">
                                Descrizione <span class="text-muted">(opzionale)</span>
                            </label>
                            <textarea class="form-control" id="description"
                                      rows="3" maxlength="500"
                                      placeholder="Descrivi la gilda in poche parole..."><?= $edit['description'] ?? $_POST['description'] ?? '' ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-custom-primary fw-semibold">
                                <?= $edit ? 'Salva modifiche' : 'Crea gilda' ?>
                            </button>
                            <?php if($edit): ?>
                            <a href="<?= ADMIN_GUILD_PATH ?>" class="btn btn-outline-secondary">
                                Annulla
                            </a>
                            <?php endif; ?>
                        </div>
                     </form>
                </div>
            </div>
        </div>

        <!-- Lista gilde -->
        <div class="col-12 col-md-7">
            <h2 class="h5 fw-semibold mb-3">
                Gilde resistenti
                <span class="badge bg-secondary ms-1"><?= count($guilds) ?></span>
            </h2>

            <?php if(empty($guilds)): ?>
            <p class="text-muted">Nessuna gilda. Creane una!</p>
            <?php endif; ?>

            <div class="d-flex flex-column gap-2">
                <?php foreach($guilds as $guild): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start gap-2">
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold"><?= $guild['name'] ?></div>
                                <div class="text-muted small">
                                    <?= $guild['faculty'] ?> -
                                    <?= $guild['member_count'] ?> membri -
                                    <?= $guild['xp_total'] ?> XP - LV.
                                    <?= $guild['level'] ?>
                                </div>
                                <?php if ($guild['description']): ?>
                                <div class="text-muted small mt-1 text-truncate">
                                    <?= $guild['description'] ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <!--
                                <a href="<?= ADMIN_GUILD_PATH ?>" class="btn btn-sm btn-outline-primary">
                                    Modifica
                                </a> -->
                                <form method="POST" action="<?= ADMIN_GUILD_PATH ?>"
                                      class="d-inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $guild['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Elimina
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../footer.php"; ?>
