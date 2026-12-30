<?php
    require_once __DIR__.'/../vendor/autoload.php';
    require_once __DIR__.'/config.php';
    require_once __DIR__.'/google-drive-read.php';
    require_once __DIR__.'/google-drive-create.php';
    require_once __DIR__.'/google-drive-files-upload.php';
    require_once __DIR__.'/google-drive-files-read.php';
    require_once __DIR__."/google-drive-userinfo.php";
    require_once __DIR__."/google-drive-delete.php";
    
  
    date_default_timezone_set('Europe/Rome');
    session_start();

    function createClient($clientID,$clientSecret,$client_redirect){
        $client = new Google\Client();
        $client->setClientId($clientID);
        $client->setClientSecret($clientSecret);
        $client->setRedirectUri($client_redirect);
        $client->addScope("email");
        $client->addScope("profile");
        $client->addScope(Google\Service\Drive::DRIVE_READONLY);
        $client->addScope(Google\Service\Drive::DRIVE);
        $client->setAccessType('offline');
        return $client;
    }

    function setClientAccessToken($redirect_url){
        $client = createClient($clientID,$clientSecret,$redirect_url);
        $client->setAccessToken($_SESSION['access_token']);
        return $client;  
    }

    function loginWithGoogle($clientID,$clientSecret,$client_redirect){
 
        $client = createClient($clientID,$clientSecret,$client_redirect);

        if(empty($_GET['code'])){
            $authUrl = $client->createAuthUrl();
            header("Location:".$authUrl);
        }
    } 
?>