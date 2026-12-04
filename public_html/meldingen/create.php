<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameSpark</title>
</head>
<body>
    
    <form action="../../app/Http/Controllers/meldingenController.php" method="post">
    <input type="hidden" name="action" value="create">
    <div class="form-group">
        <label for="naam">Naam</label>
        <input type="text" id="naam" name="naam" required>

    </div>

    <div>
     <label for="afbeelding">Afbeelding</label>
     <input type= "file" id="afbeelding" name="afbeelding" required>
    </div>
    
    <div class="form-group">
       <label for="platform">Platform</label>
         <select id="platform" name="platform" required>
             <option value=""></option>
             <option value="pc">PC</option>
             <option value="playstation">Playstation</option>
             <option value="nintendo">Nintendo</option>
             <option value="xbox">Xbox</option>
         </select>
    </div>
    
    
    <div class="form-group">
       <label for="genre">Genre</label>
         <select id="genre" name="genre" required>
             <option value=""></option>
             <option value="actie">Actie</option>
             <option value="avontuur">Avontuur</option>
             <option value="puzzel">Puzzel</option>
             <option value="rpg">RPG</option>
             <option value="first-person shooter">First-person shooter</option>
             <option value="third-person shooter">Third-person shooter</option>
             <option value="vechten">Vechten</option>
             <option value="indie">Indie</option>
             <option value="sport">Sport</option>
             <option value="horror">Horror</option>
             <option value="survival">Survival</option>
         </select>
    </div>

  <div class="form-group">
        <label for="release_date">Release date</label>
        <input type="date" id="release_date" name="release_date" required>
  </div>
 

    <div class="form-group">
       <label for="status">Status</label>
         <select id="status" name="status" required>
             <option value=""></option>
             <option value="in_bezit">In bezit</option>
             <option value="uitgespeeld">Uitgespeeld</option>
             <option value="speelt_nu">Speelt nu</option>
             <option value="wishlist">Wishlist</option>
         </select>
    </div>

     <div>
     <label for="beschrijving">Beschrijving</label>
     <input type= "textarea" id="beschrijving" name="beschrijving" required>
    </div>
           

    <div class="form-group">
       <label for="beoordeling">Beoordeling</label>
         <select id="beoordeling" name="beoordeling" required>
             <option value=""></option>
             <option value="&#9734;">&#9734;</option>
             <option value="&#9734;&#9734;">&#9734;&#9734;</option>
             <option value="&#9734;&#9734;&#9734;">&#9734;&#9734;&#9734;</option>
             <option value="&#9734;&#9734;&#9734;&#9734;">&#9734;&#9734;&#9734;&#9734;</option>
             <option value="&#9734;&#9734;&#9734;&#9734;&#9734;">&#9734;&#9734;&#9734;&#9734;&#9734;</option>
         </select>
     </div>    
   
     <div class="melding"><button type="submit">Add game</button>
</body>
</html>