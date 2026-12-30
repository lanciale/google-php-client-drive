<?php
    require_once __DIR__."/auth/bootstrap.php";
    if(!empty($_SESSION['access_token'])){
        echo "<p>Sei già loggato, premi <a href='home.php?idFolder=root'>qui</a> per accedere alla tua cartella Google Drive</p>";  
        header("Location:home.php?idFolder=root");
    }
?>
<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <meta charset="utf-8">
        <title>Client Drive Google</title></head>
    <body>
        <div class="container" style="width: 65%;">
        <form method="post" action="login.php" style="
          display: flex;
          justify-content: center;
          align-items: center;
          height: 200px;
        ">
        
        <button class="btn btn-primary"><i class="fa fa-google" style="font-size:36px"><input type="submit" class="btn btn-primary" value="">Loggati con Google</i></button>
        </form>
        <center><p>Drive Google Client v0.3</p></center>    
        </div>
    </body>
</html>