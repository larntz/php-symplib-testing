<?php

declare(strict_types=1);
require_once(__DIR__ . '/../vendor/autoload.php');

error_reporting(E_ALL);

use Larntz\SocketExperiment\MessageHandler;
use SimpleIPC\SyMPLib\SocketData;
use SimpleIPC\SyMPLib\SocketStreamsServer;
use SimpleIPC\SyMPLib\UnixDomainSocketAddress;

$sockitPath = '/run/user/' . posix_geteuid() . '/sockit';
print("using socket path: " . $sockitPath . PHP_EOL);


$socketsData = new SocketData(new UnixDomainSocketAddress($sockitPath), new MessageHandler());
$server = new SocketStreamsServer([$socketsData]);


if ($server->listen() === false) {
    print("client->connect() failed");
    exit(13);
}


while (true) {
    $num_msg = $server->checkMessages(5);
    print("num_msg " . $num_msg . PHP_EOL);
}
