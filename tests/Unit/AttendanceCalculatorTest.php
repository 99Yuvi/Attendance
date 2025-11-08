<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Domain\Attendance\Services\AttendanceCalculator;
use App\Domain\Attendance\Services\HolidayService;
use Carbon\Carbon;
use Mockery;

class AttendanceCalculatorTest extends TestCase
{
    private AttendanceCalculator $calculator;
    private HolidayService $holidayService;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock HolidayService
        $this->holidayService = Mockery::mock(HolidayService::class);
        $this->calculator = new AttendanceCalculator($this->holidayService);
    }

    public function test_calculates_full_day_with_extra_hours()
    {
        $date = Carbon::parse('2024-01-15');
        $this->holidayService->shouldReceive('isHoliday')->with($date)->andReturn(false);

        $result = $this->calculator->calculateDailyAttendance(
            $date,
            9.0,  // 9 AM
            19.0  // 7 PM (10 hours worked)
        );

        $this->assertEquals(10.0, $result['worked_hours']);
        $this->assertEquals(1.0, $result['extra_hours']);
        $this->assertEquals('Full Day', $result['status']);
        $this->assertFalse($result['is_holiday']);
    }

    public function test_calculates_half_day()
    {
        $date = Carbon::parse('2024-01-15');
        $this->holidayService->shouldReceive('isHoliday')->with($date)->andReturn(false);

        $result = $this->calculator->calculateDailyAttendance(
            $date,
            9.0,  // 9 AM
            15.0  // 3 PM (6 hours worked)
        );

        $this->assertEquals(6.0, $result['worked_hours']);
        $this->assertEquals(1.5, $result['extra_hours']); // 6 - 4.5
        $this->assertEquals('Half Day', $result['status']);
    }

    public function test_calculates_holiday_hours()
    {
        $date = Carbon::parse('2024-12-25');
        $this->holidayService->shouldReceive('isHoliday')->with($date)->andReturn(true);

        $result = $this->calculator->calculateDailyAttendance(
            $date,
            9.0,
            17.0  // 8 hours worked
        );

        $this->assertEquals(8.0, $result['worked_hours']);
        $this->assertEquals(8.0, $result['extra_hours']); // All hours count as extra
        $this->assertEquals(8.0, $result['holiday_hours']);
        $this->assertEquals('Holiday', $result['status']);
        $this->assertTrue($result['is_holiday']);
    }

    public function test_calculates_too_short_status()
    {
        $date = Carbon::parse('2024-01-15');
        $this->holidayService->shouldReceive('isHoliday')->with($date)->andReturn(false);

        $result = $this->calculator->calculateDailyAttendance(
            $date,
            9.0,
            12.0  // 3 hours worked
        );

        $this->assertEquals(3.0, $result['worked_hours']);
        $this->assertEquals(0.0, $result['extra_hours']);
        $this->assertEquals('Too Short', $result['status']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
