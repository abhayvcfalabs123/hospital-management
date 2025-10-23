@extends('layout.master')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Doctor CSV Import / Export</h2>

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-5">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="card-title m-0">Manage CSV</h5>

            <div>
                {{-- Import Form --}}
                <form action="{{ route('DoctorImport') }}" method="POST" enctype="multipart/form-data" class="d-inline">
                    @csrf
                    <input type="file" name="csv_file" id="csv_file" class="form-control d-inline-block" style="width: 250px;" required>
                    <button type="submit" class="btn btn-success ms-2">Import CSV</button>
                </form>

                {{-- Export Button --}}
                <a href="{{ route('doctorExport') }}" class="btn btn-primary ms-3">Export CSV</a>
            </div>
        </div>
    </div>

    {{-- Display Imported Doctors --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Imported Doctors</h5>
            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Specialization</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctors as $doctor)
                    <tr>
                        <td>{{ $doctor->id }}</td>
                        <td>{{ $doctor->first_name }}</td>
                        <td>{{ $doctor->last_name }}</td>
                        <td>{{ $doctor->email }}</td>
                        <td>{{ $doctor->phone ?? $doctor->contact }}</td>
                        <td>{{ $doctor->specialization }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No doctors imported yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
