<?php
include 'init.php';
session_start();

if(isset($_GET['state'])) {
    $_SESSION['FBRLH_state'] = $_GET['state'];
}


// Include required libraries
use Facebook\Facebook;
use Facebook\Exceptions\FacebookResponseException;
use Facebook\Exceptions\FacebookSDKException;


/*Step 1: Enter Credentials*/
$fb = new \Facebook\Facebook([
    'app_id' => '2886474498108527',
    'app_secret' => getenv('FB_APP_SECRET'), // set in the server environment, e.g. Apache: SetEnv FB_APP_SECRET your_secret
    'default_graph_version' => 'v5',
    //'default_access_token' => '{access-token}', // optional
]);


/*Step 2 Create the url*/
if(empty($access_token)) {

    echo "<a href='{$fb->getRedirectLoginHelper()->getLoginUrl("http://localhost:8080/client/facebook.php")}'>Login with Facebook </a>";
}

/*Step 3 : Get Access Token*/
$access_token = $fb->getRedirectLoginHelper()->getAccessToken();


/*Step 4: Get the graph user*/
if(isset($access_token)) {


    try {
        $response = $fb->get('/me',$access_token);

        $fb_user = $response->getGraphUser();

        echo  $fb_user->getName();




        //  var_dump($fb_user);
    } catch (\Facebook\Exceptions\FacebookResponseException $e) {
        echo  'Graph returned an error: ' . $e->getMessage();
    } catch (\Facebook\Exceptions\FacebookSDKException $e) {
        // When validation fails or other local issues
        echo 'Facebook SDK returned an error: ' . $e->getMessage();
    }

}