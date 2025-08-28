<?php

namespace Larntz\SocketExperiment;

use SimpleIPC\SyMPLib\MessageHandler as MessageHandlerInterface;

class MessageHandler implements MessageHandlerInterface
{
    public function handleMessage(string $msg): string
    {
        print("received: " . $msg . PHP_EOL);
        return "ok";
    }
}
