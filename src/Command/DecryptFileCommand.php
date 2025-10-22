<?php

namespace App\Command;

use App\Command\Enum\SupportedTypesEnum;
use App\Command\Service\AppConfig;
use App\Command\Service\DecryptionService;
use App\Command\Service\FileContentService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class DecryptFileCommand extends Command
{
    public function __construct(
        private DecryptionService $decryptionService,
        private FileContentService $fileContentService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName("app:decrypt-file");
        $this->setDescription("Decrypts file");
        $this->addArgument("file", InputArgument::REQUIRED, "File to decrypt");
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $output->writeln("==== Starting decrypting file command =====");
        $fileName = $input->getArgument("file");

        try {
            $output->writeln("Receiving data from file...");
            $content = $this->fileContentService->getContent($fileName);

            $output->writeln("Decrypting data...");
            $decrypted = $this->decryptionService->decrypt($content);

            $output->writeln("Writing data to file...");
            $this->fileContentService->writeContent(
                fileName: $fileName,
                content: $decrypted
            );
        } catch (\Exception $exception) {
            $output->writeln(
                "<error>Unable to decrypt file:</error> " .
                    $exception->getMessage()
            );
            return Command::FAILURE;
        }

        $output->writeln("==== Command completed ====");

        return Command::SUCCESS;
    }
}
