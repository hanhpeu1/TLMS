<?php
// $Id: based on mrbs_auth.inc $
// include the authentification wrappers
include "auth_$auth[type].inc";
include "auth_database.inc";

if (isset($auth['session'])) {
    include "session_$auth[session].inc"; // session start here
}

/* getAuthorised()
 *
 * Returns user id & level:
 *   0        - Level 0 : The user does not have the required access
 *   non-zero - Level >0, The user has some of the required access
 */

function getAuthorised() {


    $user = getUserName();
    // echo "<pre>";
//    print_r($user);
//    echo "</pre>";
//    exit;

    if (isset($user) == FALSE) {
        authGet();

        return array(0, '');
    }

    return array(userLevel($user), $user);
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
