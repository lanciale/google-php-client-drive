<?php
    require_once __DIR__."/../auth/bootstrap.php";

    $redirect_url = "https://test-google-flutter.lancia.com/delete.php";
    $client = setClientAccessToken($redirect_url);
    echo $_GET['idObject'];
    echo $_GET['idFolder'];
    deleteFileFromDrive($client,$_GET['idObject']);
    if($_GET['idFolder'] == "root"){
            header("Location: ../home.php?idFolder=".$_GET['idFolder']."");
    }else{
            header("Location: ../folder.php?idFolder=".$_GET['idFolder']."");
    }
    




?>