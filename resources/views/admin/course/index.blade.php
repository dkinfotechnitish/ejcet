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

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Add Course</h5>
                    </div>

                    <div class="card-body">
                        @if ($sections->count() > 0)
                            <form action="{{ route('admin.course.store') }}" method="POST">
                                @csrf
                                @method('POST')

                                <div class="mb-3">
                                    <label class="form-label">Select Course Category</label>
                                    <select name="section_id" class="form-select" required>
                                        <option value="">-- Select Course Category--</option>
                                        @foreach ($sections as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->section_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Course Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name')}}" >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="duration" class="form-control"
                                        value="{{ old('duration') }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Eligibility Criteria</label>
                                    <textarea name="eligibility" class="form-control" rows="4">{{ old('eligibility') }}</textarea>
                                </div>

                                <a onclick="history.back()" class="btn btn-secondary">Back</a>
                                <button type="submit" class="btn btn-success">Add Course</button>
                            </form>
                        @else
                            <div class="mb-3">
                                <p class="form-label text-danger">No Category Found. Please add category first.</p>
                                <a href="{{ route('admin.course.category.index') }}" class="btn btn-primary">
                                    Add Category First
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
