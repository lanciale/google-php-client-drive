<?php
    require_once __DIR__."/../auth/bootstrap.php";

    $client = setClientAccessToken($redirect_url);
    deleteFileFromDrive($client,$_GET['idObject']);

    if($_GET['idFolder'] == "root"){
            header("Location: ../home.php?idFolder=".$_GET['idFolder']."");
    }else{
            header("Location: ../folder.php?idFolder=".$_GET['idFolder']."");
    }
    




?>