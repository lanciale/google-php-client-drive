<?php
   require_once __DIR__."/../auth/bootstrap.php";

    $redirectUrlFolder="https://test-google-flutter.lancia.com/create_folder.php";
    $client = createClient($clientID,$clientSecret,$redirectUrlFolder);
    $client->setAccessToken($_SESSION['access_token']);

    if(!empty($_POST['nomeCartella'])){
        $idFolder = trim($_GET['idFolder']);

        createDriveFolder($client,$_POST['nomeCartella'],$idFolder);
        echo "<script>window.close();</script>";
    }

?>