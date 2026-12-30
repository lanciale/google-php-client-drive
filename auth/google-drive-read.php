<?php 


 function readDriveFolder($client,$folderId){
        echo '<head> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <meta charset="utf-8">
       </head>';
        $drive = new Google\Service\Drive($client);
        $pageToken = null;

        echo "<ul>";
        do{
            $res = $drive->files->listFiles([
            'q'         => "'$folderId' in parents and trashed = false",
            'fields'    => 'nextPageToken, files(id, name, mimeType)',
            'orderBy'   => 'folder,name',
            'pageSize'  => 100,
            'pageToken' => $pageToken,
        ]);

            $resFile = $drive->files->listFiles([
                'q'         => "'$folderId' in parents and trashed = false and mimeType != 'application/vnd.google-apps.folder'",  
                'fields'    => 'nextPageToken, files(id, name, mimeType)',
                'orderBy'   => 'folder,name',
                'pageSize'  => 100,
                'pageToken' => $pageToken,  
            ]);
        
        $folder = $drive->files->get($folderId,[
            'fields' => 'id, name, parents',
            'supportsAllDrives' => true
        ]);


        echo '<table class="table table-hover align-middle">';
        echo '<thead><tr><th>Nome</th><th>Tipo</th></tr></thead>';
        echo '<tbody>';
    

    $i=0;
    foreach ($res->getFiles() as $file) {
        $isCartella = $file->getMimeType() === 'application/vnd.google-apps.folder';
        $nome = htmlspecialchars($file->getName());
        $id = urlencode($file->getId());

        if ($isCartella) {
           $icona = '<i class="bi bi-folder-fill text-warning me-2"></i>';
           $link  = '<a href="folder.php?idFolder=' . $id . '">' . $icona . $nome . '</a>';
           $tipo  = 'Cartella';
           $eliminaOggetto = "<a href='/lib/delete.php?idObject=".$id."&idFolder=".$folderId."' style='color:red'>Elimina</a>";
        } else {
            $icona = '<i class="bi bi-file-earmark me-2"></i>';
            $link  = '<a href="lib/read.php?idFile=' . $id . '" target="_blank" rel="noopener noreferrer">' . $icona . $nome . '</a>';
            $tipo  = 'File';
            $eliminaOggetto = "<a href='/lib/delete.php?idObject=".$id."&idFolder=".$folderId."' style='color:red'>Elimina</a>";
           
        }
        
        echo '<tr><td>' . $link . '</td><td>' . $tipo . '</td><td>'.$eliminaOggetto.'</td></tr>';
}

echo '</tbody></table>';
        $pageToken = $res->getNextPageToken();
        }while($pageToken);
        echo '</ul>';
        
     }
