<?php
require_once("../session.php");

requireLogin();

$old = $result['old'] ?? [];
$errors = $result['errors'] ?? [];

$dbh = new DatabaseHelper("localhost", "root", "", "campusguild", 3306);

$allActions = $dbh->getAllActions();

$boss = $dbh->getActiveBoss();
$userClass = $dbh->getClassDataFromUserID($_SESSION['user_id']);

//  GESTIONE REQUEST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = handleActionPost($dbh);

    if ($result['success']) {
        header("Location: " . USER_PROFILE_PATH);
        exit;
    }

    // In caso di errore: NON fare exit, lascia cadere qui sotto
    $old = $result['old'] ?? [];
    $errors = $result['errors'] ?? [];
}

function sanitizeInput(array $post): array
{
    return [
            'type' => $post['type'] ?? '',
            'ore' => filter_var($post['ore'] ?? 1, FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1, 'max_range' => 8]]) ?: 1,
            'voto' => filter_var($post['voto'] ?? 18, FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 18, 'max_range' => 30]]) ?: 18,
            'lode' => isset($post['lode']),
            'materia' => htmlspecialchars(trim($post['materia'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'description' => htmlspecialchars(trim($post['description'] ?? ''), ENT_QUOTES, 'UTF-8'),
    ];
}

function validateAction(array $data): array
{
    $errors = [];
    $validTypes = ['studio', 'esame', 'aiuto', 'sfida', 'evento'];

    if (!in_array($data['type'], $validTypes, true)) {
        $errors['type'] = 'Seleziona un tipo di azione valido.';
    }

    if ($data['type'] === 'esame' && empty($data['materia'])) {
        $errors['materia'] = 'Inserisci la materia.';
    }

    return $errors;
}


function handleActionPost(DatabaseHelper $dbh): array
{

    $data = sanitizeInput($_POST);
    $errors = validateAction($data);

    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors, 'old' => $data];
    }

    // DA RIGUARDARE
    return $dbh->addUserAction($_SESSION['user_id'], $data);
}

