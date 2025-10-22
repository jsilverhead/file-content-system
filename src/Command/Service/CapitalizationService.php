<?php

namespace App\Command\Service;

class CapitalizationService
{
    public function capitalize(string $string): string
    {
        $string = mb_strtolower($string);
        $encoding = mb_detect_encoding($string);

        $chars = preg_split("//u", $string, -1, PREG_SPLIT_NO_EMPTY);

        foreach ($chars as $index => $char) {
            if ($index === 0) {
                $chars[$index] = mb_strtoupper($char, encoding: $encoding);
            }
            if (
                in_array($char, [".", "?", "!"]) &&
                isset($chars[$index + 1]) &&
                isset($chars[$index + 2]) &&
                $chars[$index + 1] === " "
            ) {
                $chars[$index + 2] = mb_strtoupper(
                    $chars[$index + 2],
                    encoding: $encoding
                );
            }
        }

        return implode("", $chars);
    }
}
