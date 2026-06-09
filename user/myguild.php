<?php

require_once __DIR__ . "/../session.php";

requireLogin(); // da implementare controllo di login

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$guild = $dbh->getUserGuild($_SESSION["user_id"]);

$members = $dbh->getGuildMembers($guild['guild_id']);

$activeBoss = $dbh->getActiveBoss();

$guild_posts = $dbh->getGuildPosts($guild['guild_id']);


$action_location = "/CampusGuild/user/addAction.php";
$page_title = "My Guild";
$active_nav = "myguild";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST["action"] ?? '';
    $feed_content = $_POST["content"] ?? '';
    if ($action === "post_feed") {
        //controllo che il contenuto non sia vuoto
        if (strlen($feed_content) < 1) {
            $error = "Messaggio vuoto.";
        }
    }

    $dbh->postFeed_ForGuildId_OnUser($_SESSION["user_id"], $guild['guild_id'], $feed_content);
    header("Location: " . USER_GUILD_PATH);
    exit();
}
require_once __DIR__ . "/../header.php";
?>

<div class="container py-4">

    <!-- Presentazione Guild -->
    <div class="card-cg bg-white border border-secondary-subtle shadow rounded
    p-4 mb-4 d-flex flex-sm-row align-items-start gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h1 class="h4 fw-bold mb-0"><?= $guild['name'] ?></h1>
                <span class="badge bg-warning bg-gradient rounded-pill"><?= $guild['faculty'] ?></span>
            </div>
            <?php if ($guild['description']): ?>
                <p class="text-muted small mt-1 mb-0"><?= $guild['description'] ?></p>
            <?php endif; ?>
        </div>
        <div class="text-center text-sm-end ms-auto">
            <div class="fw-bold fs-5 text-cg-purple">
                <?= number_format((int)$guild['xp_total']) ?> XP
            </div>
            <div class="text-muted small"><?= count($members) ?> Avventurieri</div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Colonna sinistra -->
        <div class="col-12 col-lg-4">

            <!-- Boss attivo -->
            <?php if ($activeBoss): ?>
                <div class="boss-card p-3 mb-4">
                    <h2 class="h6 fw-bold text-white mb-1">
                        Boss del mese
                    </h2>
                    <p class="fw-semibold text-warning mb-2"><?= $activeBoss['name'] ?></p>
                    <div class="boss-hp-bar mb-1" role="progressbar"
                         aria-valuenow="<?= boss_hp_percent($activeBoss) ?>"
                         aria-valuemin="0" aria-valuemax="100"
                         aria-label="HP Boss: <?= boss_hp_percent($activeBoss) ?>%">
                        <div class="boss-hp-fill <?= boss_hp_percent($activeBoss) < 25 ? 'low' : '' ?>"
                             style="width: <?= boss_hp_percent($activeBoss) ?>%"></div>
                    </div>
                    <div class="d-flex justify-content-between small text-white-50">
                        <span><?= number_format((int)$activeBoss['hp_current']) ?> HP rimasti</span>
                        <span><?= boss_hp_percent($activeBoss) ?></span>
                    </div>
                    <a href="<?= $action_location ?>" class="btn btn-sm btn-custom-home-reverse w-100 mt-3 fw-semibold">
                        Attacca registrando un'azione
                    </a>
                </div>
            <?php endif; ?>

            <!-- Membri -->
            <h2 class="h6 fw-semibold mb-2">Avventurieri della gilda</h2>
            <ul class="list-unstyled">
                <?php foreach ($members as $member): ?>
                    <li class="d-flex align-items-center gap-2 px-3 py-2 mb-1 rounded-3 border bg-white">
                        <div class="feed-avatar rounded-circle border flex-shrink-0" aria-hidden="true">
                            <img src="<?= AVATAR_DEFAULTS[$member['class']] ?>" class="avatar-img"
                                 alt="avatar-images" id="avatarPreview">
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate"><?= $member['username'] ?></div>
                            <div class="text-muted">
                                Liv.<?= (int)$member['level'] ?> - <?= $member['xp_total'] ?> XP
                            </div>
                        </div>
                        <?php if ((int)$member['id'] === (int)$_SESSION['user_id']): ?>
                            <span class="bg-info fw-semibold bg-gradient text-white rounded-pill text-white px-2">Tu</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Feed gilda -->
        <div class="col-12 col-lg-8">

            <!-- Nuovo post -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3">
                    <h2 class="h6 fw-semibold mb-2"> Affiggi il tuo avviso nella taverna!</h2>
                    <form method="POST" action="<?= USER_GUILD_PATH ?>" id="post-form" novalidate>
                        <input type="hidden" name="token" value="$token">
                        <input type="hidden" name="guild_id" value="post_feed">
                        <div class="mb-2">
                            <label for="feed-content" class="visually-hidden">Messaggio</label>
                            <textarea class="form-control" id="feed-content" name="content"
                                      rows="2" maxlength="500" required
                                      placeholder="Fail il tuo annuncio..."
                                      aria-label="Testo del post"></textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <!-- <span class="text-muted small" id="char-count">0 / 500</span> -->
                            <button type="submit" class="btn btn-custom-primary btn-sm fw-semibold ms-auto">
                                Pubblica
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista post -->
            <div id="feed-list" aria-live="polite" aria-label="Feed della gilda">
                <?php if (empty($guild_posts)): ?>
                    <p class="text-muted text-center py-4">
                        Nessun post ancora. Saluta la tua gilda!
                    </p>
                <?php endif; ?>

                <?php foreach ($guild_posts as $post): ?>
                    <article class="rounded-4 border shadow-sm p-3 bg-white mb-2" id="post-<?= (int)$post['id'] ?>">
                        <div class="d-flex gap-2">
                            <div class="feed-avatar rounded-circle border flex-shrink-0" aria-hidden="true">
                                <img src="<?= AVATAR_DEFAULTS[$member['class']] ?>" class="avatar-img"
                                     alt="avatar-img" id="avatarPreview">
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-baseline gap-2 flex-wrap">
                                    <span class="fw-semibold small"><?= $post['username'] ?></span>
                                    <span class="feed-meta">
                                    <?= date('d/m H:i', strtotime($post['created_at'])) ?>
                                </span>
                                </div>
                                <p class="mb-2 mt-1 small"><?= $post['content'] ?></p>
                                <!-- Reaction-TBA -->
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once("../footer.php"); ?>
