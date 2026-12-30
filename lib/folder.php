<?php
    require_once __DIR__."/../auth/bootstrap.php";

    if(!empty($_GET['idFolder'])){
        $_SESSION['idFolder'] = $_GET['idFolder'];
        $_SESSION['exIdFolder'] = $_GET['idFolder'];
    } 
    
    $redirectUrlFolder="https://test-google-flutter.lancia.com/folder.php";
    $client = createClient($clientID,$clientSecret,$redirectUrlFolder);
    $client->setAccessToken($_SESSION['access_token']);
    $newFolder =readDriveFolder($client, $_GET['idFolder']);


?>