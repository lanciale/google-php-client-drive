<?php
    require "../auth/bootstrap.php";

    $client = setClientAccessToken("https://test-google-flutter.lancia.com/upload.php");

    //print_r($_FILES['fileToUpload']);
    uploadFileToDrive($client,$_FILES['fileToUpload'],$_GET['idFolder']);
    echo "<script>window.close();</script>";
?>