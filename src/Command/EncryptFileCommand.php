<?php

namespace App\Command;

use App\Command\Enum\SupportedTypesEnum;
use App\Command\Service\EncryptionService;
use App\Command\Service\AppConfig;
use App\Command\Service\FileContentService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class EncryptFileCommand extends Command
{
    public function __construct(
        private readonly EncryptionService $encryptionService,
        private FileContentService $fileContentService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName("app:encrypt-file");
        $this->setDescription("Encrypts file by the salt");
        $this->addArgument("file", InputArgument::REQUIRED, "File to encrypt");
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $output->writeln("==== Encrypting file command start =====");
        $fileName = $input->getArgument("file");

        try {
            $output->writeln("Receiving data from file...");
            $content = $this->fileContentService->getContent($fileName);

            $output->writeln("Encrypting data...");
            $encrypted = $this->encryptionService->encrypt($content);

            $output->writeln("Writing data to file...");
            $this->fileContentService->writeContent(
                fileName: $fileName,
                content: $encrypted
            );
        } catch (\Exception $exception) {
            $output->writeln(
                "<error>Unable to encrypt file:</error> " .
                    $exception->getMessage()
            );
            return Command::FAILURE;
        }

        $output->writeln("==== Command completed ====");

        return Command::SUCCESS;
    }
}
