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
                    <div class="card-header">
                        <h5 class="card-title">Delete Colleges</h5>
                    </div>

                    <div class="card-body table-responsive">

                        <span>
                            <label for="select_all">Select All</label>
                            <input type="checkbox" id="select_all">
                        </span>

                        <button type="button" class="btn btn-danger btn-sm mx-3" onclick="submitBulkDelete()">
                            <i class="fa fa-trash"></i> Selected Colleges
                        </button>

                        <table class="table table-bordered table-striped table-hover mt-3">
                            <thead class="table-light">
                                <tr>
                                    <th>Select</th>
                                    <th>Institute Name</th>
                                    <th>Location</th>
                                    <th>Course</th>
                                    <th>State</th>
                                    <th>District</th>
                                </tr>
                            </thead>

                            <tbody id="collegeTable">
                                @foreach ($query as $key => $institute)
                                    <tr>
                                        <td class="d-flex">
                                            <input type="checkbox" class="row_checkbox" value="{{ $institute->id }}">
                                        </td>

                                        <td>{{ $institute->institute_name }} <br> {{ $institute->institute_code }}</td>

                                        <td>{{ $institute->address }} <br> {{ $institute->pincode }}</td>
                                        <td>{{ $institute->course_name }}</td>
                                        <td>{{ $institute->state }}</td>
                                        <td>{{ $institute->district }}</td>

                                    </tr>
                                @endforeach
                                @if ($query->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-danger text-center">No Colleges Found!</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>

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
    </script>

@endsection
