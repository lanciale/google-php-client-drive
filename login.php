<?php
    require_once  __DIR__."/auth/bootstrap.php";
     
    $redirect_url = "https://test-google-flutter.lancia.com/login.php";
    $client = createClient($clientID,$clientSecret,$redirect_url);

    if(empty($_GET['code'])){
        $authUrl = $client->createAuthUrl();
         header("Location:".$authUrl);
    }else{
         $service = new Google_Service_Oauth2($client);

        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);       
        $_SESSION['token'] = $token; 
        $_SESSION['access_token'] = $token['access_token'];
        $client->setAccessToken($token['access_token']);
            
        $user = $service->userinfo->get();
        header("Location: home.php?idFolder=root");
    }


    




?>