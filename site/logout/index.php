<?php
require '../vendor/autoload.php';

session_start();

unset($_SESSION['oauth2state']);
unset($_SESSION['access_token']);

include '../provider.php';

header('Location: '.$provider->getLogoutUrl());

?>

