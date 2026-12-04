
<?php
session_start();

require_once __DIR__ . '/../app/conn.php';

// Kleine helper om tekst veilig op de pagina te tonen.
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// AJAX-acties voor folders en drag-and-drop.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');

    try {
        $action = $_POST['action'];

        // Nieuwe folder maken.
        if ($action === 'create_folder') {
            $naam = trim($_POST['naam'] ?? '');

            if ($naam === '') {
                throw new Exception('Vul een foldernaam in.');
            }

            $stmt = $conn->prepare(
                "INSERT INTO folders (naam, volgorde) VALUES (?, 9999)"
            );
            $stmt->execute([$naam]);

            echo json_encode(['success' => true]);
            exit;
        }

        // Folder hernoemen.
        if ($action === 'rename_folder') {
            $id = (int) ($_POST['id'] ?? 0);
            $naam = trim($_POST['naam'] ?? '');

            if ($id < 1 || $naam === '') {
                throw new Exception('Ongeldige foldergegevens.');
            }

            $stmt = $conn->prepare(
                "UPDATE folders SET naam = ? WHERE id = ?"
            );
            $stmt->execute([$naam, $id]);

            echo json_encode(['success' => true]);
            exit;
        }

        // Folder verwijderen. Games blijven bestaan en worden los geplaatst.
        if ($action === 'delete_folder') {
            $id = (int) ($_POST['id'] ?? 0);

            $conn->beginTransaction();

            $stmt = $conn->prepare(
                "UPDATE `game data` SET folder_id = NULL WHERE folder_id = ?"
            );
            $stmt->execute([$id]);

            $stmt = $conn->prepare(
                "DELETE FROM folders WHERE id = ?"
            );
            $stmt->execute([$id]);

            $conn->commit();

            echo json_encode(['success' => true]);
            exit;
        }

        // Game verwijderen.
        if ($action === 'delete_game') {
            $id = (int) ($_POST['id'] ?? 0);

            $stmt = $conn->prepare(
                "DELETE FROM `game data` WHERE id = ?"
            );
            $stmt->execute([$id]);

            if (isset($_SESSION['recent_games'])) {
                $_SESSION['recent_games'] = array_values(
                    array_diff($_SESSION['recent_games'], [$id])
                );
            }

            echo json_encode(['success' => true]);
            exit;
        }

        // Nieuwe volgorde en folderindeling opslaan.
        if ($action === 'save_order') {
            $items = json_decode($_POST['items'] ?? '[]', true);

            if (!is_array($items)) {
                throw new Exception('Ongeldige volgorde.');
            }

            $conn->beginTransaction();

            $gameStmt = $conn->prepare(
                "UPDATE `game data`
                 SET volgorde = ?, folder_id = ?
                 WHERE id = ?"
            );

            $folderStmt = $conn->prepare(
                "UPDATE folders SET volgorde = ? WHERE id = ?"
            );

            $order = 0;

            foreach ($items as $item) {
                $type = $item['type'] ?? '';
                $id = (int) ($item['id'] ?? 0);

                if ($id < 1) {
                    continue;
                }

                if ($type === 'folder') {
                    $folderStmt->execute([$order, $id]);
                }

                if ($type === 'game') {
                    $folderId = isset($item['folder_id'])
                        ? (int) $item['folder_id']
                        : null;

                    if ($folderId === 0) {
                        $folderId = null;
                    }

                    $gameStmt->execute([$order, $folderId, $id]);
                }

                $order++;
            }

            $conn->commit();

            echo json_encode(['success' => true]);
            exit;
        }

        throw new Exception('Onbekende actie.');

    } catch (Throwable $error) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $error->getMessage()
        ]);
        exit;
    }
}

// Games ophalen.
$stmt = $conn->query(
    "SELECT * FROM `game data` ORDER BY volgorde ASC, id ASC"
);
$games = $stmt->fetchAll();

// Folders ophalen.
$stmt = $conn->query(
    "SELECT * FROM folders ORDER BY volgorde ASC, id ASC"
);
$folders = $stmt->fetchAll();

// Games per folder bewaren.
$gamesByFolder = [];

foreach ($games as $game) {
    $folderId = $game['folder_id'];

    if ($folderId !== null) {
        $gamesByFolder[$folderId][] = $game;
    }
}

// Losse games en folders samenvoegen.
$rootItems = [];

foreach ($games as $game) {
    if ($game['folder_id'] === null) {
        $rootItems[] = [
            'type' => 'game',
            'data' => $game
        ];
    }
}

