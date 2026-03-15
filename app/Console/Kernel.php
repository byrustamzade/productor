<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('run:hour')->hourly();
        $schedule->command('run:half-hour')->everyThirtyMinutes();
        $schedule->command('run:midnight')->dailyAt('3:15');
        $schedule->command('telescope:clear')->everyThirtyMinutes();
        $schedule->command('run:fifteen-minutes')->everyFifteenMinutes();
        $schedule->command('run:five-minutes')->everyFiveMinutes();
        $schedule->command('run:two-hour')->everyTwoHours();
        $schedule->command('run:daily')->daily();
        $schedule->command('run:six-hour')->everySixHours();
        $schedule->command('run:hourly-at-forty')->hourlyAt(40);
        $schedule->command('run:hourly-at-twenty')->hourlyAt(20);
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
