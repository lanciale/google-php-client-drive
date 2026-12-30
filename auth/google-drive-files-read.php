<?php
function readFileFromDrive($client, $fileId) {
    $drive = new Google\Service\Drive($client);
    $file = $drive->files->get($fileId, ['fields' => 'id, name, webViewLink'
]);

    $link = $file->getWebViewLink();
    header("Location: $link");
}


?>