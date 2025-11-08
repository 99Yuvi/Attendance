<?php

// app/Domain/Attendance/Models/Employee.php

namespace App\Domain\Attendance\Models;

class Employee
{
    public string $name;
    public string $dept;
    public string $userId;

    public function __construct(string $name, string $dept, string $userId)
    {
        $this->name = $name;
        $this->dept = $dept;
        $this->userId = $userId;
    }
}