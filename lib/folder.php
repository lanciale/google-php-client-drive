<?php
    require_once __DIR__."/../auth/bootstrap.php";



    $redirectUrlFolder="https://test-google-flutter.lancia.com/folder.php";
    $client = createClient($clientID,$clientSecret,$redirectUrlFolder);
    $client->setAccessToken($_SESSION['access_token']);
    $newFolder =readDriveFolder($client, $_GET['idFolder']);


?>