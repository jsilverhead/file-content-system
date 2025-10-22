<?php

namespace App\Command;

use App\Command\Service\FileContentService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ReverseFileContentCommand extends Command
{
    public function __construct(private FileContentService $fileContentService)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName("app:reverse-file-content");
        $this->setDescription("Reverse the file content");
        $this->addArgument("file", InputArgument::REQUIRED, "File name");
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $output->writeln("==== Reverse file content command start ====");
        $fileName = $input->getArgument("file");

        try {
            $output->writeln("Receiving data from file...");
            $content = $this->fileContentService->getContent($fileName);

            $output->writeln("Reversing content...");
            $reversed = strrev($content);

            $output->writeln("Writing data to file...");
            $this->fileContentService->writeContent(
                fileName: $fileName,
                content: $reversed
            );
        } catch (\Exception $exception) {
            $output->writeln(
                "<error>Unable to reverse:</error> " . $exception->getMessage()
            );
            return Command::FAILURE;
        }

        $output->writeln("==== Command completed ====");

        return Command::SUCCESS;
    }
}
