<?php

/* * ***************************************************************************
 *
 *   File name       auth_config.inc
 *
 *   Description     Authenticate users from a list in config.inc.php.
 *
 *   Notes           To use this authentication scheme, set in config.inc.php:
 *         $auth["type"]  = "config";
 *
 *          Then for each user, add an entry formatted as:
 *         $auth["user"]["username"] == "userpassword";
 *
 *   History
 *    Available in the source control system
 *
 * **************************************************************************** */

// $Id: auth_config.inc 873 2008-09-02 18:54:04Z cimorrison $

/* authValidateUser($user, $pass)
 * 
 * Checks if the specified username/password pair are valid
 * 
 * $user  - The user name
 * $pass  - The password
 * 
 * Returns:
 *   0        - The pair are invalid or do not exist
 *   non-zero - The pair are valid
 */

function authValidateUser($user, $pass) {
    global $auth;

    // Check if we do not have a username/password
    if (!isset($user) || !isset($pass) || strlen($pass) == 0) {
        return 0;
    }

    if ((isset($auth["user"][$user]) &&
            ($auth["user"][$user] == $pass)
            ) ||
            (isset($auth["user"][strtolower($user)]) &&
            ($auth["user"][strtolower($user)] == $pass)
            )) {
        return 1; // User validated
    }

    return 0;      // User unknown or password invalid
}

function userLevel($user) {
    global $auth;

    for ($i = 1; $auth[$i]; $i++) {
        for ($j = 0; $auth[$i][$j]; $j++) {
            if (strcasecmp($user, $auth[$i][$j]) == 0) {
                return $i;
            }
        }
    }
}

?>
