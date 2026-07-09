<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>

    <style>
        table{
            border-collapse: collapse;
            width:100%;
            margin-top:20px;
        }

        table,th,td{
            border:1px solid black;
            padding:10px;
        }

        th{
            background:#f2f2f2;
        }
    </style>
</head>
<body>

    @if ($errors->any())
    <div style="color:red; font-weight:bold;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if(session('error'))
    <div style="color:red; font-weight:bold; margin-bottom:15px;">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div style="color:green; font-weight:bold; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

@if($importLog)

<div style="background:#d4edda;padding:15px;margin-bottom:20px;">

<b>Import Completed</b>

<br><br>

Inserted Records :

{{ $importLog->inserted }}

<br>

Duplicate Records Skipped :

{{ $importLog->duplicates }}

</div>

@endif

<h2>Upload Employee Excel</h2>

<form action="{{ route('employees.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="file" name="file" required>

    <button type="submit">Upload</button>
</form>

<hr>

<h2>Employee List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
    </tr>

    @forelse($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->email }}</td>
            <td>{{ $employee->age }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4">No Records Found</td>
        </tr>
    @endforelse
</table>

</body>
</html>
