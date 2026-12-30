<?php
    require "../auth/bootstrap.php";

    $client = createClient($clientID,$clientSecret,$redirect_url);
    $client->setAccessToken($_SESSION['access_token']);

    readFileFromDrive($client, $_GET['idFile']);

?>