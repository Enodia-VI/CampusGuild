<?php
require_once("../session.php");

require_admin();

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$tot_users = $dbh->countUsers();
$tot_guilds = $dbh->countGuilds();
$tot_xp = $dbh->countXP();
$tot_posts = $dbh->countPosts();
$boss = $dbh->getActiveBoss();
$new_users = $dbh->getLastNewUsers(5);
$recent_actions = $dbh->getLastActions();

$page_title = 'Dashboard Admin';

require_once("../header.php");
?>


    <div class="container py-4">

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <h1 class="h4 fw-bold mb-0">Benvenuto, Master</h1>
            <span class="badge bg-danger text-white px-3 py-2">GuildMaster</span>
        </div>

        <!-- Riepilogo -->
        <div class="row g-3 mb-4">

            <div class="col-6 col-md-3">
                <div class="shadow border bg-white rounded fs-4 p-3 text-info">
                    <div class="stat-value"><?= $tot_users ?></div>
                    <div class="stat-label">Studenti registrati</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="shadow border bg-white rounded fs-4 p-3 text-warning">
                    <div class="stat-value"><?= $tot_guilds ?></div>
                    <div class="stat-label">Gilde attive</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="shadow border bg-white rounded fs-4 p-3 text-danger">
                    <div class="stat-value"><?= $tot_xp ?></div>
                    <div class="stat-label">Xp totali generati</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="admin-stat-card shadow bg-white rounded fs-4 p-3 text-success">
                    <div class="stat-value"><?= $tot_posts ?></div>
                    <div class="stat-label">Post totali</div>
                </div>
            </div>
        </div>

        <?php if ($boss): ?>
            <div class="boss-card p-3 mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <div>
                        <h2 class="h6 fw-bold text-white mb-0"> Boss attivo: <?= $boss['name'] ?></h2>
                        <span class="text-white-50 small">
                    Scade il <?= date('d/m/Y', strtotime($boss['end_date'])); ?>
                </span>
                    </div>
                    <a href="<?= ADMIN_BOSS_PATH ?>" class="btn btn-sm btn-custom-home-reverse fw-semibold">
                        Gestisci boss
                    </a>
                </div>
                <div class="boss-hp-bar mb-1" role="progressbar"
                     aria-valuenow="<?= boss_hp_percent($boss) ?>"
                     aria-valuemin="0" aria-valuemax="100">
                    <div class="boss-hp-fill <?= boss_hp_percent($boss) < 25 ? 'low' : '' ?>"
                         style="width: <?= boss_hp_percent($boss) ?>%"></div>
                </div>
                <div class="small text-white-50">
                    <?= number_format((int)$boss['hp_current']) ?> /
                    <?= number_format((int)$boss['hp_total']) ?> HP -
                    <?= boss_hp_percent($boss) ?>%
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning d-flex align-items-center gap-2">
                <span aria-hidden="true">⚠️</span>
                Nessun boss attivo.
                <a href="<?= ADMIN_BOSS_PATH ?>" class="ms-auto btn btn-sm btn-warning fw-semibold">
                    Crea boss
                </a>
            </div>
        <?php endif; ?>

        <div class="row g-4">

            <!-- Menù di gestione -->
            <div class="col-12 col-md-4">
                <h2 class="h6 fw-semibold mb-3">Organizza</h2>
                <div class="d-grid gap-2">
                    <a href="<?= ADMIN_GUILD_PATH ?>" class="btn btn-outline-primary text-start fw-medium">
                        <img src="<?= HOME_PAGE_ICONS[1][2] ?>" class="img-dashboard-admin" alt=""> ️
                        Gestisci gilde
                    </a>
                    <a href="<?= ADMIN_BOSS_PATH ?>" class="btn btn-outline-danger text-start fw-medium">
                        <img src="<?= HOME_PAGE_ICONS[3][2] ?>" class="img-dashboard-admin" alt="">
                        Gestisci boss
                    </a>
                </div>
            </div>

            <!-- Ultimi utenti iscritti -->
            <div class="col-12 col-md-4">
                <h2 class="h6 fw-semibold mb-3">Ultimi iscritti</h2>
                <ul class="list-unstyled">
                    <?php foreach ($new_users as $row): ?>
                        <li class="d-flex align-items-center p-2 my-2 border rounded-4 shadow-sm bg-body-secondary gap-2 small">
                    <div class="feed-avatar flex-shrink-0"
                          aria-hidden="true">
                        <img src="<?= AVATAR_DEFAULTS[$row['class']] ?>" class="avatar-img" alt="">
                    </div>
                            <span class="fw-medium"><?= $row['username'] ?></span>
                            <span class="text-muted ms-auto">
                        <?= date('d/m', strtotime($row['created_at'])) ?>
                    </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Ultime azioni XP -->
            <div class="col-12 col-md-4">
                <h2 class="h6 fw-semibold mb-3">Ultime azioni XP</h2>
                <ul class="list-unstyled">
                    <?php foreach ($recent_actions as $a): ?>
                        <li class="d-flex align-items-center gap-3 p-3 my-2 border-bottom rounded bg-body-secondary">
                            <span class="fw-semibold "><?= $a['type'] ?></span>
                            -
                            <span class="text-muted text-truncate"><?= $a['username'] ?></span>
                            <span class="ms-auto fw-semibold text-success">
                        +<?= (int)$a['xp_gained'] ?>
                    </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/../footer.php'; ?>