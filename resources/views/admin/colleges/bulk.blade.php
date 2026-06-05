@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row  mx-auto">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class=" mb-4">

                <div class="card my-4">
                    <div class="card-header justify-space-between d-flex align-items-center">
                        <h5 class="card-title mb-0">Bulk Colleges Addition</h5>
                    </div>

                    <div class="card-body table-responsive">
                        <form action="{{ route('admin.college.import-csv') }}" method="POST">
                            @csrf
                            <span>
                                <label for="select_all">Select All</label>
                                <input type="checkbox" id="select_all">
                            </span>
                            <table class="table table-bordered  table-striped table-hover mt-3">
                                <thead>
                                    <tr>
                                        <th>Select</th>
                                        <th>Institute name</th>
                                        <th>Course name</th>
                                        <th>Address</th>
                                        <th>district</th>
                                        <th>state</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($data as $key => $row)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="selected_rows[]" value="{{ $key }}">
                                            </td>
                                            <td>{{ $row['institute_name'] }} <br> {{ $row['institute_code'] }} </td>
                                            <td>{{ $row['course_name'] }}</td>
                                            <td>{{ $row['address'] }}</td>
                                            <td>{{ $row['district'] }}</td>
                                            <td>{{ $row['state'] }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <a onclick="history.back()" class="btn btn-secondary">
                                Back
                            </a>
                            <button  type="submit"  class="btn btn-success">Import Selected</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script>
        document.getElementById('select_all').onclick = function() {
            let checkboxes = document.querySelectorAll('input[name="selected_rows[]"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
        }
    </script>
@endsection
