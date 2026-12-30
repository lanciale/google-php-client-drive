<?php
   require_once __DIR__."/../auth/bootstrap.php";

    $redirectUrlFolder="https://test-google-flutter.lancia.com/create_folder.php";
    $client = createClient($clientID,$clientSecret,$redirectUrlFolder);
    $client->setAccessToken($_SESSION['access_token']);

    if(!empty($_POST['nomeCartella'])){
        $idFolder = trim($_GET['idFolder']);

        createDriveFolder($client,$_POST['nomeCartella'],$idFolder);
        if($idFolder == "root"){
            header("Location:../home.php?idFolder=root");
        }else{  
            header("Location:../folder.php?idFolder=".$idFolder);
        }
    }

?>