<?php
    require "../auth/bootstrap.php";

    $client = setClientAccessToken("https://test-google-flutter.lancia.com/upload.php");

    //print_r($_FILES['fileToUpload']);
    uploadFileToDrive($client,$_FILES['fileToUpload'],$_GET['idFolder']);
    if($_GET['idFolder'] == "root"){
            header("Location:../home.php?idFolder=".$_GET['idFolder']);
    }else{
        header("Location:../folder.php?idFolder=".$_GET['idFolder']);
    }
?>