require_once("../header.php");
?>

    <div class="container py-4">
        <div class="row justify-content-center pb-4">
            <div class="col-12 col-md-8 col-lg-6 pb-4">

                <h1 class="h4 fw-bold mb-1">Registra un'azione</h1>
                <p class="text-muted small mb-4"> Ogni azione ti dà XP e infligge danni al boss</p>


                <!-- Show degli errori -->
                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger" role="alert">
                        <p class="fw-semibold mb-1">Errori nella registrazione:</p>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err) : ?>
                                <li><?= $err ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Riepilogo BOSS -->
                <?php if ($boss): ?>
                    <div class="boss-card p-3 mb-4 d-flex align-items-center gap-3">
                        <span aria-hidden="true" class="fs-3">💀</span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"> <?= $boss['name'] ?></div>
                            <div class="boss-hp-bar mt-1" role="progressbar"
                                 aria-valuenow="<?= boss_hp_percent($boss) ?>"
                                 aria-valuemin="0" aria-valuemax="100"
                                 aria-label="HP boss">
                                <div class="boss-hp-fill <?= boss_hp_percent($boss) < 25 ? 'low' : '' ?>"
                                     style="width: <?= boss_hp_percent($boss) ?>%"></div>
                            </div>
                            <div class="small mt-1 text-white-50">
                                <?= (int)$boss['hp_current'] ?> / <?= $boss['hp_total'] ?> HP
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form azione -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" action="<?= ADD_ACTION_PATH ?>"
                              id="action-form" data-once
                              data-loading-text="Registrazione..." novalidate>

                            <!-- Tipo azione -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Tipo di azione</label>
                                <div class="row g-2" role="group" aria-label="Tipo azione">
                                    <?php foreach ($allActions as $action): ?>
                                        <div class="col-6 col-sm-4">
                                            <input type="radio" class="btn-check" name="type"
                                                   id="type-<?= $action['name'] ?>" value="<?= $action['name'] ?>"
                                                   required>
                                            <label class="btn d-flex flex-column align-items-center btn-outline-secondary w-100 p-2 rounded-3 text-center h-100"
                                                   for="type-<?= $action['name'] ?>">
                                                <img src="<?= BADGES_PROFILE[$action['name']] ?>" class="img-actions" alt="">
                                                <span class="fw-semibold small"><?= $action['label'] ?></span>
                                                <span class="d-block text-muted">+ <?= $action['gain'] ?> XP</span>
                                                <span class="d-block text-muted">- <?= $action['damage'] ?> Danni</span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Campi dinamici per tipo -->
                            <div id="fields-studio" class="action-fields mb-3" hidden>
                                <label for="ore" class="form-label fw-medium">Ore di studio</label>
                                <input type="number" class="form-control" id="ore" name="ore"
                                       min="1" max="8" value="<?= $old['ore'] ?? 1 ?>"
                                       aria-describedby="ore-hint">
                                <div id="ore-hint" class="form-text">Max 8 ore al giorno</div>
                            </div>

                            <div id="fields-esame" class="action-fields mb-3" hidden>
                                <div class="mb-3">
                                    <label for="materia" class="form-label fw-medium">Materia</label>
                                    <input type="text" class="form-control" id="materia" name="materia"
                                           maxlength="100" placeholder="es.Algoritmi e Strutture Dati"
                                           value="<?= htmlspecialchars($old['materia'] ?? '') ?>">
                                </div>

                                <div class="row g-2 align-items-end">
                                    <div class="col-8">
                                        <label for="voto" class="form-label fw-medium">Voto</label>
                                        <input type="number" class="form-control" id="voto" name="voto"
                                               min="18" max="30" value="<?= $old['voto'] ?? 18 ?>">
                                    </div>
                                    <div class="col-4">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox"
                                                   id="lode" name="lode"
                                                    <?= ($old['lode'] ?? false) ? 'checked' : '' ?>>
                                            <label class="form-check-label fw-medium" for="lode">
                                                Lode *
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="fields-aiuto" class="action-fields mb-3" hidden>
                                <label for="desc-aiuto" class="form-label fw-medium">Descrizione sessione</label>
                                <input type="text" class="form-control" id="desc-aiuto" name="description"
                                       maxlength="200" placeholder="es. Studio Macroeconomia - 4 partecipanti"
                                       value="<?= htmlspecialchars($old['description'] ?? '') ?>">
                            </div>

                            <div id="fields-evento" class="action-fields mb-3" hidden>
                                <label for="desc-evento" class="form-label fw-medium">Nome evento</label>
                                <input type="text" class="form-control" id="desc-evento" name="description"
                                       maxlength="200" placeholder="es. Hackathon campus 2026"
                                       value="<?= htmlspecialchars($old['description'] ?? '') ?>">
                            </div>

                            <div id="fields-sfida" class="action-fields mb-3" hidden>
                                <label for="desc-sfida" class="form-label fw-medium">Dettaglio sfida(Opzionale)</label>
                                <input type="text" class="form-control" id="desc-sfida" name="description"
                                       maxlength="200" placeholder="es. Quiz Fisica vs Ingegneria"
                                       value="<?= htmlspecialchars($old['description'] ?? '') ?>">
                                <!--<fieldset class="mb-4">
                                    <label for="guild_id" class="form-label fw-medium">Corso di Laurea </label>
                                    <select
                                            class="form-select"
                                            id="guild_id"
                                            name="guild_id"
                                            required aria-required="true"
                                    >
                                        <option value="">

                                        </option>
                                        <?php /*foreach ($guilds as $g): */ ?>
                                            <option
                                                    value="<?php /*= (int)$g['id'] */ ?>"
                                            >
                                                <?php /*= $g['name'] */ ?> - <?php /*= $g['faculty'] */ ?>
                                            </option>
                                        <?php /*endforeach; */ ?>
                                    </select>
                                </fieldset>-->
                            </div>

                            <!-- Anteprima XP -->
                            <div id="xp-preview" class="alert alert-light border mb-3 small" hidden>
                                XP stimati <strong id="xp-stima">-</strong>
                                Danno boss: <strong id="dmg-stima">-</strong>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-custom-primary btn-lg fw-semibold">
                                    Registra azione
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Ultime attività -->
                <!--
                <?php
                $recent = $dbh->getUserLastActivities($_SESSION['user_id'])
                ?>
                <?php if ($recent) : ?>
                    <h2 class="h6 fw-semibold mt-4 mb-2">Ultime azioni</h2>
                    <ul class="list-unstyled">
                        <?php foreach ($recent as $activity) : ?>
                            <li class="d-flex justify-content-between align-items-center
                                        border rounded-3 px-3 py-2 mb-2 bg-white small">
                                <span>
                                    <?= $activity['type'] ?>
                                    <?php if ($activity['description']): ?>
                                        <span class="text-muted">- <?= $activity['description'] ?></span>
                                    <?php endif; ?>
                                </span>
                                <span class="fw-semibold text-success ms-2">+<?= $activity['xp_gained'] ?> XP</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?> -->
            </div>
        </div>
    </div>


    <script>
        (function () {
            const radios = document.querySelectorAll('input[name="type"]');
            const allFields = document.querySelectorAll('.action-fields');
            const preview = document.getElementById('xp-preview');
            const xpStima = document.getElementById('xp-stima');
            const dmgStima = document.getElementById('dmg-stima');
            <?php $actionsByName = array_column($allActions, null, 'name'); ?>

            // hardcoded values
            const userClass = "<?= $userClass['name'] ?>";
            const mults    = { studio: { mago: 2 }, aiuto: { chierico: 2 }, sfida: { ranger: 2 }, evento: { bardo: 2 } };
            const dmgMults = { guerriero: 2 };

            const damages = {
                studio: <?= $actionsByName['studio']['damage'] ?>,
                esame:  <?= $actionsByName['esame']['damage'] ?>,
                aiuto:  <?= $actionsByName['aiuto']['damage'] ?>,
                sfida:  <?= $actionsByName['sfida']['damage'] ?>,
                evento: <?= $actionsByName['evento']['damage'] ?>,
            };

            function calcolaMoltiplicatore(type) {
                return mults[type]?.[userClass] ?? 1;
            }

            function calcolaMoltiplicatoreDanno() {
                return dmgMults[userClass] ?? 1;
            }

            function estimateXP(type) {
                const ore  = parseInt(document.getElementById('ore')?.value  || 1);
                const voto = parseInt(document.getElementById('voto')?.value || 18);
                const lode = document.getElementById('lode')?.checked;
                let base = 0;

                if (type === 'studio') {
                    base = Math.min(8, Math.max(1, ore)) * 30;
                } else if (type === 'esame') {
                    base = Math.round(200 + ((Math.min(30, Math.max(18, voto)) - 18) / 12) * 300);
                    if (lode) base = Math.round(base * 1.5);
                } else if (type === 'aiuto')  base = <?= $actionsByName['aiuto']['gain'] ?>;
                else if (type === 'sfida')  base = <?= $actionsByName['sfida']['gain'] ?>;
                else if (type === 'evento') base = <?= $actionsByName['evento']['gain'] ?>;

                return Math.round(base * calcolaMoltiplicatore(type));
            }

            function estimateDamage(type) {
                const ore  = parseInt(document.getElementById('ore')?.value  || 1);
                const voto = parseInt(document.getElementById('voto')?.value || 18);
                const lode = document.getElementById('lode')?.checked;
                let base = 0;

                if (type === 'studio') {
                    base = Math.round(damages.studio * (ore / 8));
                } else if (type === 'esame') {
                    base = Math.round(damages.esame * (voto / 30));
                    if (lode) base = Math.round(base * 1.5);
                } else {
                    base = damages[type] ?? 0;
                }

                return Math.round(base * calcolaMoltiplicatoreDanno());
            }

            function showFields(type) {
                allFields.forEach(field => field.hidden = true);
                const el = document.getElementById('fields-' + type);
                if (el) el.hidden = false;

                const xp  = estimateXP(type);
                const dmg = estimateDamage(type);
                if (xp > 0) {
                    xpStima.textContent  = '+' + xp  + ' XP';
                    dmgStima.textContent = '-' + dmg + ' HP';
                    preview.hidden = false;
                } else {
                    preview.hidden = true;
                }
            }

            radios.forEach(r => r.addEventListener('click', () => {
                showFields(r.value);
            }));

            ['ore', 'voto', 'lode'].forEach(id => {
                document.getElementById(id)?.addEventListener('input', () => {
                    const checked = document.querySelector('input[name="type"]:checked');
                    if (checked) showFields(checked.value);
                });
            });

            const checked = document.querySelector('input[name="type"]:checked');
            if (checked) showFields(checked.value);
        })();
    </script>

<?php require_once("../footer.php") ?>