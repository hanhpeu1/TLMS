<?php

// $Id: auth_ldap.inc 873 2008-09-02 18:54:04Z cimorrison $

/* ~~JFL 2003/11/12 By default, use the http session mechanism */
if (!isset($auth['session'])) {
    $auth['session'] = 'http';
}

/**
  simplify from Moodle ldap module
  only tested at FU-HN

  $ldap_host = "ldap://10.22.1.3";
  $ldap_version = 3;
  $ldap_context = "dc=fun,dc=edu,dc=vn";
  $ldap_attrib = "sAMAccountName";
  $ldap_binduser = "lab";
  $ldap_bindpass = "**** ask anh TrucLT ****";

 * */
function ldap_find_userdn($ldap, $user) {
    global $ldap_context;
    global $ldap_attrib;
    $ldap_user_dn = FALSE;
    $res = ldap_search($ldap, $ldap_context, "($ldap_attrib=$user)", array($ldap_attrib));
    $res = ldap_first_entry($ldap, $res);
    if ($res) {
        $ldap_user_dn = ldap_get_dn($ldap, $res);
    }
    return $ldap_user_dn;
}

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
    global $ldap_host;
    global $ldap_port;
    global $ldap_binduser;
    global $ldap_bindpass;
    global $ldap_version;

    // Check if we do not have a username/password
    // User can always bind to LDAP anonymously with empty password,
    // therefore we need to block empty password here...
    if (!isset($user) || !isset($pass) || strlen($pass) == 0) {
        return 0;
    }

    // establish ldap connection
    // the '@' suppresses errors
    if (isset($ldap_port)) {
        $ldap = ldap_connect($ldap_host, $ldap_port);
    } else {
        $ldap = ldap_connect($ldap_host);
    }

    // Check that connection was established
    if ($ldap) {
        // some preparation for the connection
        // simplified from Moodle, only tested on FU-HN
        if (!empty($ldap_version)) {
            ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, $ldap_version);
        }
        ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);
        if (!empty($ldap_binduser)) {
            ldap_bind($ldap, $ldap_binduser, $ldap_bindpass);
        } else {
            @ldap_bind($ldap);
        }
        ldap_set_option($ldap, LDAP_OPT_DEREF, 0);
        // check if the user exist in LDAP
        $ldap_user_dn = ldap_find_userdn($ldap, $user);
        //if ldap_user_dn is empty, user does not exist
        if (!$ldap_user_dn) {
            @ldap_unbind($ldap);
            return 0;
        }
        // Try to bind with current username and password
        $ldap_login = @ldap_bind($ldap, $ldap_user_dn, $pass);
        @ldap_unbind($ldap);
        if ($ldap_login) {
            return 1;
        }
    }
    // return failure if no connection is established
    return 0;
}

/* authGetUserLevel($user)
 *
 * Determines the users access level
 *
 * $user - The user name
 *
 * Returns:
 *   The users access level
 */

function userLevel($user) {
//  $user = strtolower(addslashes($user));
    $res = sql_query("select * from fu_user where user_login='" . $user . "'");
    if (isset($res) == FALSE) {
        return 0;
    } else {
        // echo 'here';
        // echo $res.'a';
        // return 0;
        $row = sql_row_keyed($res, 0);
//   echo $row['level']; 
        return $row['user_level'];
    }
}

// function authGetUserLevel($user, $lev1_admin)
//{
//  // User not logged in, user level '0'
//  if (!isset($user))
//  {
//    return 0;
//  }
//  // Check if the user is can modify
//  for ($i = 0; $lev1_admin[$i]; $i++)
//  {
//    if (strcasecmp($user, $lev1_admin[$i]) == 0)
//    {
//      return 2;
//    }
//  }
//  // Everybody else is access level '1'
//  return 1;
//}
?>
