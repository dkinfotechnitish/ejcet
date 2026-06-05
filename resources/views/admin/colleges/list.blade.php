@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-12 mx-auto">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form id="bulkDeleteForm" action="{{ route('admin.college.bulk.delete') }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="selected_ids" id="selected_ids">
            </form>

            <div class="container py-4">

                <div class="card">
                    <div class="card-header">Filter Colleges</div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.college.list.filter') }}">
                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <input type="text" name="institute_name" class="form-control"
                                        placeholder="🔍 Institute Name" value="{{ request('institute_name') }}">
                                </div>

                                <div class="col-md-3">
                                    <input type="text" name="state" class="form-control" placeholder="🔍 State"
                                        value="{{ request('state') }}">
                                </div>

                                <div class="col-md-3">
                                    <input type="text" name="district" class="form-control" placeholder="🔍 District"
                                        value="{{ request('district') }}">
                                </div>

                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Fetch Data
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        @php
                            $data = \App\Models\Institute::count('institute_name');
                        @endphp
                        <span>List of Colleges
                            (<strong class="text-success">
                                {{ $data ? $data : 0 }}
                            </strong>)</span>
                        <a href="{{ route('admin.college.index') }}" class="btn btn-light btn-sm">
                            Single College
                        </a>

                    </div>

                    <div class="card-body table-responsive">

                       
                        <a href="{{ route('admin.college.second.list') }}" class="btn btn-danger btn-sm mx-3">Bulk
                            Delete</a>

                        {{--
                        <span>
                            <label for="select_all">Select All</label>
                            <input type="checkbox" id="select_all">
                        </span>

                        <button type="button" class="btn btn-danger btn-sm mx-3" onclick="submitBulkDelete()">
                            <i class="fa fa-trash"></i> Selected Colleges
                        </button> --}}

                        <table class="table table-bordered table-striped table-hover mt-3">
                            <thead class="table-light">
                                <tr>
                                    <th>Institute Name</th>
                                    <th>Location</th>
                                    <th>Course</th>
                                    <th>status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody id="collegeTable">
                                @foreach ($CollegeData as $key => $institute)
                                    <tr>
                                        <td>{{ $institute->institute_name }} <br> {{ $institute->institute_code }}</td>

                                        <td>{{ $institute->address }} <br> <span class="text-info">State</span> :
                                            {{ $institute->state }} <br>
                                            <span class="text-info">District</span> : {{ $institute->district }} <br>
                                            {{ $institute->pincode }}
                                        </td>
                                        <td>{{ $institute->course_name }}</td>
                                        <td>
                                            @if ($institute->status == 'active')
                                                <span class="text-success">Active</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex">

                                                <a href="{{ route('admin.college.edit', $institute->id) }}"
                                                    class="text-primary px-1" title="Edit Section">
                                                    <i class="fa fa-edit fa-2x"></i>
                                                </a>

                                                <form action="{{ route('admin.college.delete', $institute->id) }}"
                                                    style="display:inline" method="POST"
                                                    onsubmit="return confirm('Delete this College From list?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                        title="Delete">
                                                        <i class="fa fa-trash fa-2x"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($CollegeData->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-danger text-center">No Colleges Found!</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        {{ $CollegeData->links('pagination::bootstrap-5') }}

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--
    <script>
        document.getElementById('select_all').onclick = function() {
            let checkboxes = document.querySelectorAll('.row_checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        }
    </script>


    <script>
        function submitBulkDelete() {
            let selected = [];

            document.querySelectorAll('.row_checkbox:checked').forEach(cb => {
                selected.push(cb.value);
            });

            if (selected.length === 0) {
                alert('Please select at least one college');
                return;
            }

            if (!confirm('Delete selected colleges?')) {
                return;
            }

            document.getElementById('selected_ids').value = selected.join(',');
            document.getElementById('bulkDeleteForm').submit();
        }
    </script> --}}

@endsection
