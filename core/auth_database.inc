<?php

/* * ***************************************************************************
 *
 *   File name       auth_db.inc
 *
 *   Description     Authenticate users from a table in the MRBS database.
 *
 *   Notes           To use this authentication scheme, set in config.inc.php:
 *         $auth["type"]  = "db";
 *
 *   History
 *    Available in the source control system
 *
 * **************************************************************************** */

// $Id: auth_db.inc 954 2008-11-09 21:59:45Z jberanek $

/* session_php.inc and session_cookie.inc will add a link to the user list
  in the logon box, if the value $user_list_link is set. */
//$user_list_link = "edit_users.php";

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

function db_authValidateUser($user, $pass) {
//  global $tbl_users;

    $user = strtolower(addslashes($user));

    // No addslashes() required because it's put in the database as an MD5,
    // which is safe.
    $pass = md5($pass);

    // return sql_query1("select count(*) from $tbl_users where login='$user' and pass='$pass';");
    //$r= sql_query1("select count(*) from fu_user where user_login='$user' and user_pass='$pass';");
    //echo $r;
    //return $r;
    return sql_query1("select count(*) from fu_user where user_login='$user' and user_pass='$pass' and is_delete = 0 ;");
}

function db_authValidateParents($user, $pass) {
//  global $tbl_users;
    //$user = strtolower(addslashes($user));
    //echo $user;exit;
    // No addslashes() required because it's put in the database as an MD5,
    // which is safe.
    $pass = md5($pass);

    // return sql_query1("select count(*) from $tbl_users where login='$user' and pass='$pass';");
    //$r= sql_query1("select count(*) from fu_user where user_login='$user' and user_pass='$pass';");
    //echo $r;
    //return $r;
    return sql_query1("select count(*) from fu_parents where user_login='$user' and user_password='$pass';");
}

function db_userLevel($user) {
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

?>
