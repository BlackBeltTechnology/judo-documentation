<?php
require '../vendor/autoload.php';

$provider = new Stevenmaguire\OAuth2\Client\Provider\Keycloak([
    'authServerUrl'             => 'https://sso.judo.technology/auth',
    'realm'                     => 'Community',
    'clientId'                  => 'download.judo.codes',
    'clientSecret'              => '6b082c10-9b38-4b2d-93f3-66213b7a9cdd',
    'redirectUri'               => 'https://download.judo.codes/',
    'encryptionAlgorithm'       => null,
    'encryptionKey'             => null,
    'encryptionKeyPath'         => null
]);
?>

