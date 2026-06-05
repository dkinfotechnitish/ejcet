@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-12 mx-auto">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Errors --}}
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

            <div class="container py-4">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>List of Course Sections</span>
                        <a href="{{ route('admin.course.index') }}" class="btn btn-light btn-sm">
                            Add New
                        </a>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Course Category</th>
                                    <th>Courses</th>
                                    <th>Eligibility</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($courseData as $section)
                                    @if ($section->courses->count())
                                        @foreach ($section->courses as $key => $course)
                                            <tr>
                                                <td><span
                                                        class="text-warning">{{ $loop->parent->iteration }}</span>.{{ $loop->iteration }}
                                                </td>

                                                <td>
                                                    <strong>{{ $section->title }}</strong>
                                                </td>
                                                <td>
                                                    <strong>{{ $course->name }}</strong><br>
                                                    <small class="text-muted">{{ $course->duration }}</small>
                                                </td>

                                                <td>
                                                    @if ($course->eligibility)
                                                        {!! nl2br(e($course->eligibility)) !!}
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('admin.course.edit', $course->id) }}"
                                                            class="text-primary" title="Edit Course">
                                                            <i class="fa fa-edit fa-lg"></i>
                                                        </a>

                                                        <form action="{{ route('admin.course.delete', $course->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Delete this course?');">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button class="btn p-0 bg-transparent text-danger">
                                                                <i class="fa fa-trash fa-lg"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        {{-- @else
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">
                                                    No courses in <strong class="text-success" >{{ $section->title }}</strong>
                                                </td>
                                            </tr> --}}
                                    @endif

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-danger">
                                            No Course Categories Found!
                                        </td>
                                    </tr>
                                @endforelse


                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
