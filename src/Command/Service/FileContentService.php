<?php

namespace App\Command\Service;

use App\Command\Enum\SupportedTypesEnum;

class FileContentService
{
    private function validate(string $fileName): void
    {
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);

        if (false === SupportedTypesEnum::isSupportedType($extension)) {
            throw new \Exception("Unsupported type: " . $extension);
        }

        $filePath = AppConfig::getPath() . $fileName;

        if (!file_exists($filePath)) {
            throw new \Exception("File not found: " . $filePath);
        }
    }

    public function getContent(string $fileName): string
    {
        $filePath = AppConfig::getPath() . $fileName;
        $this->validate($fileName);

        try {
            $content = file_get_contents($filePath);
        } catch (\Exception $e) {
            throw new \Exception(
                "Can not get file contents: " . $e->getMessage()
            );
        }

        printf("File encoding: " . mb_detect_encoding($content) . PHP_EOL);

        return $content;
    }

    public function writeContent(string $fileName, string $content): void
    {
        $filePath = AppConfig::getPath() . $fileName;

        try {
            file_put_contents($filePath, $content, LOCK_EX);
        } catch (\Exception $e) {
            throw new \Exception(
                "Can not write file contents: " . $e->getMessage()
            );
        }
    }
}
