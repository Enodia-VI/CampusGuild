<?php
require_once("../session.php");
requireLogin();

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$query_stats = $dbh->getUserDataWithGuild($_SESSION['user_id']);

if(!isset($query_stats)) {
    $_SESSION = [];
    session_destroy();
    header('Location:' . LOGIN_PATH);
    exit();
}

$username = $_SESSION['username'];

$userClass = $query_stats['class'];

$level = (int)$query_stats['level'];
$xp = (int)$query_stats['xp_total'];
$progress = xp_progress_percent($xp, $level, "user");
$userGuild = $query_stats['guildname'];

$classData = $dbh->getClassRow($userClass);

$history = $dbh->getActionHistoryWithIcons($_SESSION['user_id']);
$actions = $dbh->getAllActions();
$action_summary = $dbh->getActionsXP_Summary($_SESSION['user_id']);

$playerStats = $dbh->getUserActionsStats($_SESSION['user_id']);
$stats_map = array_column($playerStats, null, 'type');

require_once("../header.php")
?>

<div class="container py-4">
    <div class="row g-4">

        <!-- Sidebar profilo a sinistra -->
        <div class="col-12 col-md-4 col-lg-3">
            <div class="card-cg p-4 bg-white border-secondary rounded shadow text-center mb-4">

                <!-- Avatar -->
                <div class="avatar-container d-inline-flex align-items-center justify-content-center mb-3">
                    <div class="avatar-aura" aria-hidden="true"></div>
                    <img src="<?= AVATAR_DEFAULTS[$userClass] ?>" class="avatar-img" alt="">
                </div>

                <!-- Classe -->
                <div class="text-muted mb-2">
                    <img src="<?= CLASS_ICONS[$userClass] ?>" class="icon-class pb-1" alt="">
                    <?= $classData['label'] ?>
                </div>

                <!-- Username -->
                <h1 class="h5 fw-bold mb-0"><?= $username ?></h1>

                <!-- Email -->
                <div class="text-muted small mb-2 pt-2">
                    <?= $query_stats['email'] ?>
                </div>

                <!-- Gilda -->
                <a href="<?= USER_GUILD_PATH ?>"
                   class="badge bg-warning-subtle text-dark-emphasis bg-gradient text-decoration-none rounded my-3 px-3 py-2">
                    <?= $userGuild ?>
                </a>

                <!-- Livello + XP bar -->
                <div class="mb-1 d-flex justify-content-between align-items-center">
                    <span class="level-badge">Liv. <?= $level ?></span>
                    <span class="text-muted small"><?= number_format($xp) ?> XP</span>
                </div>
                <div class="xp-bar mb-1" role="progressbar"
                     aria-valuenow="<?= $progress['percent'] ?>"
                     aria-valuemin="0" aria-valuemax="100"
                     aria-label="Avanzamento di livello: <?= $progress['percent'] ?>%">
                    <div class="xp-fill" style="width: <?= $progress['percent'] ?>%"></div>
                </div>
                <div class="text-muted small mb-3">
                    Ancora <?= number_format($progress['required']) ?> XP al livello <?= $level + 1 ?>
                </div>
            </div>

            <!-- Statistiche Giocatore -->
            <div class="card-cg bg-white border-secondary rounded shadow p-3">
                <h2 class="h6 fw-semibold mb-3"> Le tue statistiche </h2>
                <ul class="list-unstyled mb-0">
                    <?php if(!empty($action_summary)): ?>
                    <?php foreach ($action_summary as $typeSummary) : ?>
                        <li class="d-flex justify-content-between align-items-center
                                    border-bottom py-2 small">
                            <img src="<?= BADGES_PROFILE[$typeSummary['type']] ?>" class="avatar-summary" alt="">
                            <?php echo ucfirst($typeSummary['type']) ?>
                            <span class="fw-semibold text-muted">
                                <?= (int)$typeSummary['totale_xp'] ?> XP
                            </span>
                        </li>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <?php foreach ($actions as $action) : ?>
                    <li class="d-flex justify-content-between align-items-center
                                    border-bottom py-2 small">
                        <img src="<?= BADGES_PROFILE[$action['name']] ?>" class="avatar-summary" alt="">
                        <?php echo ucfirst($action['name']) ?>
                        <span class="fw-semibold text-muted"> 0 XP </span>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Badge -->
        <div class="col-12 col-md-8 col-lg-9">
            <div class="card-cg bg-white border shadow rounded p-4 mb-4">
                <section aria-labelledby="badges-heading" class="mb-4">
                    <h2 id="badges-heading" class="h5 fw-bold mb-3"> Badge sbloccati </h2>
                    <p class="text-muted small">
                        Nessun badge ancora.
                    </p>
                </section>
            </div>

            <!-- Storico azioni -->
            <section aria-labelledby="history-heading">
                <h2 id="history-heading" class="h5 fw-bold mb-3"> Ultime azioni</h2>
                <?php if (empty($history)): ?>
                    <p class="text-muted small">
                        Nessuna azione svolta ancora.
                        <a href="<?= ADD_ACTION_PATH ?>"> Registra la prima! </a>
                    </p>
                <?php else: ?>
                    <div class="row row-cols-lg-6 row-cols-sm-3">
                        <?php foreach ($history as $activity): ?>
                            <div class="col">
                                <div class="card-cg bg-white border-secondary rounded shadow p-3 text-center mb-4">
                                    <div class="row row-cols-1 justify-content-center">
                                        <div class="col">
                                            <img src="<?= BADGES_PROFILE[$activity['type']] ?>" class="avatar-img"
                                                 alt="elemento cronologico dell'azione: <?= $activity['type'] ?>">
                                        </div>

                                        <div class="row row-col-1 p-0 justify-content-center">
                                            <span class="fw-semibold"><?= $activity['label'] ?></span>
                                            <!-- <span class="text-muted small"><?= $activity['description'] ?></span> -->
                                            <span class="text-warning small me-2">+ <?= $activity['xp_gained'] ?> XP ✨</span>
                                            <span class="text-danger small">-<?= $activity['boss_damage'] ?> 💥</span>
                                            <span class="text-black-50 small"><?= date("d/m H:i", strtotime($activity['created_at'])) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <div class="row row-lg-6 row-sm-3 mb-4">
                            <div class="col d-flex justify-content-center align-items-center">
                                <a href="<?= ADD_ACTION_PATH ?>"
                                   class="btn btn-sm btn-custom-home-reverse mh-50 mw-50 d-flex justify-content-center align-items-center"
                                    aria-label="Aggiungi azione registrata">
                                    <img src="<?= ADD_BUTTON ?>" class="add-button-img" alt="Pulsante aggiungi un azione">
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<?php require_once("../footer.php"); ?>
