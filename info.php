<?php
    error_reporting(E_ALL & ~E_WARNING);
    require_once __DIR__."/auth/bootstrap.php";
?>
<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <meta charset="utf-8">
    </head>
    <body>
        <div class="container">
        <h1>Dati dell'utenza Google</h1>
        <?php
            $user = userInformation();
            echo "<p>Nome: ".$user->name."</p>";
            echo "<p>Email: ".$user->email,"</p>";
        ?>
        </div>
    </body>
</html>