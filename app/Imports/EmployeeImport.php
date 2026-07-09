<?php

namespace App\Imports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class EmployeeImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    public static $inserted = 0;

    public static $duplicates = 0;

    public function model(array $row)
    {
        if (Employee::where('email', $row['email'])->exists()) {

            self::$duplicates++;

            return null;
        }

        self::$inserted++;

        return new Employee([
            'name'  => $row['name'],
            'email' => $row['email'],
            'age'   => $row['age'],
        ]);
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
