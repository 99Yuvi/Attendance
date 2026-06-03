<?php

namespace Tests\Unit;

use App\Domain\Attendance\Services\HolidayService;
use Database\Seeders\HolidaysTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HolidaysTableSeederTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_adds_holidays_correctly()
    {
        // Arrange
        $holidayService = $this->app->make(HolidayService::class);
        $seeder = new HolidaysTableSeeder();
        
        // Get the expected holidays from the seeder using reflection
        $reflection = new \ReflectionClass($seeder);
        $property = $reflection->getProperty('holidays');
        $property->setAccessible(true);
        $expectedHolidays = $property->getValue($seeder);
        
        // Act
        $seeder->run($holidayService);
        $addedHolidays = $holidayService->getHolidays();
        
        // Assert
        $this->assertCount(count($expectedHolidays), $addedHolidays);
        
        // Check that all expected holidays are marked as holidays
        foreach ($expectedHolidays as $date) {
            $this->assertTrue(
                $holidayService->isHoliday($date), 
                "$date should be marked as a holiday"
            );
        }
    }
    
    /** @test */
    public function it_does_not_add_duplicate_holidays()
    {
        // Arrange
        $holidayService = $this->app->make(HolidayService::class);
        $seeder = new HolidaysTableSeeder();
        
        // Run the seeder twice
        $seeder->run($holidayService);
        $firstRunCount = count($holidayService->getHolidays());
        
        // Act
        $seeder->run($holidayService);
        
        // Assert
        $this->assertCount(
            $firstRunCount, 
            $holidayService->getHolidays(), 
            'Running the seeder twice should not create duplicate holidays'
        );
    }
    
    /** @test */
    public function it_only_adds_valid_dates()
    {
        // Arrange
        $holidayService = $this->app->make(HolidayService::class);
        $seeder = new HolidaysTableSeeder();
        
        // Get the holidays array to check
        $reflection = new \ReflectionClass($seeder);
        $property = $reflection->getProperty('holidays');
        $property->setAccessible(true);
        $holidays = $property->getValue($seeder);
        
        // Act
        $seeder->run($holidayService);
        $addedHolidays = $holidayService->getHolidays();
        
        // Assert that we have some holidays
        $this->assertCount(count($holidays), $addedHolidays);
        
        // Verify each date is in YYYY-MM-DD format and is valid
        foreach ($addedHolidays as $holiday) {
            $date = $holiday['date'] ?? $holiday;
            
            $this->assertMatchesRegularExpression(
                '/^\d{4}-\d{2}-\d{2}$/',
                $date,
                "Holiday date {$date} is not in YYYY-MM-DD format"
            );
            
            // Verify it's a valid date
            $this->assertNotFalse(
                \DateTime::createFromFormat('Y-m-d', $date),
                "Holiday date {$date} is not a valid date"
            );
        }
    }
}
