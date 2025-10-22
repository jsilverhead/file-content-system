<?php

namespace App\Command\Service;

class AppConfig
{
    private const FILE_PATH = __DIR__ . "/../Files/";
    private const CYPHER_ALGO = "aes-128-cbc";
    private const SALT = "3nCr4p7";
    private const IV_PART = ":::IV:::";

    public static function getPath(): string
    {
        return self::FILE_PATH;
    }
    public static function getCypherAlgo(): string
    {
        return self::CYPHER_ALGO;
    }
    public static function getSalt(): string
    {
        return self::SALT;
    }
    public static function getIVPart(): string
    {
        return self::IV_PART;
    }
}
