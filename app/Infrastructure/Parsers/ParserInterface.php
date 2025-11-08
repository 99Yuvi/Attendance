<?php

// app/Infrastructure/Parsers/ParserInterface.php

namespace App\Infrastructure\Parsers;

use App\Domain\Attendance\Models\Attendance;

interface ParserInterface
{
    public function parse(string $filePath): Attendance;
}