<?php

namespace App\Command\Service;

class EncryptionService
{
    public function encrypt(string $content): string
    {
        $ivDistributive = openssl_cipher_iv_length(AppConfig::getCypherAlgo());
        $iv = openssl_random_pseudo_bytes($ivDistributive);

        $encrypted = openssl_encrypt(
            data: $content,
            cipher_algo: AppConfig::getCypherAlgo(),
            passphrase: AppConfig::getSalt(),
            iv: $iv
        );

        if ($encrypted === false) {
            throw new \Exception("Unable to encrypt data.");
        }

        return $encrypted . AppConfig::getIVPart() . $iv;
    }
}
