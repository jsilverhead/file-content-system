<?php

namespace App\Command\Service;
class DecryptionService
{
    public function decrypt(string $encryptedData): string
    {
        if (
            false ===
            str_contains(
                haystack: $encryptedData,
                needle: AppConfig::getIVPart()
            )
        ) {
            throw new \Exception("Encrypted data does not contain IV part");
        }

        $encryptedStringAsArray = explode(
            separator: AppConfig::getIVPart(),
            string: $encryptedData
        );

        $encryptedString = $encryptedStringAsArray[0];
        $iv = $encryptedStringAsArray[1];
        $decryptedData = openssl_decrypt(
            data: $encryptedString,
            cipher_algo: AppConfig::getCypherAlgo(),
            passphrase: AppConfig::getSalt(),
            iv: $iv
        );

        if (false === $decryptedData) {
            throw new \Exception("Unable to decrypt data.");
        }

        return $decryptedData;
    }
}
