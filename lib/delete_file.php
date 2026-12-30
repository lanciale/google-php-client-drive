<?php
require "auth/bootstrap.php";

    $redirectUrlFolder="https://test-google-flutter.lancia.com/create_folder.php";
    $client = createClient($clientID,$clientSecret,$redirectUrlFolder);
    $client->setAccessToken($_SESSION['access_token']);

    deleteFileFromDrive($client, $_GET['idFile']);
    echo $_GET['folderId'];

    if($_GET['folderId'] == "root"){
        header("Location:index.php");
     }else{
        header("Location:folder.php?idFolder=".$_GET['folderId']);
     }


?>