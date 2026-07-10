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

    <h2 class="mb-4">Employee List</h2>

    <!-- Search & Upload -->
    <div class="row align-items-center mb-4">

        <!-- Search -->
        <div class="col-md-6">

            <form action="{{ route('employees.index') }}" method="GET">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by Name or Email..."
                        value="{{ request('search') }}">

                    <button class="btn btn-success" type="submit">
                        Search
                    </button>

                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </form>

        </div>

        <!-- Empty Space -->
        <div class="col-md-3"></div>

        <!-- Upload Button -->
        <div class="col-md-3 text-end">

            <a href="{{ route('employees.upload.form') }}" class="btn btn-primary">

                Upload New Excel

            </a>

        </div>

    </div>

    <!-- Success Message -->
    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <!-- Error Message -->
    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif

    <!-- Import Summary -->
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

    <!-- Employee Table -->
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

            <!-- Pagination -->
            <div class="d-flex justify-content-center">

                {{ $employees->appends(request()->query())->links() }}

            </div>

        </div>

    </div>

</div>

</body>

</html>
