<?php

require_once("session.php");

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$guilds = $dbh->getAllGuildsWithCountMembers();


// se tra la gilda c'è quella dell'utente la evidenzio
if (isset($_SESSION['user_id'])) {
    $user_guild = $dbh->getUserGuild($_SESSION["user_id"]);
}

$page_title = "Classifica";
$active_nav = "leaderboard";
$count = 0;

require_once("header.php");
?>

<div class="container py-4 justify-content-center align-items-center">

    <div class="d-flex align-items-center justify-content-center mb-4 gap-2">
        <div>
            <h1 class="h2 text-center fw-bold mb-0"> Top 10 Gilde</h1>
        </div>
    </div>

    <div class="row justify-content-center g-4">

        <div class="col-12 col-lg-7">

            <?php if (empty($guilds)): ?>
                <p class="text-muted">Nessuna gilda ancora</p>
            <?php endif; ?>

            <ol class="list-unstyled" aria-label="Classifica gilde">
                <?php foreach ($guilds as $guild): ?>
                    <li>
                        <div class="d-flex gap-2 border rounded-4 bg-white my-3 p-4">

                            <!-- Rank -->
                            <div class="">
                                <?php if ($count == 0): ?>
                                    <img src="<?= LEADERBOARD_MEDAL['first'] ?>" class="medal-img"
                                         alt="medaglia del primo posto">
                                <?php endif; ?>
                                <?php if ($count == 1): ?>
                                    <img src="<?= LEADERBOARD_MEDAL['second'] ?>" class="medal-img"
                                         alt="medaglia del secondo posto">
                                <?php endif; ?>
                                <?php if ($count == 2): ?>
                                    <img src="<?= LEADERBOARD_MEDAL['third'] ?>" class="medal-img"
                                         alt="medaglia del terzo posto">
                                <?php endif; ?>
                            </div>

                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-semibold"><?= $guild['name'] ?></span>
                                    <span class="badge rounded-pill fw-semibold"><?= $guild['level'] ?></span>
                                    <?php if (isset($user_guild) && $user_guild['name'] == $guild['name']): ?>
                                        <span class="badge bg-warning text-white rounded-pill"> La tua gilda </span>
                                    <?php endif; ?>
                                </div>

                                <div class="text-muted small">
                                    <?= $guild['faculty'] ?> - <?= $guild['membri_totali'] ?> membri
                                </div>
                                <!-- Progressbar XP -->
                                <div class="xp-bar mt-1"
                                     role="presentation" aria-hidden="true">
                                    <div class="xp-fill"
                                         style="width: <?= xp_progress_percent($guild['xp_total'], $guild['level'], "guild")['percent'] ?>%"></div>
                                </div>
                            </div>

                            <!-- Valore XP -->
                            <div class="text-end">
                                <div class="fw-bold" style="color: var(--cg-granite)">
                                    <?= number_format((int)$guild['xp_total']) ?>
                                </div>
                                <div class="text-muted" style="font-size: .7rem">XP totali</div>
                            </div>
                        </div>
                    </li>
                    <?php $count++; ?>
                <?php endforeach; ?>
            </ol>
        </div>

        <div class=""></div>
    </div>
</div>

<?php require_once("footer.php"); ?>
