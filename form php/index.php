<?php
    
        $nome = $_POST['nome'];
        $cognome = $_POST['cognome'];
        $classe = $_POST['classe'];
        $email = $_POST['email'];
        $laboratorio = $_POST['laboratorio'];
        $interesse = $_POST['interesse'];
        $servizi = $_POST['servizi'] ?? [];
        $messaggio = $_POST['messaggio'];
        
        $controllo=true;
        if($nome == ""){
            echo "<p>Il nome è obbligatorio</p>";
            $controllo=false;
        }
        if($email == ""){
            echo "<p>L’email è obbligatoria</p>";
            $controllo=false;
        }
        if($interesse <1 && $interesse>10){
            echo "<p>Il livello di interesse deve essere tra 1 e 10</p>";
            $controllo=false;
        }
        if($controllo==true){
        
        
        echo "<h1>Dati inviati:</h1>";

        echo "<ul>";
        echo "<li><strong>Nome:</strong> " . $nome . "</li>";
        echo "<li><strong>Cognome:</strong> " . $cognome . "</li>";
        echo "<li><strong>Classe:</strong> " . $classe . "</li>";
        echo "<li><strong>Email scolastica:</strong> " . $email . "</li>";
        echo "<li><strong>Laboratorio scelto:</strong> " . $laboratorio . "</li>";
        echo "<li><strong>Livello di interesse:</strong> " . $interesse . "</li>";
            
        echo "<li>";

        echo "<strong>Servizi richiesti:</strong> ";
        if (!empty($servizi)) {
            echo "<ul>";
            foreach ($servizi as $servizio) {
                echo "<li>" . $servizio . "</li>";
            }
            echo "</ul>";
        } else {
            echo "Nessuno";
        }
        echo "</li>";

        echo "<li><strong>Messaggio motivazionale:</strong> " . $messaggio . "</li>";
        echo "<li>";
        if($interesse<=4){
            echo "interesse iniale";
        }elseif($interesse>=5 && $interesse<=7){
            echo "buona motivazione";
        }elseif($interesse>=6){
            echo "candidatura molto convicente";
        }
        echo "</li>";
        echo "</ul>";
    }
?>