<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\HiddenItemGame;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('game:hidden-item {gridFile} {upSteps} {rightSteps} {downSteps}', function () {
    try {
        $gridFile = $this->argument('gridFile');
        $upSteps = (int) $this->argument('upSteps');
        $rightSteps = (int) $this->argument('rightSteps');
        $downSteps = (int) $this->argument('downSteps');

        // Create game instance and load grid
        $game = new HiddenItemGame();
        $game->loadGridFromFile($gridFile);

        // Calculate probable locations
        $probableLocations = $game->calculateProbableLocations($upSteps, $rightSteps, $downSteps);

        // Display results
        $this->info("=== Hidden Item Game Results ===\n");
        $this->line("Navigation: Up {$upSteps}, Right {$rightSteps}, Down {$downSteps}\n");
        $this->line("Probable item locations:");

        foreach ($probableLocations as $location) {
            $this->line("  {$location['coordinate']}");
        }

        $this->line("\n=== Grid with Probable Locations ===\n");
        $grid = $game->displayGridWithProbableLocations($probableLocations);
        $this->line($grid);

        $this->info("Total probable locations: " . count($probableLocations));

    } catch (\Exception $e) {
        $this->error("Error: " . $e->getMessage());
        return 1;
    }

    return 0;
})->purpose('Find hidden item in grid using directional movements');
