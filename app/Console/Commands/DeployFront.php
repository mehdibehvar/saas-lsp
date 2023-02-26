<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeployFront extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deploy:front';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deploy front changes to the development environment';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if ($this->confirm('Did you commit your chages?')) {
            exec("liara deploy --app 7learn2022 --api-token eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VySUQiOiI2MzdiNTM3OTk0Y2FmNTUyNWVlNGM2MGIiLCJpYXQiOjE2NzUxNTk4NjR9.2C5yUNt_7xtX4eN06vdrYSbA4mwvd6MaJMtCMmQIugo --detach --platform=laravel");

            $this->info('Deployed successfully');

            return true;
        }
    }
}
