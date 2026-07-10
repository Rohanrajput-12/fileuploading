<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-2">

        <h2>Employee List</h2>

        <a href="{{ route('employees.upload.form') }}" class="btn btn-primary">

            Upload New Excel

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif

    @if($importLog)

        <div class="alert alert-info">

            <h5>Latest Import Summary</h5>

            <hr>

            <strong>Inserted Records :</strong>

            {{ $importLog->inserted }}

            <br>

            <strong>Duplicate Records Skipped :</strong>

            {{ $importLog->duplicates }}

        </div>

    @endif

    <div class="card shadow">

        <div class="card-header">

            <h5 class="mb-0">

                Employees

            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">

                    <tr>

                        <th>ID</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Age</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($employees as $employee)

                        <tr>

                            <td>{{ $employee->id }}</td>

                            <td>{{ $employee->name }}</td>

                            <td>{{ $employee->email }}</td>

                            <td>{{ $employee->age }}</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center text-danger">

                                No Employees Found

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-center">

                {{ $employees->links() }}

            </div>

        </div>

    </div>

</div>

</body>

</html>
