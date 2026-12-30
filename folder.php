<html>
    <head> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <meta charset="utf-8"></head>
        <body>
            <div class="container" style="width: 65%;">
            <a href='../home.php?idFolder=root'>Il mio Drive</a>
            <?php
                require_once __DIR__."/lib/folder.php";
            ?>
            <button onclick="window.open('create_folder.php?idFolder=<?php echo $_GET['idFolder']; ?>', 'popup', 'width=600,height=400')">Crea una cartella</button>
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
