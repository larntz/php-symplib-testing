<?php

const FORMAT_FIELD_SEPARATOR = '/';
const FORMAT_LENGTH = 'J';
const KEY_LENGTH = 'length';
const FORMAT_PAYLOAD = 'A*';
const KEY_PAYLOAD = 'payload';
const PACK_FORMAT = FORMAT_LENGTH . FORMAT_PAYLOAD;
const UNPACK_FORMAT = FORMAT_LENGTH . KEY_LENGTH
    . FORMAT_FIELD_SEPARATOR
    . FORMAT_PAYLOAD . KEY_PAYLOAD;

function packer(string $msg): void
{
    print("original msg == '" . $msg . "'" . PHP_EOL);
    print("strlen(msg) == " . strlen($msg) .  PHP_EOL);
    $packed = pack(PACK_FORMAT, strlen($msg), $msg);
    print("strlen(packed) == " . strlen($packed) . " (+8 bytes for header)" . PHP_EOL);
    $unpacked = unpack(UNPACK_FORMAT, $packed);
    print("unpacked == '" . $unpacked['payload'] . "'" . PHP_EOL);
    print("strlen(unpacked) == " . strlen($unpacked['payload']) . PHP_EOL);
    print("unpacked['length'] == " . $unpacked['length'] . PHP_EOL);
}

$spaced = "space space space > ";
print("we're now going to pack a message with a trailing space: '" . $spaced . "'" . PHP_EOL);
packer($spaced);

print(PHP_EOL . "-----" . PHP_EOL . PHP_EOL);

$not_spaced = "word word word word >";
print("we're now going to pack a message _without_ a trailing space: '" . $not_spaced . "'" . PHP_EOL);
packer($not_spaced);
