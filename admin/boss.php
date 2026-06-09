<?php
require_once("../session.php");

require_admin();

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$msg="";
$errors="";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    // verify_csrf();
    $action = $_POST["action"] ?? '';

    // ----- CREATE
    if($action === "create"){
        $name = trim($_POST['name'] ?? '');
        $hp_total = (int)($_POST['hp_total'] ?? 0);
        $start_date = $_POST['start_date'] ?? '';
        $end_date = $_POST['end_date'] ?? '';

        if(strlen($name) < 2) { $errors = 'Nome obbligatorio'; }
        elseif($hp_total < 1000) { $errors = "HP minimo: 1000."; }
        elseif (!$start_date || !$end_date) { $errors = "Date obbligatorie"; }
        elseif ($end_date <= $start_date) { $errors = 'La data di fine deve essere successiva all\'inizio '; }
        else {
            $dbh->disableBoss();
            $dbh->insertNewBoss($name, $hp_total, $start_date, $end_date);
            $msg = "Boss creato con successo";
        }
    }

    elseif($action === "activate"){
        $id = (int)($_POST["id"]) ?? '';
        if($id) {
            $dbh->disableBoss();
            $dbh->activateBossSelected($id);
            $msg = "Boss attivato.";
        }
    }

    elseif($action === "deactivate"){
        $dbh->disableBoss();
        $msg = "Boss desattivato.";
    }

    elseif($action === "reset_hp"){
        $id = (int)($_POST["id"]) ?? 0;
        if($id) {
            $dbh->restoreBossHP($id);
        }
        $msg = 'HP ripristinati al massimo';
    }

    elseif($action === "delete"){
        $id = (int)($_POST["id"]) ?? '';
        if($id) {
            $dbh->deleteBoss($id);
            $msg = "Boss eliminato.";
        }
    }
}

$boss_list = $dbh->getBossList();


$active_boss = $dbh->getActiveBoss();
$page_title = "Gestisci boss";
$active_nav = 'admin';
$page_location = "/CampusGuild/admin/boss.php";


require_once("../header.php");
?>

<div class="container py-4">

    <nav aria-label="Breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="<?= ADMIN_DASHBOARD_PATH ?>">Admin</a>
            </li>
            <li class="breadcrumb-item active">Boss</li>
        </ol>
    </nav>

    <h1 class="h4 fw-bold mb-4">Gestione Boss</h1>

    <?php if ($msg): ?>
        <div class="alert alert-success" role="alert" data-auto-dismiss><?= $msg ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert"><?= $errors ?></div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Forum nuovo boss -->
        <div class="col-12 col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-semibold mb-3"> Crea nuovo boss</h2>
                    <p class="text-muted small mb-3">
                        La creazione disattiverà automaticamente il boss corrente.
                    </p>
                    <form method="POST" action="<?= $page_location ?>" data-once>
                        <input type="hidden" name="action" value="create">

                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">Nome boss</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   maxlength="150" required
                                   placeholder="es. Boss Sessione Estiva 2026">
                        </div>

                        <div class="mb-3">
                            <label for="hp_total" class="form-label fw-medium">HP totali</label>
                            <input type="number" class="form-control" id="hp_total" name="hp_total"
                                   min="1000" required
                                   aria-describedby="hp-hint">
                            <div id="hp-hint" class="form-text">
                                Suggerito: 1000 x numero studenti iscritti
                            </div>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label for="start_date" class="form-label fw-medium">
                                    Inizio
                                </label>
                                <input type="date" class="form-control" id="start_date"
                                       name="start_date" required
                                       value="<?= date('d-m-Y') ?>">
                            </div>
                            <div class="col-6">
                                <label for="end_date" class="form-label fw-medium">
                                    Fine
                                </label>
                                <input type="date" class="form-control" id="end_date"
                                       name="end_date" required
                                       value="<?= date('d-m-Y', strtotime("+30 days")) ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 fw-semibold">
                            Crea e attiva boss
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-7">
            <h2 class="h5 fw-semibold mb-3">Boss attivi</h2>

            <?php if (empty($boss_list)): ?>
                <p class="text-muted">Nessun boss ancora.</p>
            <?php endif; ?>

            <div class="d-flex flex-column gap-3">
                <?php foreach ($boss_list as $b):
                    $is_active = (int)$b['active'] === 1;
                    $pct = $b['hp_total'] > 0 ? round($b['hp_current'] / $b['hp_total'] * 100) : 0;
                    ?>
                    <div class="card border-0 shadow-sm <?= $is_active ? 'border-danger border-2' : '' ?>">
                        <div class="card-body p-3">

                            <div class="d-flex align-items-start gap-2 mb-2">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="fw-semibold"><?= $b['name'] ?></span>
                                        <?php if ($is_active): ?>
                                            <span class="badge bg-danger">ATTIVO</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-muted small">
                                        <?= date('d/m/Y', strtotime($b['start_date'])) ?> ➡️
                                        <?= date('d/m/Y', strtotime($b['end_date'])) ?>
                                    </div>
                                </div>
                            </div>

                            <!-- HP bar-->
                            <div class="boss-hp-bar mb-1" role="progressbar"
                                 aria-valuenow="<?= $pct ?>"
                                 aria-valuemin="0" aria-valuemax="100"
                                 aria-label="HP: <?= $pct ?>%">
                                <div class="boss-hp-fill <?= $pct < 25 ? 'low' : '' ?>"
                                     style="width:<?= $pct ?>%"></div>
                            </div>
                            <div class="small text-muted mb-3">
                                <?= number_format((int)$b['hp_current']) ?> /
                                <?= number_format((int)$b['hp_total']) ?> HP (<?= $pct ?>%)
                            </div>

                            <!-- Azioni -->
                            <div class="d-flex gap-2 flex-wrap">

                                <?php if (!$is_active): ?>
                                    <form method="POST" action="<?= $page_location ?>" class="d-inline">

                                        <input type="hidden" name="action" value="activate">
                                        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger fw-medium">
                                            Attiva
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="<?= $page_location ?>" class="d-inline">

                                        <input type="hidden" name="action" value="deactivate">
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-secondary fw-medium">
                                            Disattiva
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form method="POST" action="<?= $page_location ?>" class="d-inline">

                                    <input type="hidden" name="action" value="reset_hp">
                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-warning fw-medium"
                                            data-confirm="Ripristinare gli HP al massimo per <<?= $b['name'] ?>">
                                        Reset HP
                                    </button>
                                </form>

                                <form method="POST" action="<?= $page_location ?>" class="d-inline ms-auto">

                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            data-confirm="Eliminare definitivamente il boss <<?= $b['name'] ?>>?"
                                            aria-label="Elimina <?= $b['name'] ?>">
                                        Elimina
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
