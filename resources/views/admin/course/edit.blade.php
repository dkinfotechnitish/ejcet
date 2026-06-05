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
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Edit Course: {{ $courseData->title }}
                        </h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.course.update', $courseData->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="section_id" value="{{ $courseData->section_id }}">

                            <div class="mb-3">
                                <label class="form-label">Course Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $courseData->name }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Duration</label>
                                <input type="text" name="duration" class="form-control"
                                    value="{{ $courseData->duration }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Eligibility Criteria</label>
                                <textarea name="eligibility" class="form-control" rows="4">{{ $courseData->eligibility }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success">Update Course</button>
                            <a onclick="history.back()" class="btn btn-secondary">Back</a>
                        </form>
                    </div>
                </div>
            </div>



        </div>
    </div>
@endsection
