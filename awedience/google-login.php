<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/vendor/autoload.php';

session_start();
// Configure Google API Client
$client = new Google_Client();
$client->setClientId("318888742845-k9e0ji7h23cjdpep30edqq983fahp3vs.apps.googleusercontent.com");
$client->setClientSecret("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");
$client->setRedirectUri(SITE_URL . 'callback.php');
$client->addScope("email");
$client->addScope("profile");

// Redirect to Google Login
header("Location: " . $client->createAuthUrl());
exit;
