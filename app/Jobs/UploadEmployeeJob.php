<?php

namespace App\Jobs;

use App\Models\ImportLog;
use App\Imports\EmployeeImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;

class UploadEmployeeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $path;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function handle()
    {
        EmployeeImport::$inserted = 0;
        EmployeeImport::$duplicates = 0;

        Excel::import(
            new EmployeeImport,
            storage_path('app/'.$this->path)
        );

        ImportLog::create([

            'inserted' => EmployeeImport::$inserted,

            'duplicates' => EmployeeImport::$duplicates

        ]);
    }
}