foreach ($folders as $folder) {
    $rootItems[] = [
        'type' => 'folder',
        'data' => $folder
    ];
}

usort($rootItems, function ($a, $b) {
    return (int) $a['data']['volgorde'] <=> (int) $b['data']['volgorde'];
});

// Geselecteerde game ophalen.
$selectedGame = null;
$selectedId = isset($_GET['game']) ? (int) $_GET['game'] : 0;

if ($selectedId > 0) {
    foreach ($games as $game) {
        if ((int) $game['id'] === $selectedId) {
            $selectedGame = $game;
            break;
        }
    }

    // Recent geopende games bijhouden in de sessie.
    if ($selectedGame) {
        if (!isset($_SESSION['recent_games'])) {
            $_SESSION['recent_games'] = [];
        }

        $_SESSION['recent_games'] = array_values(
            array_diff($_SESSION['recent_games'], [$selectedId])
        );

        array_unshift($_SESSION['recent_games'], $selectedId);
        $_SESSION['recent_games'] = array_slice(
            $_SESSION['recent_games'], 0, 6
        );
    }
}

// Recente games opzoeken.
$recentGames = [];

foreach ($_SESSION['recent_games'] ?? [] as $recentId) {
    foreach ($games as $game) {
        if ((int) $game['id'] === (int) $recentId) {
            $recentGames[] = $game;
            break;
        }
    }
}

require_once __DIR__ . '/header.php';
?>

<div class="home-layout">

    <!-- LINKERKANT: RECENT GEOPEND -->

    <aside class="sidebar">
        <a href="meldingen/create.php" class="add-game">
            + Add Game
        </a>

        <div class="sidebar-content">
            <h3 class="sidebar-heading">YOUR ACTIVITY</h3>

            <a href="index.php" class="sidebar-button">
                Welcome
            </a>

            <div class="sidebar-button active">
                Recent games
            </div>

            <div class="recent-list">
                <?php if (empty($recentGames)): ?>
                    <p class="empty-message">
                        Je hebt nog geen games geopend.
                    </p>
                <?php endif; ?>

                <?php foreach ($recentGames as $game): ?>
                    <a
                        href="index.php?game=<?= (int) $game['id'] ?>"
                        class="recent-game"
                    >
                        <?php if (!empty($game['afbeelding'])): ?>
                            <img
                                class="small-placeholder"
                                src="<?= e($game['afbeelding']) ?>"
                                alt=""
                            >
                        <?php else: ?>
                            <div class="small-placeholder"></div>
                        <?php endif; ?>

                        <div class="recent-information">
                            <strong><?= e($game['naam']) ?></strong>
                            <p><?= e($game['platform']) ?></p>
                            <p><?= e($game['status']) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>


    <!-- MIDDEN: WELKOMST -->

    <main class="game-details">
        <div class="welcome-card">
            <p class="welcome-label">YOUR PERSONAL GAME LIBRARY</p>
            <h2>Welcome to <span>GameSpark</span></h2>

            <p>
                Al je games op één plek. Open een game uit je library
                om de informatie te bekijken.
            </p>

            <div class="welcome-stats">
                <div>
                    <strong><?= count($games) ?></strong>
                    <span>Games</span>
                </div>

                <div>
                    <strong><?= count($folders) ?></strong>
                    <span>Folders</span>
                </div>
            </div>
        </div>
    </main>


    <!-- RECHTERKANT: GAMES EN FOLDERS -->

    <aside class="right-sidebar">
        <div class="library-heading">
            <div>
                <h2>My Library</h2>
                <p><?= count($games) ?> games · <?= count($folders) ?> folders</p>
            </div>

            <button class="add-folder" id="addFolder">
                + Folder
            </button>
        </div>

        <div class="library-games" id="libraryItems">

            <?php foreach ($rootItems as $item): ?>

                <?php if ($item['type'] === 'game'): ?>
                    <?php $game = $item['data']; ?>

                    <div
                        class="library-game draggable-item"
                        draggable="true"
                        data-type="game"
                        data-id="<?= (int) $game['id'] ?>"
                    >
                        <a href="index.php?game=<?= (int) $game['id'] ?>">
                            <?php if (!empty($game['afbeelding'])): ?>
                                <img
                                    class="library-placeholder"
                                    src="<?= e($game['afbeelding']) ?>"
                                    alt="<?= e($game['naam']) ?>"
                                >
                            <?php else: ?>
                                <div class="library-placeholder game-placeholder">
                                    <span>GAME</span>
                                </div>
                            <?php endif; ?>

                            <p><?= e($game['naam']) ?></p>
                        </a>
                    </div>

                <?php else: ?>
                    <?php $folder = $item['data']; ?>

                    <div
                        class="library-folder draggable-item"
                        draggable="true"
                        data-type="folder"
                        data-id="<?= (int) $folder['id'] ?>"
                    >
                        <div class="folder-top">
                            <div class="folder-icon">
                                <span>📁</span>
                            </div>

                            <div class="folder-actions">
                                <button
                                    type="button"
                                    class="folder-action rename-folder"
                                    data-id="<?= (int) $folder['id'] ?>"
                                    data-name="<?= e($folder['naam']) ?>"
                                    title="Hernoemen"
                                >Edit</button>

                                <button
                                    type="button"
                                    class="folder-action delete-folder"
                                    data-id="<?= (int) $folder['id'] ?>"
                                    title="Verwijderen"
                                >X</button>
                            </div>
                        </div>

                        <p class="folder-name"><?= e($folder['naam']) ?></p>

                        <div
                            class="folder-drop-area"
                            data-folder-id="<?= (int) $folder['id'] ?>"
                        >
                            <?php foreach ($gamesByFolder[$folder['id']] ?? [] as $game): ?>
                                <div
                                    class="folder-game draggable-item"
                                    draggable="true"
                                    data-type="game"
                                    data-id="<?= (int) $game['id'] ?>"
                                >
                                    <a href="index.php?game=<?= (int) $game['id'] ?>">
                                        <?php if (!empty($game['afbeelding'])): ?>
                                            <img
                                                src="<?= e($game['afbeelding']) ?>"
                                                alt=""
                                            >
                                        <?php else: ?>
                                            <span class="mini-game-placeholder">G</span>
                                        <?php endif; ?>

                                        <span><?= e($game['naam']) ?></span>
                                    </a>
                                </div>
                            <?php endforeach; ?>

                            <?php if (empty($gamesByFolder[$folder['id']])): ?>
                                <p class="drop-hint">Sleep games hierheen</p>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

        <?php if (empty($rootItems)): ?>
            <p class="empty-message library-empty">
                Je library is nog leeg. Voeg je eerste game toe!
            </p>
        <?php endif; ?>

        <p class="drag-help">
            Sleep games naar een folder om ze te verplaatsen.
        </p>
    </aside>

