<?php

namespace App\Services\SafeExecution;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

abstract class SafeCommand extends Command
{
    public function __construct(
        protected SafeExecutionService $safeExecutionService
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        return $this->safeExecutionService->execute(
            $this,
            function () use ($input, $output) {
                return parent::execute($input, $output);
            }
        );
    }

    public function run(InputInterface $input, OutputInterface $output): int
    {
        return $this->safeExecutionService->execute(
            $this,
            function () use ($input, $output) {
                return parent::run($input, $output);
            }
        );
    }
}
