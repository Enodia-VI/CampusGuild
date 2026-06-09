<?php
// database.php
require_once __DIR__ . '/../includes/functions.php';
class DatabaseHelper{
    private $db;

    public function __construct($servername, $username, $password, $dbname, $port){
        $this->db = new mysqli($servername, $username, $password, $dbname, $port);
        if ($this->db->connect_error) {
            die("Connection failed: " . $this->db->connect_error);
        }
    }



    public function getActionHistory($user_id):array {
        $query = 'SELECT type, xp_gained, boss_damage, description, created_at
        FROM xp_actions WHERE user_id=?
        ORDER BY created_at DESC LIMIT 10';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i',$user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // DA MODIFICARE, icon non serve e va rimosso
    public function getActionHistoryWithIcons($user_id):array {
        $query = 'SELECT 
                        xa.type, 
                        xa.xp_gained, 
                        xa.boss_damage, 
                        xa.description, 
                        xa.created_at,
                        a.label
                    FROM xp_actions xa
                    JOIN actions a ON xa.type = a.name COLLATE utf8mb4_unicode_ci
                    WHERE xa.user_id = ?
                    ORDER BY xa.created_at DESC
                    LIMIT 10';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i',$user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserDataFromID($user_id){
        $query = "SELECT * FROM users WHERE id=?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i',$user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    public function checkLogin($email, $password){
        $query = "SELECT id, email, username, password_hash, role, class FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user !== null) {
            if (password_verify($password, $user["password_hash"])) {
                return $user;
            }
        }
        return null;
    }
    public function registerUser($email, $username, $password, $class, $guild_id): array
    {

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->query(
            'INSERT INTO users (email, password_hash, username, role , class , guild_id)
                VALUES (? , ? , ? , ? , ? , ?)',
            $email, $hash, $username,'user', $class, $guild_id
        );

        $user_id = $this->db->insert_id;
        // creo array per la sessione
        return [
            'id'       => $user_id,
            'email'    => $email,
            'username' => $username,
            'role'     => 'user'
        ];
    }

    private function query($query, ...$params) {
        $stmt = $this->db->prepare($query);

        if (!empty($params)) {
            // Costruisce la stringa dei tipi (es. "sssi" se passi 3 stringhe e 1 intero)
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_double($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }

            // Esegue il bind dinamico di tutti i parametri inseriti
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        // Se è una query di SELECT, ritorna le righe, altrimenti ritorna lo statement (per INSERT/UPDATE)
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        return $stmt;
    }

    public function getRows($query) {
        $stmt = $this->db->query($query);
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }

    public function getClassDataFromUserID($user_id) {
        $query = "SELECT classes.name, classes.label, classes.color FROM classes 
                    JOIN users ON users.class = classes.name
                    WHERE users.id=?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getUserDataWithGuild($user_id) {
        $query = "SELECT users.email, 
                         users.level, 
                         users.class, 
                         users.xp_total,
                         guilds.name AS guildname, 
                         guilds.faculty AS userfaculty  
                    FROM users 
                    LEFT JOIN guilds ON guilds.id = users.guild_id
                    WHERE users.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i',$user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // ================= DA AGGIORNARE E INSERIRE JOIN CON UTENTI PER OTTENERE DATI DA LI =================
    public function getClassRow($className) {

        $query = "SELECT * FROM classes WHERE name = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s',$className);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAllActions(): array
    {
        $query = "SELECT * FROM actions";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getActionRow(string $type) {

        $query = "SELECT * FROM actions WHERE name = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s',$type);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getUserLastActivities($user_id): array
    {
        $query = "SELECT type, xp_gained, boss_damage, description, created_at 
                    FROM xp_actions 
                    WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getActiveBoss() {
        $query = 'SELECT * FROM boss WHERE active = 1 LIMIT 1';
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addUserAction($user_id, $data): array
    {
        // =========== RECUPERO I DATI DELL'UTENTE
        $user = $this->getUserDataFromID($user_id);
        if (!$user) {
            return ['success' => false, 'errors' => ['Utente non trovato']];
        }

        $actionData = $this->getActionRow($data['type']);
        if (!$actionData) {
            return ['success' => false, 'errors' => ['Tipo azione non valido']];
        }
        $actionData = array_merge($actionData, $data);
        // Ora $actionData contiene sia 'gain', 'damage' (dal DB)
        // che 'ore', 'voto', 'lode', 'materia', 'description' (dal POST)


        // ===================== calcolo gli XP/DMG in base ai multiplier
        $xpGain = calculateXPGain($actionData, $user['class']); // apply the multiplier
        $dmg = calculateDmg($actionData, $user['class']);
        $description = $data['description'] ?? null;


        // ================   Registro gli XP guadagnati dall'utente:
        $result = calc_XPandLevel($user['xp_total'], $xpGain,$user['level']);
        $newxp = $result[0];
        $newlevel = $result[1];

        $this->db->begin_transaction();

        try {

            // =================== registro l'azione effettuata nella TABLES actions
            $query = 'INSERT INTO xp_actions (user_id, type, xp_gained, boss_damage, description)
                    VALUES (?, ?, ?, ?, ?)';
            $stmt = $this->db->prepare($query);
            $stmt->bind_param('isiis', $user_id, $data['type'], $xpGain, $dmg, $description);
            if (!$stmt->execute() || !$stmt->insert_id) {
                throw new RuntimeException("Errore INSERT xp_actions");
            }

            $query = 'UPDATE users SET xp_total = ?, level = ? WHERE id = ?';
            $stmt = $this->db->prepare($query);
            $stmt->bind_param('iii', $newxp, $newlevel, $user_id);
            if (!$stmt->execute() || $stmt->affected_rows < 1) {
                throw new RuntimeException("Errore UPDATE users");
            }


            // ================== Registro XP per la Gilda
            $query = 'UPDATE guilds SET xp_total = xp_total + ? WHERE id = ?';
            $stmt = $this->db->prepare($query);
            $stmt->bind_param('ii', $xpGain, $user['guild_id']);
            if (!$stmt->execute() || $stmt->affected_rows < 1) {
                throw new RuntimeException("Errore UPDATE guilds");
            }


            // =============== Registro il danno al boss
            $query = 'UPDATE boss SET hp_current = GREATEST(0,hp_current-?) WHERE active = 1';
            $stmt = $this->db->prepare($query);
            $stmt->bind_param('i', $dmg);
            if (!$stmt->execute()) {
                throw new RuntimeException("Errore UPDATE boss");
            }

            $this->db->commit();
            return ['success' => true, 'xp' => $xpGain];

        } catch (RuntimeException $e) {
            $this->db->rollback();
            error_log($e->getMessage());
            return ['success' => false, 'errors' => ['Errore durante la registrazione, riprova']];
        }
    }

    function countUsers(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'user'");
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return (int) $count ?? 0;
    }

    function countGuilds(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM guilds");
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return (int) $count ?? 0;
    }

    function countPosts(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM feed_posts WHERE visible = 1");
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return (int) $count ?? 0;
    }

    function countPostsNotVisible(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM feed_posts WHERE visible = 0");
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return (int) $count ?? 0;
    }

    function countXP(): int
    {
        $stmt = $this->db->prepare("SELECT SUM(xp_total) FROM users WHERE role = 'user'");
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return (int) $count ?? 0;
    }

    function getLastNewUsers($limit = 5): array
    {
        $query = "SELECT * FROM users WHERE role='user' ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getLastActions($limit = 5): array
    {
        $query = "SELECT * 
                    FROM xp_actions 
                    JOIN users ON xp_actions.user_id = users.id 
                    ORDER BY xp_actions.created_at DESC 
                    LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function disableBoss() {
        $query = "UPDATE boss SET active = 0 ";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
    }

    function insertNewBoss($name,int $hp_total, $start_date, $end_date){
        $active = 1;
        $query = 'INSERT INTO boss (name, hp_total, hp_current, active, start_date, end_date) VALUES (?, ?, ?, ? , ?, ?)';
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('siiiss', $name, $hp_total, $hp_total, $active,  $start_date, $end_date);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore INSERT xp_actions");
        }
    }

    function activateBossSelected($id) {
        $query = "UPDATE boss SET active = 1 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore UPDATE boss");
        }
    }

    function restoreBossHP($id_boss) {
        $query = "UPDATE boss SET hp_current = hp_total WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id_boss);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore UPDATE boss");
        }
    }

    function deleteBoss($id_boss) {
        $query = "DELETE FROM boss WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id_boss);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore DELETE boss");
        }
    }

    function getBossList(): array{
        $query = "SELECT * FROM boss ORDER BY active DESC, created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function checkGuild(string $guild_name): bool {
        $query = "SELECT COUNT(*) FROM guilds WHERE name = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $guild_name);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return $count > 0;
    }


    function createGuild($name, $faculty, $description) {
        $query = "INSERT INTO guilds (name, faculty, description) VALUES (?, ? , ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sss', $name, $faculty, $description);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore CREATE guild");
        }
    }

    function doesGuildAlreadyExist($guild_name,$id_guild) {
        $query = "SELECT * FROM guilds WHERE name = ? AND id = ? ";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('si', $guild_name, $id_guild);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return $count > 0;
    }

    function upgradeGuild($name, $faculty, $desc, $id) {
        $query = "UPDATE guilds SET name = ?, faculty=?, description=? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sssi', $name, $faculty, $desc, $id);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore UPDATE guild");
        }
    }

