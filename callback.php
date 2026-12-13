<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . '/vendor/autoload.php';
include_once(__DIR__ . '/includes/connect.php');



$client = new Google_Client();
$client->setClientId("318888742845-k9e0ji7h23cjdpep30edqq983fahp3vs.apps.googleusercontent.com");
$client->setClientSecret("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");
$client->setRedirectUri(SITE_URL . 'callback.php');
$client->addScope("email");
$client->addScope("profile");

function generateUniqueUsername($dbc, $baseUsername) {
    $username = $baseUsername;
    $counter = 1;
    while (true) {
        $existing = getRow($dbc, "SELECT id FROM signup WHERE username = ? LIMIT 1", [$username], 's');
        if (!$existing) {
            return $username;
        }
        $username = $baseUsername . $counter;
        $counter++;
    }
}

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (isset($token['error'])) {
        die('Google Auth Error: ' . htmlspecialchars($token['error']));
    }

    $client->setAccessToken($token);
    $oauth = new Google_Service_Oauth2($client);
    $googleUser = $oauth->userinfo->get();

    $email = $googleUser->email ?? '';
    if (empty($email)) {
        die('Google did not provide an email address.');
    }

    $user = getRow($dbc, "SELECT id, username, email FROM signup WHERE email = ? AND delete_status = 0 LIMIT 1", [$email], 's');

    if (!$user) {
        $nameParts = explode(' ', trim($googleUser->name ?? ''), 2);
        $first_name = htmlspecialchars($nameParts[0] ?? '');
        $last_name = htmlspecialchars($nameParts[1] ?? '');
        $baseUsername = preg_replace('/[^a-z0-9]/', '', strtolower(explode('@', $email)[0] ?? 'googleuser'));
        if (empty($baseUsername)) {
            $baseUsername = 'googleuser';
        }
        $username = generateUniqueUsername($dbc, $baseUsername);
        $password = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
        $create_date = date('Y-m-d H:i:s');

        $insert = executeQuery(
            $dbc,
            "INSERT INTO signup (username, first_name, last_name, email, password, status, create_date, update_date, delete_status) VALUES (?, ?, ?, ?, ?, 1, ?, ?, 0)",
            [$username, $first_name, $last_name, $email, $password, $create_date, $create_date],
            'sssssss'
        );

        if (!$insert) {
            die('Unable to create user account from Google login.');
        }

        $userId = getLastInsertId($dbc);
        $_SESSION['id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['login'] = 'yes';
    } else {
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = !empty($user['username']) ? $user['username'] : $user['email'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['login'] = 'yes';
    }

    header('Location: profilePage.php');
    exit;
}

echo 'No code received from Google. Please try again.';


