<?php
    error_reporting(E_ALL & ~E_WARNING);
    require_once __DIR__."/auth/bootstrap.php";
    if(empty($_SESSION['access_token'])){
        header("Location: logout.php");
    }
?>

<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
         <meta charset="utf-8">
        <title>Client Drive Google - Home</title></head>
  </head>
        <body>
        
        <div class="container" style="width: 65%;" id="verificaArea">
            <div class="d-flex justify-content-end p-2">
            <div class="btn-group">
            <?php
                     $user = userInformation(); 
                     echo  "<button type='button' class='btn btn-primary dropdown-toggle' data-bs-toggle='dropdown'><i class='bi bi-person-circle me-1'></i>".$user->name."</button>"; 
             ?>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="info.php">Informazioni dell'Utente</a>
                    <a class="dropdown-item" href="./logout.php">Logout</a>
                </div>
                </div>
            </div>
            <h3>Il mio Drive</h3>
            <?php
                $client = setClientAccessToken($redirect_url);
                $folderId="root";
                readDriveFolder($client,$folderId);
            ?>
           <button class="btn btn-outline-primary" onclick="window.open('create_folder.php?idFolder=<?php echo $_GET['idFolder']; ?>', 'popup', 'width=600,height=400')">Crea una cartella</button>
           <script src='JS/aggiornaPagina.js'></script>
           <button class="btn btn-outline-primary" onclick="window.open('upload.php?idFolder=<?php echo $_GET['idFolder']; ?>', 'popup', 'width=600,height=400')">Upload un file</button>
            <center><p>Drive Google Client v0.3</p></center>
            
        </div>
        
        </body>
</html>