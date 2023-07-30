<?php

namespace App\Console\Commands;

use App\Models\Leagues;
use App\Models\Player;
use Illuminate\Console\Command;

class UnbanPlayer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'players:unban';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Сброс бана по истечению времени';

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

        Player::where('status', Player::STATUS_BANNED)
            ->where('ban_end_time', '<', time())
            ->update(['ban_end_time' => null, 'status' => Player::STATUS_ACTIVE]);
        return 0;
    }
}
