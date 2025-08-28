<?php

namespace Larntz\SocketExperiment;

use SimpleIPC\SyMPLib\MessageHandler as MessageHandlerInterface;

class MessageHandler implements MessageHandlerInterface
{
    public function handleMessage(string $msg): string
    {
        print(date('c') . " :: received: '" . $msg . "'" . PHP_EOL);
        return "ok";
    }
}
