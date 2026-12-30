<?php
    function createDriveFolder($client,$nomeCartella,$idFolder){
        $service = new Google\Service\Drive($client);

        $meta = new Google\Service\Drive\DriveFile([
            'name'     => $nomeCartella,
            'mimeType' => 'application/vnd.google-apps.folder',
        ]);

        if($idFolder != "root"){
            $meta['parents'] = [$idFolder];
        }

        return $service->files->create($meta, ['fields' => 'id, name']);
    }

?>