<?php

session_start();
require_once('pdo.php'); // Connessione al DB
$manager = new MongoDB\Driver\Manager('mongodb://localhost:27017');
$bulk = new MongoDB\Driver\BulkWrite;
$timestamp = date('Y-m-d H:i:s');

if (isset($_POST["creaPremio"])) { // Controllo che il btn di creazione del premio sia stato premuto

    // Controllo che il nome del premio (univoco) non sia presente nel DB
    $nomePremio = htmlspecialchars($_POST["nomePremio"]);
    try {
        $sql_counter = $pdo->prepare("SELECT COUNT(*) AS 'counter' FROM PREMIO WHERE nome = '$nomePremio'");
        $sql_counter->execute();
        $nrPremi = $sql_counter->fetch();


        // Il nome del premio inserito è presente nel DB, NON può essere aggiunto
        if ($nrPremi['counter'] == 1) {
            header("Location:form_creazionePremio.php?error=Nome del Premio già esistente!");
            exit();
        }

        // Il nome del premio inserito non è presente nel DB, può essere aggiunto
        else {
            $premio = htmlspecialchars($_POST["nomePremio"]);
            $descrizione = htmlspecialchars($_POST["descrizione"]);
            $punti = $_POST["punti"];
            $email = $_SESSION["email"];


            // L'immagine non è presente
            if ($_FILES["fotoPremio"]["error"] === 4) {
                $premio = $pdo->prepare("CALL inserisciPremio('$premio', '$descrizione', NULL, $punti, '$email')");
                $premio->execute();


                $logPremio = [
                    'timestamp' => $timestamp,
                    'database' => 'ProgettoBasi',
                    'tabella' => 'Premio',
                    'operazione' => 'insert',
                    'data' => [
                        'Nome premio' => $premo,
                        'Descrizione premio' => $descrizione,
                        'foto' => NULL,
                        'Punti minimo premio' => $punti,
                        'Email creatore premio' => $email
                    ]
                ];

                $bulk->insert($logPremio);
            }

            // L'immagine è presente
            else {
                $nomeFile = $_FILES["fotoPremio"]["name"];
                $grandezzaFile = $_FILES["fotoPremio"]["size"];
                $nomeTmp = $_FILES["fotoPremio"]["tmp_name"];

                $estensioni = ['jpg', 'jpeg', 'png'];
                $estesioneFoto = explode('.', $nomeFile);
                $estesioneFoto = strtolower(end($estesioneFoto));
                if (!in_array($estesioneFoto, $estensioni)) {
                    echo
                        "<script> alert('Estensione foto non valida'); </script>";
                } else if ($grandezzaFile > 1000000) {
                    echo
                        "<script> alert('Grandezza della foto troppo grande'); </script>";
                } else {
                    $foto = uniqid();
                    $foto .= '.' . $estesioneFoto;

                    move_uploaded_file($nomeTmp, '../foto/' . $foto);

                    $premio = $pdo->prepare("CALL inserisciPremio('$premio', '$descrizione', '$foto', $punti, '$email')");
                    $premio->execute();

                    $logPremio = [
                        'timestamp' => $timestamp,
                        'database' => 'ProgettoBasi',
                        'tabella' => 'Premio',
                        'operazione' => 'insert',
                        'data' => [
                            'Nome premio' => $premo,
                            'Descrizione premio' => $descrizione,
                            'foto' => $foto,
                            'Punti minimo premio' => $punti,
                            'Email creatore premio' => $email
                        ]
                    ];
    
                    $bulk->insert($logPremio);
                }
            }
        }
    } catch (PDOException $e) {
        echo ("[ERRORE] Query o Stored Procedure SQL non riuscita. Errore: " . $e->getMessage());
        exit();
    }
    $manager->executeBulkWrite('progettoBasi.Log', $bulk);

    // Reindirizzamento alla homePage admin
    header("Location:form_homePageAdmin.php");
}

?>