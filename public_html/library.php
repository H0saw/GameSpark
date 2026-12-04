
<?php
require_once __DIR__ . '/../app/conn.php';

$zoekterm = trim($_GET['zoeken'] ?? '');

if ($zoekterm !== '') {
    $query = "SELECT * FROM `game data`
              WHERE naam LIKE :zoeken
              OR platform LIKE :zoeken
              OR genre LIKE :zoeken
              OR status LIKE :zoeken
              ORDER BY id DESC";

    $statement = $conn->prepare($query);
    $statement->execute([
        ':zoeken' => '%' . $zoekterm . '%'
    ]);
} else {
    $query = "SELECT * FROM `game data` ORDER BY id DESC";
    $statement = $conn->prepare($query);
    $statement->execute();
}

$games = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameSpark - Library</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

<header class="header">
    <h1>Game <span>Spark</span></h1>

    <nav>
        <a href="index.php">HOME</a>
        <a href="library.php">LIBRARY</a>
    </nav>
</header>

<main class="library-page">

    <div class="search-container">
        <form method="GET" action="library.php">
            <input
                type="text"
                name="zoeken"
                placeholder="Zoek een game..."
                value="<?= htmlspecialchars($zoekterm, ENT_QUOTES, 'UTF-8') ?>"
            >
        </form>
    </div>

    <div class="game-list">

        <?php if (empty($games)): ?>

            <p>
                <?php if ($zoekterm !== ''): ?>
                    Geen games gevonden.
                <?php else: ?>
                    Je library is nog leeg.
                <?php endif; ?>
            </p>

        <?php else: ?>

            <?php foreach ($games as $game): ?>

                <div class="library-row">

                    <div class="row-placeholder"></div>

                    <div class="row-information">

                        <h3>
                            <?= htmlspecialchars($game['naam'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p>
                            Platform:
                            <?= htmlspecialchars($game['platform'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            Genre:
                            <?= htmlspecialchars($game['genre'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            Release date:
                            <?= htmlspecialchars($game['release date'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            Status:
                            <?= htmlspecialchars($game['status'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            Beoordeling:
                            <?php
                            $rating = (string) ($game['beoordeling'] ?? '');

                            if (is_numeric($rating)) {
                                echo str_repeat('☆', (int) $rating);
                            } else {
                                echo htmlspecialchars($rating, ENT_QUOTES, 'UTF-8');
                            }
                            ?>
                        </p>

                    </div>

                    <a
                        class="view-button"
                        href="meldingen/edit.php?id=<?= (int) $game['id'] ?>"
                    >
                        Aanpassen
                    </a>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</main>

<footer class="footer">

    <div>
        <p>GameSpark - Your personal game library.</p>
    </div>

    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="library.php">Library</a>
    </div>

</footer>

</body>
</html>
