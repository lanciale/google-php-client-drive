<?php
   require_once __DIR__."/../auth/bootstrap.php";

    $client = createClient($clientID,$clientSecret,$redirect_url);
    $client->setAccessToken($_SESSION['access_token']);

    if(!empty($_POST['nomeCartella'])){
        $idFolder = trim($_GET['idFolder']);

        createDriveFolder($client,$_POST['nomeCartella'],$idFolder);
        echo "<script src='JS/aggiornaPagina.js'></script>";
        echo "<script>window.close();</script>";
    }

?>