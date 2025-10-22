<?php

namespace App\Command;

use App\Command\Service\CapitalizationService;
use App\Command\Service\FileContentService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CapitalizeFileCommand extends Command
{
    public function __construct(
        private CapitalizationService $capitalizationService,
        private FileContentService $fileContentService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName("app:capitalize-file");
        $this->setDescription("Capitalize file contents");
        $this->addArgument("file", InputArgument::REQUIRED, "File name");
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $output->writeln("==== Starting capitalizing file command =====");

        $fileName = $input->getArgument("file");

        try {
            $output->writeln("Receiving data from file...");
            $content = $this->fileContentService->getContent($fileName);

            $output->writeln("Capitalizing content...");
            $capitalized = $this->capitalizationService->capitalize($content);

            $output->writeln("Writing data to file...");
            $this->fileContentService->writeContent($fileName, $capitalized);
        } catch (\Exception $exception) {
            $output->writeln(
                "<error>Unable to capitalize file:</error> " .
                    $exception->getMessage()
            );
        }

        $output->writeln("==== End capitalizing file command =====");
        return Command::SUCCESS;
    }
}
