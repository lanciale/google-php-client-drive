<?php
    function uploadFileToDrive($client,$fileToUpload,$folderId){
        $target_dir = "files/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    //    move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);

        $service = new Google\Service\Drive($client);

        $fileMetadata = new Google\Service\Drive\DriveFile([
            'name' => basename($target_file),
            'parents' => [$folderId]
        ]);
        $file = $service->files->create($fileMetadata, [
              'data'       => file_get_contents($_FILES['fileToUpload']['tmp_name']), // il CONTENUTO
              'mimeType'   => mime_content_type($_FILES['fileToUpload']['tmp_name']),
              'uploadType' => 'multipart',
              'fields'     => 'id, name, size',       
            ]);
    }

?>