<?php
    require_once __DIR__."/../auth/bootstrap.php";

    $client = createClient($clientID,$clientSecret,$redirect_url);
    $client->setAccessToken($_SESSION['access_token']);
    $newFolder =readDriveFolder($client, $_GET['idFolder']);

?>