<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\UploadEmployeeJob;
use App\Models\Employee;
use App\Models\ImportLog;
use Maatwebsite\Excel\Facades\Excel;


class EmployeeController extends Controller
{
      public function index(Request $request)
{
    $search = $request->input('search');

    $employees = Employee::query();

    if (!empty($search)) {

        $employees->where(function ($query) use ($search) {

            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');

        });

    }

    $employees = $employees->latest()->paginate(10);

    // Keep search while changing pages
    $employees->appends([
        'search' => $search
    ]);

    $importLog = ImportLog::latest()->first();

    if ($importLog) {
        $tempLog = clone $importLog;
        $importLog->delete();
        $importLog = $tempLog;
    }

    return view('employee.index', compact('employees', 'importLog', 'search'));
}

     public function upload(Request $request)
{

    $request->validate(
    [
        'file' => 'required|mimes:xlsx,xls',
    ],
    [
        'file.required' => 'Please select an Excel file.',
        'file.mimes' => 'Only Excel files (.xlsx or .xls) are allowed.',
    ]
);

    try {

        $rows = Excel::toArray([], $request->file('file'));
        // dd($rows);

        if (empty($rows) || empty($rows[0]) || empty($rows[0][0])) {
            return back()->with('error', 'The uploaded Excel file is empty.');
        }

        $headers = array_filter($rows[0][0], function ($value) {
         return trim((string)$value) !== '';
        });

        $headers = array_values($headers);

        $headers = array_map(function ($header) {
            return strtolower(trim($header));
        }, $headers);

        $expectedHeaders = ['name', 'email', 'age'];

        if ($headers !== $expectedHeaders) {
            return redirect()->route('employees.index')->with(
                'error',
                'Invalid Excel format. Expected columns must be: name, email, age.'
            );
        }

        $path = $request->file('file')->store('uploads');

        UploadEmployeeJob::dispatch($path);

        return redirect()->route('employees.index')
            ->with('success', 'File uploaded successfully. Import started.');

    } catch (\Exception $e) {

        return back()->with('error', 'Something went wrong while reading the Excel file.');

    }
}
}