    function removeGuild($guild_id) {

        // Rimuovo la gilda dagli utenti
        $query = "UPDATE users SET guild_id = NULL WHERE guild_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $guild_id);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore UPDATE guild");
        }

        // Elimino la gilda
        $query = "DELETE FROM guilds WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $guild_id);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore DELETE guild");
        }
    }

    function getGuild($guild_id) {
        $query = "SELECT * FROM guilds WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $guild_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    function getUserGuild($user_id){
        $query = "SELECT * FROM guilds 
                    LEFT JOIN users ON users.guild_id = guilds.id WHERE users.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    function getGuildMembers($guild_id): array{
        $query = "SELECT * FROM users WHERE guild_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $guild_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getGuildWithCountUsers(): array {
        $query = "SELECT guilds.id, 
                        guilds.name, 
                        guilds.faculty, 
                        guilds.description, 
                        guilds.level, 
                        guilds.xp_total, 
                    COUNT(users.id) AS member_count
                    FROM guilds
                    LEFT JOIN users ON users.guild_id = guilds.id AND users.role = 'user'
                    GROUP BY guilds.id, guilds.level ,guilds.xp_total
                    ORDER BY guilds.level DESC, guilds.xp_total DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getGuildPosts($guild_id): array {
        $query = "SELECT feed_posts.id, feed_posts.content, feed_posts.created_at, users.username, users.class
                    FROM feed_posts
                    JOIN users ON users.id = feed_posts.user_id
                    WHERE feed_posts.guild_id = ?
                    ORDER BY feed_posts.created_at DESC LIMIT 20";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $guild_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getUserActionsStats(int $user_id): array {
        $query = "SELECT type, COUNT(*) as cnt, SUM(xp_gained) as tot_xp 
                    FROM xp_actions WHERE user_id = ?
                    GROUP BY type";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function postFeed_ForGuildId_OnUser(int $user_id,int $guild_id,string $feed_content) {
        $query = "INSERT INTO feed_posts (user_id, guild_id, content) VALUES(?, ? , ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('iis', $user_id, $guild_id, $feed_content);
        if (!$stmt->execute()) {
            throw new RuntimeException("Errore POST");
        }
    }

    function getActionsXP_Summary(int $user_id): array
    {
        $query = "SELECT type, SUM(xp_gained) AS totale_xp
                    FROM xp_actions
                    WHERE user_id = ?
                    GROUP BY type";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getAllGuildsWithCountMembers(): array
    {
        $query = "SELECT guilds.id, guilds.name, guilds.faculty, guilds.xp_total, guilds.level,
                    COUNT(users.id) AS membri_totali 
                    FROM guilds
                    LEFT JOIN users ON users.guild_id = guilds.id
                    GROUP BY guilds.id, guilds.name, guilds.faculty, guilds.xp_total, guilds.level
                    ORDER BY guilds.level DESC, guilds.xp_total DESC LIMIT 10";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function doesEmailAlreadyExist($email): bool{
        $query = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    function doesUsernameAlreadyExist($username): bool{
        $query = "SELECT id FROM users WHERE username = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}