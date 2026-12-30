<?php
    require_once __DIR__."/bootstrap.php";

    
    function userInformation(){
        $redirect_url = "https://test-google-flutter.lancia.com/home.php";

        $client = setClientAccessToken($redirect_url);

        $service = new Google_Service_Oauth2($client);
        $user = $service->userinfo->get();

        return $user;
    }

?>