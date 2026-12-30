<?php

    function deleteFileFromDrive($client, $fileId) {
        $service = new Google\Service\Drive($client);
        $service->files->delete($fileId);

    }

?>