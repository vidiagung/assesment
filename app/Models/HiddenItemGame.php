<?php

namespace App\Models;

/**
 * HiddenItemGame - A CLI game to find hidden items in a grid
 * 
 * The player starts at position X and must navigate:
 * 1. Up A steps
 * 2. Right B steps
 * 3. Down C steps
 * 
 * The system calculates all possible item locations based on these movements.
 */
class HiddenItemGame
{
    private array $grid = [];
    private array $startPosition = [];
    private int $rows = 0;
    private int $cols = 0;

    /**
     * Load grid from file
     */
    public function loadGridFromFile(string $filePath): bool
    {
        if (!file_exists($filePath)) {
            throw new \Exception("Grid file not found: {$filePath}");
        }

        $content = file_get_contents($filePath);
        $lines = array_filter(array_map('trim', explode("\n", $content)), 'strlen');

        if (empty($lines)) {
            throw new \Exception("Grid file is empty");
        }

        $this->grid = [];
        foreach ($lines as $row => $line) {
            $this->grid[$row] = str_split($line);
        }

        $this->rows = count($this->grid);
        $this->cols = $this->rows > 0 ? count($this->grid[0]) : 0;

        $this->findStartPosition();

        return true;
    }

    /**
     * Load grid from string
     */
    public function loadGridFromString(string $gridString): bool
    {
        $lines = array_filter(array_map('trim', explode("\n", $gridString)), 'strlen');

        if (empty($lines)) {
            throw new \Exception("Grid is empty");
        }

        $this->grid = [];
        foreach ($lines as $row => $line) {
            $this->grid[$row] = str_split($line);
        }

        $this->rows = count($this->grid);
        $this->cols = $this->rows > 0 ? count($this->grid[0]) : 0;

        $this->findStartPosition();

        return true;
    }

    /**
     * Find the starting position (X) in the grid
     */
    private function findStartPosition(): void
    {
        for ($r = 0; $r < $this->rows; $r++) {
            for ($c = 0; $c < count($this->grid[$r]); $c++) {
                if ($this->grid[$r][$c] === 'X') {
                    $this->startPosition = ['row' => $r, 'col' => $c];
                    return;
                }
            }
        }

        throw new \Exception("Starting position (X) not found in grid");
    }

    /**
     * Calculate probable item locations
     * 
     * @param int $upSteps Steps to move up
     * @param int $rightSteps Steps to move right
     * @param int $downSteps Steps to move down
     * @return array List of probable coordinates
     */
    public function calculateProbableLocations(int $upSteps, int $rightSteps, int $downSteps): array
    {
        if (!$this->startPosition) {
            throw new \Exception("No starting position found");
        }

        $probableLocations = [];

        // Start from the starting position
        $startRow = $this->startPosition['row'];
        $startCol = $this->startPosition['col'];

        // Move up A steps - can stop at any step
        for ($up = 0; $up <= $upSteps; $up++) {
            $currentRow = $startRow - $up;

            // Make sure we're within bounds and on a clear path or starting position
            if ($currentRow < 0 || !$this->isValidPosition($currentRow, $startCol)) {
                break;
            }

            // From this position, move right B steps
            for ($right = 0; $right <= $rightSteps; $right++) {
                $currentCol = $startCol + $right;

                // Make sure we're within bounds and on a clear path
                if ($currentCol >= $this->cols || !$this->isValidPosition($currentRow, $currentCol)) {
                    break;
                }

                // From this position, move down C steps
                for ($down = 0; $down <= $downSteps; $down++) {
                    $finalRow = $currentRow + $down;

                    // Make sure we're within bounds and on a clear path
                    if ($finalRow >= $this->rows || !$this->isValidPosition($finalRow, $currentCol)) {
                        break;
                    }

                    // This is a probable location
                    $probableLocations[] = [
                        'row' => $finalRow,
                        'col' => $currentCol,
                        'coordinate' => "({$finalRow}, {$currentCol})"
                    ];
                }
            }
        }

        return $probableLocations;
    }

    /**
     * Check if a position is valid (not an obstacle, within bounds)
     */
    private function isValidPosition(int $row, int $col): bool
    {
        if ($row < 0 || $row >= $this->rows || $col < 0 || $col >= $this->cols) {
            return false;
        }

        $cell = $this->grid[$row][$col] ?? null;
        return $cell !== '#' && $cell !== null;
    }

    /**
     * Display grid with probable locations marked with $
     */
    public function displayGridWithProbableLocations(array $probableLocations): string
    {
        // Create a copy of the grid
        $displayGrid = array_map(fn($row) => array_values($row), $this->grid);

        // Mark probable locations with $ (but not the starting position)
        $locationMap = [];
        foreach ($probableLocations as $location) {
            $row = $location['row'];
            $col = $location['col'];
            if (!($row === $this->startPosition['row'] && $col === $this->startPosition['col'])) {
                $displayGrid[$row][$col] = '$';
                $locationMap["{$row},{$col}"] = true;
            }
        }

        // Build string output
        $output = "";
        for ($r = 0; $r < $this->rows; $r++) {
            $output .= implode('', $displayGrid[$r]) . "\n";
        }

        return $output;
    }

    /**
     * Get the grid
     */
    public function getGrid(): array
    {
        return $this->grid;
    }

    /**
     * Get start position
     */
    public function getStartPosition(): array
    {
        return $this->startPosition;
    }

    /**
     * Get grid dimensions
     */
    public function getDimensions(): array
    {
        return ['rows' => $this->rows, 'cols' => $this->cols];
    }
}
