<?php
require_once __DIR__."/auth/bootstrap.php";
    if(empty($_SESSION['access_token'])){
        header("Location: logout.php");
    }
?>
<html>
    <head></head>
    <body>
<?php
    echo "<form method='post' action='lib/create_folder.php?idFolder=".$_GET['idFolder']."'>";
?>
        <input type='text' name='nomeCartella' required>
        <button name='creaCartella' value='Crea Cartella'>Crea Cartella</button>
    </form>
    </body>
</html>