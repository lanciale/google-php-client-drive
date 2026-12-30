<?php
    require "../auth/bootstrap.php";

    $redirectUrlFolder="https://test-google-flutter.lancia.com/read.php";
    $client = createClient($clientID,$clientSecret,$redirectUrlFolder);
    $client->setAccessToken($_SESSION['access_token']);

    readFileFromDrive($client, $_GET['idFile']);

?>