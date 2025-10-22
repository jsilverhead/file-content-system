<?php

namespace App\Command\Enum;

enum SupportedTypesEnum: string
{
    case TXT = "txt";
    case HTML = "html";
    case CSS = "css";
    case JS = "js";

    case PHP = "php";
    case DOC = "doc";
    case DOCX = "docx";
    case PDF = "pdf";
    case MD = "md";

    public static function isSupportedType(string $extension): bool
    {
        foreach (self::cases() as $type) {
            if ($extension === $type->value) {
                return true;
            }
        }

        return false;
    }
}
