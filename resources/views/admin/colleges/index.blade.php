@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-10 mx-auto">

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
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Colleges</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.college.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Institute Code</label>
                                <input type="text" name="code" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Institute Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            @php
                                $data = \App\Models\Course::select('name')->get();
                            @endphp

                            <div class="mb-3">
                                <label>Select Course </label>
                                <select name="course" class="form-select">
                                    @foreach ($data as $item)
                                        <option value="{{ $item->name }}" {{ $item->name == 'active' ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">University Name</label>
                                <input type="text" name="university" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">District</label>
                                <input type="text" name="district" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pin Code</label>
                                <input type="text" name="pin" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Institute Type</label>
                                <input type="text" name="itype" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Aggradation Type</label>
                                <input type="text" name="atype" class="form-control">
                            </div>
                            <a onclick="history.back()" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Add College</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
