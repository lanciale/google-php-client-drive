<?php
require_once __DIR__."/auth/bootstrap.php";
    if(empty($_SESSION['access_token'])){
        header("Location: logout.php");
    }
?>
<html>
    <head>
    </head>
    <body>
         <div class="upload-container"> 
            <form method='post' enctype='multipart/form-data' action='lib/upload.php?idFolder=<?php echo $_GET['idFolder']; ?>'>
                <button for="file-upload" class="custom-file-btn">  
                <input type='file' name='fileToUpload' id='fileToUpload'>
                 📎 Allega file 
                </button>            
            </form>
        </div>
    </body>
</html>