<?php

define('WPGOOGLEAPPS_POP_URI', 'ssl://pop.gmail.com');
define('WPGOOGLEAPPS_POP_PORT', 995);
define('WPGOOGLEAPPS_IMAP_URI', 'ssl://imap.gmail.com');
define('WPGOOGLEAPPS_IMAP_PORT', 993);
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

function authValidateUser($username, $password) {
    $domain = 'FSB.edu.vn';
    $username = strtolower($username);
    if ('' == $domain)
        return 0;
    if ('' == $username)
        return 0;
    if ('' == $password)
        return 0;
    if (substr($username, -1) == "+") { // donor, force database medthod
        return sql_query1("select count(*) from fu_donor where login='$username' and pass='$password'"); // no md5
    } else {
        /* Authenticate Via Google Apps : POP3 */
        $ssl = fsockopen(WPGOOGLEAPPS_POP_URI, WPGOOGLEAPPS_POP_PORT, $err, $errdata, 40);
        if ($ssl) {
            $auth = fgets($ssl, 256);
            fputs($ssl, 'USER ' . $username . '@' . $domain . "\n");
            $auth = fgets($ssl, 256);
            fputs($ssl, 'PASS ' . $password . "\n");
            $auth = fgets($ssl, 256);
            fclose($ssl);
            if (preg_match('/OK/', $auth)) {
                return 1;
            }
        } else {
            return 0;
        }

        /* Authenticate Via Google Apps : IMAP */

        //$ssl = fsockopen ( WPGOOGLEAPPS_IMAP_URI, WPGOOGLEAPPS_IMAP_PORT, $err, $errdata, 40 );
        //if ($ssl) {
        //$auth = fgets ( $ssl, 256 );
        //fputs ( $ssl, '0000 CAPABILITY' . "\n" );
        //$auth = fgets ( $ssl, 256 );
        //$auth = fgets ( $ssl, 256 );
        //fputs ( $ssl, '0001 LOGIN ' . $username . '@' . $domain . ' ' . $password . "\n" );
        //$auth = fgets ( $ssl, 256 );
        //fclose ( $ssl );
        //	if (preg_match ( '/Success/', $auth )) {
        //return 1;
        //	}
        //}
    }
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