</div>


<!-- GAME POPUP -->

<?php if ($selectedGame): ?>
    <div class="game-modal-overlay">
        <div class="game-modal">

            <a href="index.php" class="close-button">X</a>

            <div class="modal-game-top">
                <?php if (!empty($selectedGame['afbeelding'])): ?>
                    <img
                        src="<?= e($selectedGame['afbeelding']) ?>"
                        alt="<?= e($selectedGame['naam']) ?>"
                        class="modal-game-image"
                    >
                <?php else: ?>
                    <div class="modal-game-image modal-placeholder">
                        GAME
                    </div>
                <?php endif; ?>

                <div class="modal-game-info">
                    <p class="welcome-label">GAME DETAILS</p>
                    <h2><?= e($selectedGame['naam']) ?></h2>
                    <p><?= e($selectedGame['platform']) ?></p>
                    <p><?= e($selectedGame['genre']) ?></p>
                    <p><?= e($selectedGame['status']) ?></p>
                </div>
            </div>

            <div class="modal-information">
                <h3>About this game</h3>

                <p>
                    <?= !empty($selectedGame['beschrijving'])
                        ? nl2br(e($selectedGame['beschrijving']))
                        : 'Er is nog geen beschrijving toegevoegd.' ?>
                </p>
            </div>

            <div class="modal-information modal-extra">
                <div>
                    <span>Release date</span>
                    <strong><?= e($selectedGame['release date']) ?></strong>
                </div>

                <div>
                    <span>Rating</span>
                    <strong>
                        <?= !empty($selectedGame['beoordeling'])
                            ? e($selectedGame['beoordeling'])
                            : 'Geen beoordeling' ?>
                    </strong>
                </div>
            </div>

            <div class="details-buttons">
                <a href="meldingen/edit.php?id=<?= (int) $selectedGame['id'] ?>">
                    Edit Game
                </a>

                <button
                    type="button"
                    class="delete-game-button"
                    data-id="<?= (int) $selectedGame['id'] ?>"
                >
                    Delete Game
                </button>
            </div>

        </div>
    </div>
<?php endif; ?>


