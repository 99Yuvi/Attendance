<?php
// app/Providers/AppServiceProvider.php

namespace App\Providers;

use App\Domain\Attendance\Repositories\AttendanceRepositoryInterface;
use App\Domain\Attendance\Services\AttendanceCalculator;
use App\Domain\Attendance\Services\HolidayService;
use App\Infrastructure\Repositories\EloquentAttendanceRepository;
use App\Infrastructure\Utilities\TimeConverter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // -----------------------------------------------------------------
        // 1. Repository binding – change the concrete class when you add DB
        // -----------------------------------------------------------------
        $this->app->bind(
            AttendanceRepositoryInterface::class,
            EloquentAttendanceRepository::class
        );

        // -----------------------------------------------------------------
        // 2. AttendanceCalculator – it needs HolidayService + TimeConverter
        // -----------------------------------------------------------------
        $this->app->bind(AttendanceCalculator::class, function ($app) {
            return new AttendanceCalculator(
                $app->make(HolidayService::class),
                $app->make(TimeConverter::class)
            );
        });

        // -----------------------------------------------------------------
        // 3. HolidayService – stateless, just a plain class
        // -----------------------------------------------------------------
        $this->app->bind(HolidayService::class, HolidayService::class);

        // -----------------------------------------------------------------
        // 4. TimeConverter – utility, can be a singleton or a fresh instance
        // -----------------------------------------------------------------
        $this->app->singleton(TimeConverter::class, TimeConverter::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}