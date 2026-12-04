<?php
$bericht = 'Game toegevoegd aan bibliotheek'; 



?>

<?php

if (isset($_GET['bericht'])) {
    echo '<p>' . htmlspecialchars($_GET['bericht']) . '</p>';
}

?>

<?php require_once __DIR__ . '/../../app/conn.php'; ?>

<?php
$query = 'SELECT * FROM  `game data`  ORDER BY id DESC';
$statement = $conn->prepare($query);
$statement->execute();
$game_data = $statement->fetchAll(); ?>


<?php if ($game_data === []): ?>


  <p>Game is nog niet toegevoegd.</p>
<?php else: ?>
  <table>
  <thead>
    <tr>
      <th scope="col">Naam</th>
      <th scope="col">Afbeelding</th>
      <th scope="col">Platform</th>
      <th scope="col">Genre</th>
      <th scope="col">Release date</th>
      <th scope="col">Status</th>
      <th scope="col">Beschrijving</th>
      <th scope="col">Beoordeling</th>
      <th scope="col">Datum van toevoeging</th>
      <th scope="col">Acties</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($game_data as $games): ?>
     <tr>
         <td><?= htmlspecialchars($games['naam'], ENT_QUOTES, 'UTF-8') ?></td>
         <td><?= htmlspecialchars($games['afbeelding'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
         <td><?= htmlspecialchars($games['platform'], ENT_QUOTES, 'UTF-8') ?></td>
         <td><?= htmlspecialchars($games['genre'], ENT_QUOTES, 'UTF-8') ?></td>
         <td><?= htmlspecialchars($games['release date'], ENT_QUOTES, 'UTF-8') ?></td>
         <td><?= htmlspecialchars($games['status'], ENT_QUOTES, 'UTF-8') ?></td>
         <td><?= htmlspecialchars($games['beschrijving'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
         <td><?= htmlspecialchars($games['beoordeling'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
         <td><a href="edit.php?id=<?= $games['id'] ?>">Aanpassen</a></td>
         <td><a href="public_html/index.php?id=<?= $games['folder_id'] ?>">Filteren op</a></td>
      </tr>
         
<?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php if (($_GET['msg'] ?? '') === 'opgeslagen'): ?>
  <p style="padding: .75rem; background: #111827; color: #facc15;">Opgeslagen.</p>
<?php elseif (($_GET['msg'] ?? '') === 'aangepast'): ?>
  <p style="padding: .75rem; background: #111827; color: #facc15;">Aangepast.</p>
<?php endif; ?>