<script>
// Verzoek naar index.php sturen.
async function sendAction(action, data = {}) {
    const formData = new FormData();

    formData.append('action', action);

    for (const key in data) {
        formData.append(key, data[key]);
    }

    const response = await fetch('index.php', {
        method: 'POST',
        body: formData
    });

    const result = await response.json();

    if (!result.success) {
        alert(result.message || 'Er ging iets mis.');
        return false;
    }

    return true;
}


// Nieuwe folder maken.
document.getElementById('addFolder')?.addEventListener('click', async () => {
    const naam = prompt('Hoe wil je de folder noemen?');

    if (!naam || !naam.trim()) return;

    const success = await sendAction('create_folder', {
        naam: naam.trim()
    });

    if (success) location.reload();
});


// Folder hernoemen.
document.querySelectorAll('.rename-folder').forEach(button => {
    button.addEventListener('click', async () => {
        const nieuweNaam = prompt(
            'Nieuwe foldernaam:',
            button.dataset.name
        );

        if (!nieuweNaam || !nieuweNaam.trim()) return;

        const success = await sendAction('rename_folder', {
            id: button.dataset.id,
            naam: nieuweNaam.trim()
        });

        if (success) location.reload();
    });
});


// Folder verwijderen.
document.querySelectorAll('.delete-folder').forEach(button => {
    button.addEventListener('click', async () => {
        if (!confirm('Weet je zeker dat je deze folder wilt verwijderen? De games blijven bestaan.')) {
            return;
        }

        const success = await sendAction('delete_folder', {
            id: button.dataset.id
        });

        if (success) location.reload();
    });
});


// Game verwijderen.
document.querySelectorAll('.delete-game-button').forEach(button => {
    button.addEventListener('click', async () => {
        if (!confirm('Weet je zeker dat je deze game wilt verwijderen?')) {
            return;
        }

        const success = await sendAction('delete_game', {
            id: button.dataset.id
        });

        if (success) location.href = 'index.php';
    });
});


// Drag-and-drop.
let draggedItem = null;

document.querySelectorAll('.draggable-item').forEach(item => {
    item.addEventListener('dragstart', event => {
        draggedItem = item;
        event.dataTransfer.effectAllowed = 'move';
        item.classList.add('is-dragging');
    });

    item.addEventListener('dragend', () => {
        item.classList.remove('is-dragging');

        document.querySelectorAll('.drag-over').forEach(element => {
            element.classList.remove('drag-over');
        });
    });

    item.addEventListener('dragover', event => {
        event.preventDefault();

        if (item.dataset.type === 'folder' &&
            draggedItem?.dataset.type === 'game') {
            item.classList.add('drag-over');
        }
    });

    item.addEventListener('dragleave', () => {
        item.classList.remove('drag-over');
    });

    item.addEventListener('drop', async event => {
        event.preventDefault();
        event.stopPropagation();

        item.classList.remove('drag-over');

        if (!draggedItem || draggedItem === item) return;

        // Game in een folder plaatsen.
        if (
            item.dataset.type === 'folder' &&
            draggedItem.dataset.type === 'game'
        ) {
            const dropArea = item.querySelector('.folder-drop-area');

            if (dropArea) {
                const hint = dropArea.querySelector('.drop-hint');
                hint?.remove();
                dropArea.appendChild(draggedItem);
            }
        } else {
            // Items naast elkaar verplaatsen.
            item.parentNode.insertBefore(draggedItem, item);
        }

        await saveLibraryOrder();
    });
});


// Een game terug naar de losse games slepen.
const library = document.getElementById('libraryItems');

library?.addEventListener('dragover', event => {
    event.preventDefault();
});

library?.addEventListener('drop', async event => {
    if (event.target.closest('.folder-drop-area')) return;

    event.preventDefault();

    if (!draggedItem || draggedItem.dataset.type !== 'game') return;

    library.appendChild(draggedItem);
    await saveLibraryOrder();
});


// Volgorde van de hele library naar PHP sturen.
async function saveLibraryOrder() {
    const items = [];

    library.querySelectorAll(':scope > .draggable-item').forEach(item => {
        if (item.dataset.type === 'game') {
            items.push({
                type: 'game',
                id: item.dataset.id,
                folder_id: null
            });
        }

        if (item.dataset.type === 'folder') {
            items.push({
                type: 'folder',
                id: item.dataset.id
            });

            item.querySelectorAll('.folder-drop-area > .draggable-item').forEach(game => {
                items.push({
                    type: 'game',
                    id: game.dataset.id,
                    folder_id: item.dataset.id
                });
            });
        }
    });

    const success = await sendAction('save_order', {
        items: JSON.stringify(items)
    });

    if (!success) location.reload();
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
