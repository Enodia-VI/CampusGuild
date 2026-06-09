<?php

const ADMIN_DASHBOARD_PATH = "/CampusGuild/admin/dashboard.php";
const ADMIN_GUILD_PATH = "/CampusGuild/admin/guilds.php";
const ADMIN_BOSS_PATH = "/CampusGuild/admin/boss.php";
const USER_PROFILE_PATH = "/CampusGuild/user/profile.php";
const USER_GUILD_PATH = "/CampusGuild/user/myguild.php";
const ADD_ACTION_PATH = "/CampusGuild/user/addaction.php";
const LOGOUT_PATH = "/CampusGuild/user/logout.php";
const LOGIN_PATH = "/CampusGuild/user/login.php";
const REGISTER_PATH = "/CampusGuild/user/register.php";
const HOME_PATH = "/CampusGuild/index.php";
const STOPPAGE_PATH = "/CampusGuild/stop_page.php";
const STYLE_CSS_PATH = "/CampusGuild/assets/style.css";
const LEADERBOARD_PATH = "/CampusGuild/leaderboard.php";

const AVATAR_DEFAULTS = [
    'guerriero' => '/CampusGuild/assets/images/swordsman.png',
    'mago' => '/CampusGuild/assets/images/mage.png',
    'ladro' => '/CampusGuild/assets/images/thief.png',
    'ranger' => '/CampusGuild/assets/images/archer.png',
    'chierico' => '/CampusGuild/assets/images/priest.png',
    'bardo' => '/CampusGuild/assets/images/bard.png',
    "admin" => "/CampusGuild/assets/images/avatar.png",
];

const CLASS_ICONS = [
    'guerriero' => '/CampusGuild/assets/icons/warrior-icon.png',
    'mago' => '/CampusGuild/assets/icons/mage-icon.png',
    'ladro' => '/CampusGuild/assets/icons/rogue-icon.png',
    'ranger' => '/CampusGuild/assets/icons/ranger-icon.png',
    'chierico' => '/CampusGuild/assets/icons/priest-icon.png',
    'bardo' => '/CampusGuild/assets/icons/bard-icon.png',
];

const HOME_PAGE_ICONS =[
        [ 'Scegli la tua classe', 'Mago,Chierico,Guerriero,Ladro o Bardo. Ogni classe ha bonus diversi sulle azioni.',
            '/CampusGuild/assets/icons/choose-class.png'
            ],
        ['Unisciti alla tua gilda','La tua facoltà è la tua gilda. Insieme accumulate XP e scalate la classifica. ',
            '/CampusGuild/assets/icons/join-guild.png'
            ],
        ['Registra le tue azioni','Studia, supera esami, aiuta i compagni. Ogni azione reale diventa XP, oggetti o danni.',
            '/CampusGuild/assets/icons/register-actions.png'
            ],
        ['Sconfiggi i boss','Ogni sessione d\'esami è un boss collettivo. Porta la tua Gilda sulla vetta.',
            '/CampusGuild/assets/icons/defeat-boss.png']
];
const PAGE_LOGO = "/CampusGuild/assets/images/logo.png";

const BADGES_PROFILE = [
    'studio' => '/CampusGuild/assets/icons/study-icon.png',
    'esame' => '/CampusGuild/assets/icons/test-icon.png',
    'aiuto' => '/CampusGuild/assets/icons/help-icon.png',
    'sfida' => '/CampusGuild/assets/icons/challenge-icon.png',
    'evento' => '/CampusGuild/assets/icons/event-icon.png',
];

const LEADERBOARD_MEDAL = [
    'first' => '/CampusGuild/assets/images/first_pos.png',
    'second' => '/CampusGuild/assets/images/second_pos.png',
    'third' => '/CampusGuild/assets/images/third_pos.png',
];

const ADD_BUTTON = "/CampusGuild/assets/icons/add-button.png";
const game_config = [
    'xp_base' => 1000, // valore totale di xp da cui partono tutti gli utenti (1000 XP = lv 1)
    'max_level' => 999, // Livello massimo raggiungibile
    'multiplier' => 1.0,
    // Moltiplicatore di livelli utente.
    // Con 1.0 il livello di XP necessario per ogni livello è lineare:
    // LV 1:  1 * 1000 = 1000 XP necessari per lv 2
    // LV 2: 2 * 1000 = 2000 XP necessari per lv 3
    // LV 3: 3 * 1000 = 3000 XP necessari per lv 4
    // .....
    // (N.B. se cambiato, applicato dal lv successivo. Non è previsto nessun ricalcolo alla modifica. )

    'xp_base_guild' => 10000,
    'max_level_guild' => 999,
    'multiplier_guild' => 1.0
    // Ragionamento adottato anche nelle gilde. Con l'unica differenza
    // che nelle gilde abbiamo una differenza di xp iniziale a 10K
];
