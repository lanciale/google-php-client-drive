<?php
    error_reporting(E_ALL & ~E_WARNING);
    require_once __DIR__."/auth/bootstrap.php";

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
        <div class="container" style="width: 65%;">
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

                $redirect_url="https://test-google-flutter.lancia.com/home.php";
                $client = setClientAccessToken($redirect_url);
                $folderId="root";
                readDriveFolder($client,$folderId);
                
            ?>
           <button class="btn btn-outline-primary" onclick="window.open('create_folder.php?idFolder=<?php echo $_GET['idFolder']; ?>', 'popup', 'width=600,height=400')">Crea una cartella</button>
        <div class="upload-container"> 
           <form method='post' enctype='multipart/form-data' action='lib/upload.php?idFolder=<?php echo $_GET['idFolder']; ?>'>
                <button for="file-upload" class="custom-file-btn">  
                <input type='file' name='fileToUpload' id='fileToUpload'>
                 📎 Allega file 
                </button>            
            </form>
        </div>
        </div>
        </body>
</html>