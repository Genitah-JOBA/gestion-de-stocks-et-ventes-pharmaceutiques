<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:hello';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Displays a test message.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Bonjour! Le test de commande a réussi.');
        return 0;
    }
}