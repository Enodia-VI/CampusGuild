<?php

require_once __DIR__ . '/utils.php';
function get_pageTitle($page_title) {
    // return
}

function registerLoggedUser($user){
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["user_email"] = $user["email"];
    $_SESSION['user_role'] = $user["role"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["logged_in"] = true;
}

function requireLogin() {
    if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: " . LOGIN_PATH);
        exit();
    }
}

function require_admin() {
    requireLogin();
    if($_SESSION['user_role'] != "admin"){
        header("Location:" . STOPPAGE_PATH);
    }
}

function requireGuest() {
    if (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        header("Location: profile.php");
        exit();
    }
}

function logout() {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit();
}

function is_logged_in(): bool {
    // Se esiste la chiave ed è true, l'utente è ufficialmente loggato
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function boss_hp_percent(array $boss): int {
    if($boss['hp_total'] === 0) return 0;
    return (int) round(($boss['hp_current']/ $boss['hp_total']) * 100);
}

function xp_progress_percent(int $currentXp, int $currentLevel, string $type): array {
    if($type === "user") {
        $xpForNextLevel = (int)(game_config['xp_base'] * ($currentLevel + 1) * game_config['multiplier']);
    }
    if($type === "guild") {
        $xpForNextLevel = (int)(game_config['xp_base_guild'] * ($currentLevel + 1) * game_config['multiplier_guild']);
    }

    if(!isset($xpForNextLevel)){
        return [
            'required' => 0,
            'percent'  => 0,
        ];
    }

    $xpMissing = max(0, $xpForNextLevel - $currentXp);
    $percent = min(100, (int)round(($currentXp / $xpForNextLevel) * 100));

    return [
        'required' => $xpMissing,   // XP ancora da guadagnare
        'percent'  => $percent,     // % sul totale del livello
    ];
}

function calculateXPGain(array $typeData, string $userClass): int
{
    $base = $typeData['gain'];

    // Calcolo base per tipo
    switch ($typeData['name']) {
        case 'studio':
            $ore  = $typeData['ore'] ?? 1;
            $base = $ore * $typeData['gain']; // es. 30 XP per ora
            break;
        case 'esame':
            $voto = $typeData['voto'] ?? 18;
            $lode = $typeData['lode'] ?? false;
            $base = (int) round(200 + (($voto - 18) / 12) * 300);
            if ($lode) $base += 100;
            break;
        // aiuto, sfida, evento: usano gain fisso dal DB, nessun campo extra
    }

    // Moltiplicatore classe
    $classBonus = [
        'studio' => 'mago',
        'aiuto'  => 'chierico',
        'sfida'  => 'ranger',
        'evento' => 'bardo',
    ];

    $bonusClass = $classBonus[$typeData['name']] ?? null;
    if ($bonusClass && $userClass === $bonusClass) {
        $base *= 2;
    }

    return $base;
}

function calculateDmg(array $typeData, string $userClass): int
{
    switch ($userClass) {
        case "guerriero":
            return $typeData['damage'] * 1.5;
        default:
            return $typeData['damage'];
    }
}

function calc_XPandLevel(int $currentXp, int $gain, int $currentLevel): array {
    $maxLevel = game_config['max_level'];

    // discrepanza nei livelli
    if ($currentLevel >= $maxLevel) {
        return [$currentXp, $currentLevel];
    }

    $newXp = $currentXp + $gain; //aggiorniamo xp

    while ($currentLevel < $maxLevel) {
        $xpRequired = game_config['xp_base'] * ($currentLevel + 1) * game_config['multiplier'];

        if ($newXp >= $xpRequired) {
            $newXp -= $xpRequired;
            $currentLevel++;
        } else {
            break;
        }
    }

    return [$newXp, $currentLevel];
}