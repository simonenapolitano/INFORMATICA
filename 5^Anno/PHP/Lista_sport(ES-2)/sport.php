<!DOCTYPE html>
<html>
<head>
    <title>Sport</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="contenitore">
        <form action="sport.php" method="post">
            <h1>FORM DI ISCRIZIONE ALLA SOCIETA'</h1>
            <input required type="text" name="nome" id="nome" placeholder="Inserisci il tuo nome...">
            <input required type="text" name="cognome" id="cognome" placeholder="Inserisci il tuo cognome...">
            <div><label for="sport">Scegli che sport praticare: </label> </div>
            <div><input type="checkbox" name="sport[]" id="calcio" value="calcio"> Calcio </div>
            <div><input type="checkbox" name="sport[]" id="nuoto" value="nuoto"> Nuoto</div>
            <select name="livello">
                <option value="principiante">Principiante - 25 € al mese</option>
                <option value="esperto">Esperto - 45 € al mese</option>  
            </select>

            <button type="submit">Invia</button>

            <?php
                $nome = !empty($_POST['nome']) ? $_POST['nome'] : 'null';

                $cognome = !empty($_POST['cognome'])? $_POST['cognome'] : 'null';

                $sport = !empty($_POST['sport'])? $_POST['sport'] : [];

                $livello = !empty($_POST['livello'])? $_POST['livello'] : 'null';

                if($cognome != 'null' && $nome != 'null'){
                    if($sport != []){
                        print('Hai inserito i seguenti dati: ');
                        print('<br><br>Nome: ' . $cognome);
                        print('<br><br>Cognome: ' . $cognome);
                        print('<br><br>Sport scelti: ');
                        foreach($sport as $s){
                            print($s . ' ');
                        }
                        print('<br><br>A livello ' . $livello);
                    } else{
                        print('<p style= "color: red; text-align: center; font-size: 20px;"><b>Non hai inserito nessuno sport a cui iscriverti!</b></p>');
                    }
                }
                
            ?>
        </form>
        
    </div>
    

    
</body>
</html>