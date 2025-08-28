<?php

declare(strict_types=1);
require_once(__DIR__ . '/../vendor/autoload.php');

error_reporting(E_ALL);

use SimpleIPC\SyMPLib\SocketStreamClient;
use SimpleIPC\SyMPLib\UnixDomainSocketAddress;

// Check if an argument is provided
if (isset($argv[1])) {
    $message = $argv[1];
} else {
    print("you didn't provide a message. exiting." . PHP_EOL);
    exit(42);
}

$sockit = '/run/user/' . posix_geteuid() . '/sockit';
print("using socket path: " . $sockit. PHP_EOL);

$recvBufSize = 10;
$client = new SocketStreamClient(new UnixDomainSocketAddress($sockit), $recvBufSize);

if ($client->connect() === false) {
    print("client->connect() failed");
    exit(13);
}

$client->sendMessage($message);
print(date('c') . " :: sendMessage complete, waiting for receiveMessage" . PHP_EOL);
$response = $client->receiveMessage();
print(date('c') . " :: receiveMessage got: " . $response . PHP_EOL);

$client->disconnect();
