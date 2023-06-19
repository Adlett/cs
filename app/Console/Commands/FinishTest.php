<?php

namespace App\Console\Commands;

use App\Models\Leagues;
use App\Models\Team;
use App\Models\Tournaments;
use Illuminate\Console\Command;

class FinishTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Завершение заброшенных тестов';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        $val = 7;
        var_dump($val % 4);
        var_dump($val / 4);



        return;
        $array = [1,1,1,1,3,4,2,2,3,5,1];




        Leagues::factory(4)->create();
        return true;
    }
}
