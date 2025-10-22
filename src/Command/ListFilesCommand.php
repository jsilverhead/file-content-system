<?php

namespace App\Command;

use App\Command\Service\AppConfig;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ListFilesCommand extends Command
{
    protected function configure(): void
    {
        $this->setName("app:list-files");
        $this->setDescription("List files in the working directory");
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $output->writeln("==== Starting list files command ====");

        $files = scandir(AppConfig::getPath());

        $table = new Table($output);

        $table->setHeaders(["Filename", "Extension", "Size"]);
        $rows = [];

        foreach ($files as $file) {
            $extension = mb_strtoupper(pathinfo($file, PATHINFO_EXTENSION));

            $fileSize = "";

            if ($file !== ".." && $file !== ".") {
                $fileSize =
                    number_format(
                        filesize(AppConfig::getPath() . $file) / 1024 / 1024,
                        8
                    ) . " mb";
            }

            $rows[] = [$file, $extension, $fileSize];
        }

        $table->setRows($rows);

        $table->render();

        $output->writeln("==== Command completed ====");

        return Command::SUCCESS;
    }
}
