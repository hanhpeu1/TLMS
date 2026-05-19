<?php
session_start();
include_once "resource.inc";

if (empty($ms_sso['enabled'])) {
    header("Location: login.php");
    exit;
}

if (empty($ms_sso['tenant_id']) || empty($ms_sso['client_id']) || empty($ms_sso['client_secret']) || empty($ms_sso['company_domain'])) {
    header("Location: login.php?statusMicrosoft=config");
    exit;
}

$state = md5(uniqid(rand(), true));
$_SESSION['ms_sso_state'] = $state;
$_SESSION['ms_sso_nonce'] = md5(uniqid('nonce_', true));

$params = array(
    'client_id' => $ms_sso['client_id'],
    'response_type' => 'code',
    'redirect_uri' => $ms_sso['redirect_uri'],
    'response_mode' => 'query',
    'scope' => 'openid profile email User.Read',
    'state' => $state,
    'nonce' => $_SESSION['ms_sso_nonce']
);

$authorizeUrl = 'https://login.microsoftonline.com/' . urlencode($ms_sso['tenant_id']) . '/oauth2/v2.0/authorize?' . http_build_query($params);
header('Location: ' . $authorizeUrl);
exit;
?>