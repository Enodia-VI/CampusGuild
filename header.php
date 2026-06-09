<?php
$page_title = $page_title ?? 'CampusGuild';
$active_nav = $active_nav ?? '';
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CampusGuild - la piattaforma RPG per gli studenti del campus">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title> <?= $page_title ?> - CampusGuild </title>

    <link rel="stylesheet" href="<?= STYLE_CSS_PATH ?>">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-cg border-bottom shadow sticky-top" aria-label="Navigazione principale">
    <div class="container">

        <a class="navbar-brand text-white fw-semibold d-flex align-items-center gap-2" href="<?= HOME_PATH ?>">
            <img src="<?= PAGE_LOGO ?>" class="page-logo" alt="">
            CampusGuild
        </a>

        <button
                class="navbar-toggler border-0 d-md-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain"
                aria-controls="navbarMain"
                aria-expanded="false"
                aria-label="Apri menu di navigazione"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-md-0 gap-1">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="navbar-link d-flex nav-item align-items-center px-2">
                        <a class="text-decoration-none text-white" href="<?= USER_GUILD_PATH ?>">
                            La mia gilda
                        </a>
                    </li>
                <?php endif; ?>
                <li class="navbar-link d-flex nav-item align-items-center px-2">
                    <a class="text-decoration-none text-white" href="<?= LEADERBOARD_PATH ?>">
                        Classifica
                    </a>
                </li>
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == "admin"): ?>
                    <li class=" d-flex nav-item align-items-center px-2">
                        <a class="text-decoration-none text-white" href="<?= ADMIN_DASHBOARD_PATH ?>" aria-label="pulsante per dashboard admin">
                            Admin
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Lato Destro -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?php if ($userData): ?>
                    <span class="bg-warning text-sm fs-6 text-dark-emphasis rounded-5 px-2">
                    <?= number_format((int)$userData['xp_total']) ?> XP
                </span>
                    <!-- Lato Destro -->
                    <div class="dropdown">
                        <button
                                class="btn btn-sm btn-outline-light rounded-pill d-flex align-items-center gap-2"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-haspopup="true"
                        >
                        <img src="<?= CLASS_ICONS[$classData['name']] ?>" class="icon-class-header " alt="">
                            <?= $userData['username'] ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li>
                                <a class="dropdown-item" href="<?= USER_PROFILE_PATH ?>">
                                    Profilo
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= ADD_ACTION_PATH ?>">
                                    Registra Azione
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <!-- Logout via form POST -->
                                <form method="POST" action="<?= LOGOUT_PATH ?>" class="d-inline">
                                    <button type="submit" class="dropdown-item text-danger">
                                        Esci
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= LOGIN_PATH ?>" class="btn btn-sm btn-outline-light rounded-pill">Login</a>
                    <a href="<?= REGISTER_PATH ?>" class="btn btn-sm btn-outline-light rounded-pill">Registrati</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Inizio contenuto -->
<main id="main-content" tabindex="1">
