<?php

namespace App\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
class DebugCommand extends Command
{
    protected static $defaultName = "app:debug";
    protected static $defaultDescription = "Debug application and autoload";

    protected function configure(): void
    {
        $this->setName(self::$defaultName);
        $this->setDescription(self::$defaultDescription);
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $output->writeln("====Starting Debug===");
        $output->writeln("PHP Version: " . PHP_VERSION);

        $output->writeln("Checking files");
        $files = get_included_files();
        foreach ($files as $file) {
            if (str_contains($file, "autoload")) {
                $output->writeln(" - " . $file);
            }
        }

        $output->writeln("Checking classes:");
        $classesToCheck = [
            "App\Command\DebugCommand",
            "App\Command\ReverseFileContentCommand",
            "App\Command\EncryptFileCommand",
            "App\Command\DecryptFileCommand",
            "App\Command\ListFilesCommand",
            "App\Command\Service\DecryptionService",
            "App\Command\Service\EncryptionService",
            "App\Command\Service\FileContentService",
            "App\Command\Service\CapitalizationService",
            "App\Command\CapitalizeFileCommand",
        ];

        foreach ($classesToCheck as $class) {
            $exists = class_exists($class)
                ? "<info>Exists</info>"
                : "<error>Missing</error>";
            $output->writeln($class . " - " . $exists);
        }

        $output->write("Checking paths: ");

        if (null !== get_include_path()) {
            $output->write("<info>OK</info>\n");
        }

        $output->writeln("====Ending Debug====");

        return Command::SUCCESS;
    }
}
