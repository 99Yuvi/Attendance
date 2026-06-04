<?php

namespace App\Providers;

use App\Domain\Attendance\Repositories\AttendanceRepositoryInterface;
use App\Infrastructure\Repositories\EloquentAttendanceRepository;
use App\Infrastructure\Utilities\TimeConverter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repository binding
        $this->app->bind(
            AttendanceRepositoryInterface::class,
            EloquentAttendanceRepository::class
        );

        // TimeConverter utility
        $this->app->singleton(TimeConverter::class, TimeConverter::class);
    }

    public function boot(): void
    {
        //
    }
}
