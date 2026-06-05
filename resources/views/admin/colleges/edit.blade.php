@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-10 mx-auto">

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

            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit College Details</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.college.update', $college->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Institute Code</label>
                                <input type="text" name="code" value="{{ old('code', $college->institute_code) }}"
                                    class="form-control" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Institute Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $college->institute_name) }}" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">University Name</label>
                                <input type="text" name="university" class="form-control"
                                    value="{{ old('university', $college->university) }}" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control"
                                    value="{{ old('address', $college->address) }}" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control"
                                    value="{{ old('state', $college->state) }}" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">District</label>
                                <input type="text" name="district" class="form-control"
                                    value="{{ old('district', $college->district) }}" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pin Code</label>
                                <input type="text" name="pin" class="form-control"
                                    value="{{ old('pin', $college->pincode) }}" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Institute Type</label>
                                <input type="text" name="itype" class="form-control"
                                    value="{{ old('itype', $college->institute_type) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Aggradation Type</label>
                                <input type="text" name="atype" class="form-control"
                                    value="{{ old('atype', $college->aggradation_type) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Course</label>
                                <input type="text" name="course" class="form-control"
                                    value="{{ old('course', $college->course_name) }}">
                            </div>

                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" {{ $college->status == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ $college->status == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>

                            <a onclick="history.back()" class="btn btn-secondary">
                                Back
                            </a>

                            <button type="submit" class="btn btn-success">
                                Update College
                            </button>

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
