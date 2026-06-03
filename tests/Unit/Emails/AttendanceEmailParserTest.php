<?php

namespace Tests\Unit\Emails;

use App\Domain\Attendance\Services\HolidayService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttendanceEmailParserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_detects_holidays_in_eml_files()
    {
        // Arrange
        $emlFiles = [
            'ATTENDANCE SHEET -DECEMBER.eml' => [
                'expected_holidays' => [
                    '2024-12-01', // Sunday
                    '2024-12-08', // Sunday
                    '2024-12-15', // Sunday
                    '2024-12-22', // Sunday + 4th Saturday
                    '2024-12-25', // Christmas
                    '2024-12-29', // Sunday
                ],
                'expected_working_days' => [
                    '2024-12-02', // Monday
                    '2024-12-03', // Tuesday
                    '2024-12-04', // Wednesday
                    '2024-12-05', // Thursday
                    '2024-12-06', // Friday
                    '2024-12-07', // 1st Saturday
                ]
            ]
            // Add more EML files with their expected holidays and working days
        ];

        $holidayService = $this->app->make(HolidayService::class);
        
        foreach ($emlFiles as $emlFile => $expectedData) {
            // Act - Parse the EML file
            $emlPath = storage_path("app/test_eml_files/{$emlFile}");
            
            if (!file_exists($emlPath)) {
                $this->markTestSkipped("Test EML file not found: {$emlFile}");
                continue;
            }
            
            $emlContent = file_get_contents($emlPath);
            
            // Extract dates from EML (this is a simplified example - you'll need to adjust based on actual EML format)
            preg_match_all('/\d{2}-[A-Za-z]{3}-\d{4}/', $emlContent, $matches);
            $datesInEmail = array_unique($matches[0] ?? []);
            
            // Convert dates to YYYY-MM-DD format
            $datesInEmail = array_map(function($date) {
                return \Carbon\Carbon::parse($date)->format('Y-m-d');
            }, $datesInEmail);
            
            // Test holidays
            foreach ($expectedData['expected_holidays'] as $holiday) {
                $this->assertTrue(
                    $holidayService->isHoliday($holiday),
                    "Expected {$holiday} to be a holiday in {$emlFile}"
                );
                
                // Verify the date appears in the email
                $this->assertContains(
                    $holiday,
                    $datesInEmail,
                    "Holiday date {$holiday} not found in {$emlFile}"
                );
            }
            
            // Test working days
            foreach ($expectedData['expected_working_days'] as $workingDay) {
                $this->assertFalse(
                    $holidayService->isHoliday($workingDay),
                    "Expected {$workingDay} to be a working day in {$emlFile}"
                );
            }
        }
    }
    
    /** @test */
    public function it_handles_eml_files_correctly()
    {
        $emlFile = 'ATTENDANCE SHEET -DECEMBER.eml';
        $emlPath = storage_path("app/test_eml_files/{$emlFile}");
        
        if (!file_exists($emlPath)) {
            $this->markTestSkipped("Test EML file not found: {$emlFile}");
            return;
        }
        
        $emlContent = file_get_contents($emlPath);
        
        // Basic validation that the file contains expected content
        $this->assertStringContainsString('ATTENDANCE SHEET', $emlContent, 'EML file does not contain expected content');
        
        // Test that we can parse dates from the email
        $this->assertNotEmpty(
            preg_match('/\d{2}-[A-Za-z]{3}-\d{4}/', $emlContent),
            'No dates found in EML file'
        );
    }
    
    // Add more test methods for specific EML parsing functionality
}
