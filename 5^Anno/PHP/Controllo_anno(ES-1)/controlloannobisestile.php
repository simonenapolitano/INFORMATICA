<!DOCTYPE html>
<html>
<head>
    <title>Controllo anno bisestile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="controlloannobisestile.php" method="post">
        <label for="anno">Anno: </label>
        <input type="number" id="anno" name="anno" placeholder="Inserisci l'anno..." required>
        <button type="submit">Invia</button>
    </form>

    <?php
        if(!empty($_POST['anno'])){
            $anno = $_POST['anno'];
            $risposta = $anno %4 == 0 ? '<br>L\'anno ' . $anno . ' è bisestile!' : '<br>L\'anno ' . $anno . ' non è bisestile!';
            print($risposta);  
        } else{
            print('<br>Inserisci prima l\'anno');
        }
        
    ?>
</body>
</html>