<?php
// $Id: based on mrbs_auth.inc $
// include the authentification wrappers
//echo $auth[type];exit;
include "auth_$auth[type].inc";
include "auth_database.inc";

if (isset($auth['session'])) {
    //echo $auth['session'];exit;
    include "session_$auth[session]_parents.inc"; // session start here
}

/* getAuthorised()
 *
 * Returns user id & level:
 *   0        - Level 0 : The user does not have the required access
 *   non-zero - Level >0, The user has some of the required access
 */

function getAuthorised() {

    //echo "CV E";exit;
    $user = getUserName();

    //echo "<pre>a: \"";
    //print_r($user);
    //echo "\"</pre>";exit;
    if (isset($user) == FALSE) {
        authGet();

        return array(0, '');
    }
    $user = trim($user);
    //echo "\"".$user."\"";exit;
    //$prtUser = substr($user, 0, -1);
    //echo strtolower(substr($user, 0, -1));exit;
    return array(parentsLevel($user), strtolower(substr($user, 0, -1)));
}

/* showAccessDenied()
 * 
 * Displays an appropriate message when access has been denied
 * 
 * Returns: Nothing
 */

function showAccessDenied() {
    ?>
    <h1>Access denied!</h1>
    <?php
}
?>
