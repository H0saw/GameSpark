<?php
    require_once __DIR__ . '/../../conn.php' ;

    if ($_SERVER[ 'REQUEST_METHOD' ] !== 'POST') {
    http_response_code(405) ; 
    exit( ' Deze pagina accepteert alleen POST-requests') ;

}

      $naam = trim($_POST['naam'] ?? '' );
      $release_date = trim($_POST['release_date'] ?? '' );
      $beschrijving = trim($_POST['beschrijving'] ?? '' );
      $afbeelding = $_POST['afbeelding'] ?? '' ;
      
     $toegestanePlatforms = ['pc', 'playstation', 'nintendo', 'xbox'];
     $platform = $_POST['platform'] ?? ' ' ;  
     
     $toegestaneGenres = ['actie', 'avontuur', 'puzzel','rpg', 'first-person shooter', 'third-person shooter', 'vechten', 'indie', 'sport', 'horror', 'survival'];
     $genre = $_POST['genre'] ?? ' ' ;

     $toegestaneStatus = ['in_bezit', 'uitgespeeld', 'speelt_nu','wishlist',];
     $status = $_POST['status'] ?? ' ' ;

     $toegestaneBeoordelingen = ['&#9734;', '&#9734;&#9734;', '&#9734;&#9734;&#9734;','&#9734;&#9734;&#9734;&#9734;', '&#9734;&#9734;&#9734;&#9734;&#9734;'];
     $beoordeling = isset($_POST['beoordeling']) ? $_POST['beoordeling'] : '';

     
     $errors = [ ] ;

     if ($naam === '') {
         $errors[ ] = 'Vul in de naam van de game' ;
     }

     if (!in_array($platform,  $toegestanePlatforms , true)) {
         $errors[ ] = 'Kies je platform' ;
     }

    if (!in_array($genre,  $toegestaneGenres , true)) {
         $errors[ ] = 'Kies een genre' ;
     }

      if ($release_date === '') {
         $errors[ ] = 'Kies de release date van de game' ;
      }
     
     
     if (!in_array($status,  $toegestaneStatus , true)) {
         $errors[ ] = 'Kies de status van de game' ;
     }

     if (!in_array($beoordeling,  $toegestaneBeoordelingen , true)) {
     }

      if ($beschrijving === '') {
         $errors[ ] = 'Geef een beschrijving' ;
     }

      if ($afbeelding === '') {
         $errors[ ] = 'Kies een afbeelding' ;
     }

     
     if ($errors !== [ ]) {
         http_response_code(422) ;
         echo '<h1>Controleer de gegevens</h1><ul>' ;

         foreach ($errors as $error) {
               echo '<li>' . htmlspecialchars($error) . '</li>' ;

         }
         echo '</ul>' ;
         exit;


     }


if ($errors === []) {
   
$action = $_POST['action'] ?? '';
   
if ($action === 'create') {
    
   
   $query = "INSERT INTO `game data` (naam, platform, genre, `release date`, status, beoordeling, beschrijving, afbeelding) VALUES ( :naam, :platform, :genre, :release_date, :status, :beoordeling, :beschrijving, :afbeelding)" ;

    $statement = $conn->prepare($query) ;

    $statement->execute([
        ":naam" => $naam,
        ":platform" => $platform,
        ":genre" => $genre,
        ":release_date" => $release_date,
        ":status" => $status,
        ":beoordeling" => $beoordeling,
        ":beschrijving" => $beschrijving,
        ":afbeelding" => $afbeelding,
        
    ]);

} elseif ($action === 'update') {
    
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $naam = $_POST['naam'] ?? '';
    $platform = ($_POST['platform'] ?? '');
    $genre = ($_POST['genre'] ?? '');
    $release_date = $_POST['release_date'] ?? '';
    $status = ($_POST['status'] ?? '');
    $beoordeling = isset($_POST['beoordeling'])? $_POST['beoordeling'] : '';
    $folder_id = filter_input(INPUT_POST, 'folder_id', FILTER_VALIDATE_INT);
    $beschrijving = trim($_POST['beschrijving'] ?? '');
    $afbeelding = $_POST['afbeelding'] ?? '';
    
    
    if (!$id) {
        http_response_code(404);
        exit('Melding mislukt.');
    } 
    
    $query = 'UPDATE `game data` 
    SET naam = :naam,
        platform = :platform,
        genre = :genre,
        `release date` = :release_date,
        status = :status,
        beoordeling = :beoordeling,
        beschrijving = :beschrijving,
        afbeelding = :afbeelding,

    WHERE id = :id';
    
    $statement = $conn->prepare($query);

$statement->execute([
    ':id' => $id,
    ':naam' => $naam,
    ':afbeelding' => $afbeelding
    ':platform' => $platform,
    ':genre' => $genre,
    ':release_date' => $release_date,
    ':status' => $status,
    ':beschrijving' => $beschrijving,
    ':beoordeling' => $beoordeling,
    ':folder_id' => $folder_id,
    
    ]);
    
    header('Location: ../../../public_html/meldingen/index.php');
    exit;
    
    } elseif ($action === 'delete') { 
    
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        exit('Ongeldig id.');
    }  
    
    $query = 'DELETE FROM `game data`  WHERE id = :id';
    $statement = $conn->prepare($query);
    $statement->execute([':id' => $id]);

    header('Location: ../../../public_html/meldingen/index.php?msg=aangepast');
    exit;
    
    } else {
    http_response_code(400);
    exit('Onbekende actie.');

  }

  }

