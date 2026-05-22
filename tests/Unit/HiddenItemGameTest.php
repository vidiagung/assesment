<?php

namespace Tests\Unit;

use App\Models\HiddenItemGame;
use PHPUnit\Framework\TestCase;

class HiddenItemGameTest extends TestCase
{
    public function test_load_grid_from_string(): void
    {
        $gridString = "###########\n#.........#\n#...X....#\n#.........#\n#........#\n###########";
        
        $game = new HiddenItemGame();
        $game->loadGridFromString($gridString);

        $startPosition = $game->getStartPosition();
        $this->assertEquals(2, $startPosition['row']);
        $this->assertEquals(4, $startPosition['col']);
    }

    public function test_calculate_probable_locations_simple(): void
    {
        $gridString = "###########\n#.........#\n#...X....#\n#.........#\n#........#\n###########";
        
        $game = new HiddenItemGame();
        $game->loadGridFromString($gridString);

        $probableLocations = $game->calculateProbableLocations(1, 1, 1);

        // With up 1, right 1, down 1 from position (2,4):
        // Possible paths:
        // 1. No movement: (2,4)
        // 2. Up 1: (1,4)
        // 3. Up 1, Right 1: (1,5)
        // 4. Up 1, Right 1, Down 1: (2,5)
        
        $this->assertNotEmpty($probableLocations);
        $coordinates = array_map(fn($loc) => $loc['coordinate'], $probableLocations);
        
        $this->assertContains('(2, 4)', $coordinates);
        $this->assertContains('(1, 4)', $coordinates);
        $this->assertContains('(1, 5)', $coordinates);
        $this->assertContains('(2, 5)', $coordinates);
    }

    public function test_grid_with_obstacles(): void
    {
        $gridString = "#####\n#X..#\n###.#\n#...#\n#####";
        
        $game = new HiddenItemGame();
        $game->loadGridFromString($gridString);

        $startPosition = $game->getStartPosition();
        $this->assertEquals(1, $startPosition['row']);
        $this->assertEquals(1, $startPosition['col']);

        // With obstacles, the navigation is limited
        $probableLocations = $game->calculateProbableLocations(1, 2, 1);
        
        $this->assertNotEmpty($probableLocations);
    }

    public function test_display_grid_with_probable_locations(): void
    {
        $gridString = "###########\n#.........#\n#...X....#\n#.........#\n#........#\n###########";
        
        $game = new HiddenItemGame();
        $game->loadGridFromString($gridString);

        $probableLocations = $game->calculateProbableLocations(1, 1, 1);
        $displayedGrid = $game->displayGridWithProbableLocations($probableLocations);

        // Verify that $ appears in the grid
        $this->assertStringContainsString('$', $displayedGrid);
        // Verify X is still in the grid
        $this->assertStringContainsString('X', $displayedGrid);
    }

    public function test_movement_stops_at_obstacle(): void
    {
        $gridString = "#####\n#X##\n#...#\n#####";
        
        $game = new HiddenItemGame();
        $game->loadGridFromString($gridString);

        // Right movement should stop at obstacle
        $probableLocations = $game->calculateProbableLocations(0, 5, 0);

        // Only position (1,1) should be possible since there's a wall to the right
        $coordinates = array_map(fn($loc) => $loc['coordinate'], $probableLocations);
        $this->assertContains('(1, 1)', $coordinates);
    }

    public function test_no_start_position_throws_exception(): void
    {
        $gridString = "#########\n#.......#\n#.......#\n#########";
        
        $game = new HiddenItemGame();
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Starting position (X) not found');
        
        $game->loadGridFromString($gridString);
    }

    public function test_empty_grid_throws_exception(): void
    {
        $game = new HiddenItemGame();
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Grid is empty');
        
        $game->loadGridFromString('');
    }
}
