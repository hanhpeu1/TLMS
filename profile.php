<?php
session_start();
// config and whatnot
include('resource.inc');
$config = dirname(__FILE__) . '/hybridauth/config.php';
require_once("hybridauth/Hybrid/Auth.php");
$campus_id = @ trim(strip_tags($_GET["campus_id"]));
$user_data = NULL;

// try to get the user profile from an authenticated provider
try {
    $hybridauth = new Hybrid_Auth($config);

    // selected provider name 
    $provider = @ trim(strip_tags($_GET["provider"]));

    // check if the user is currently connected to the selected provider
    if (!$hybridauth->isConnectedWith($provider)) {
        // redirect him back to login page
        header("Location: profile.php?msg=Your are not connected to $provider or your session has expired");
        exit;
    }

    // call back the requested provider adapter instance (no need to use authenticate() as we already did on login page)
    $adapter = $hybridauth->getAdapter($provider);

    // grab the user profile
    $user_data = $adapter->getUserProfile();

} catch (Exception $e) {
    // In case we have errors 6 or 7, then we have to use Hybrid_Provider_Adapter::logout() to 
    // let hybridauth forget all about the user so we can try to authenticate again.
    // Display the recived error, 
    // to know more please refer to Exceptions handling section on the userguide
    switch ($e->getCode()) {
        case 0 :
            echo "Unspecified error.";
            break;
        case 1 :
            echo "Hybriauth configuration error.";
            break;
        case 2 :
            echo "Provider not properly configured.";
            break;
        case 3 :
            echo "Unknown or disabled provider.";
            break;
        case 4 :
            echo "Missing provider application credentials.";
            break;
        case 5 :
            echo "Authentification failed. "
                . "The user has canceled the authentication or the provider refused the connection.";
        case 6 :
            echo "User profile request failed. Most likely the user is not connected "
                . "to the provider and he should to authenticate again.";
            $adapter->logout();
            break;
        case 7 :
            echo "User not connected to the provider.";
            $adapter->logout();
            break;
    }

    echo "<br /><br /><b>Original error message:</b> " . $e->getMessage();

    echo "<hr /><h3>Trace</h3> <pre>" . $e->getTraceAsString() . "</pre>";
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<?php
if ($user_data) {
    $this_email = $user_data->email;
    $email_arr  = explode("@", $this_email);
	
    $sql          = "select * from fu_user where user_login='$this_email' and is_delete = 0";
    $InfoUserLogin = $database->excute_query_return_record($sql);
    if (empty($InfoUserLogin)) {
        $adapter->logout();
        header("Location: login.php?statusGoogle=false");
        exit;
    }
		
	$_SESSION['UserName'] = $this_email;
	$user_login = $this_email;
	$sql              = "SELECT * FROM fu_user_campus where user_login='$user_login' ";
	$dataCampusOfUser = $database->excute_query_return_array_list($sql);
	$aryCampusID      = array();
	foreach ($dataCampusOfUser as $campusOfUser) {
		array_push($aryCampusID, $campusOfUser->campus_id);
	}
	$_SESSION['campus_code']         = $aryCampusID;
    $user_name            = $InfoUserLogin['user_login'];
    header("Location: index.php");
} // if( $user_data )
?> 
