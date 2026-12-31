<?php
    require "../auth/bootstrap.php";

    $client = setClientAccessToken($redirect_url);
    uploadFileToDrive($client,$_FILES['fileToUpload'],$_GET['idFolder']);
    echo "<script src='JS/aggiornaPagina.js'></script>";
    echo "<script>window.close();</script>";
?>