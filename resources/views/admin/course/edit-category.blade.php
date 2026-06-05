@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-10 mx-auto">

            {{-- Success --}}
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

            {{-- Edit Course Category --}}
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Course Category</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.course.category.update', $course->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            @php
                                $event = \App\Models\CourseSection::where('id', $course->id)->first();
                            @endphp

                            @if ($event)
                                <div class="mb-8 my-3">
                                    <label for="heading" class="form-label">Heading</label>
                                    <input type="text" name="heading" class="form-control" id="heading"
                                        placeholder="heading" value="{{ old('heading', $event->heading ?? '') }}">
                                </div>

                                <div class="mb-8 my-3">
                                    <label for="subheading" class="form-label">Sub Heading</label>
                                    <input type="text" name="subheading" class="form-control" id="subheading"
                                        placeholder="subheading" value="{{ old('subheading', $event->subheading ?? '') }}">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Section Title (Emoji Allowed)</label>
                                <input type="text" name="title" class="form-control" value="{{ $course->title }}"
                                    >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subtitle / Description</label>
                                <textarea name="subtitle" class="form-control" rows="3">{{ $course->subtitle }}</textarea>
                            </div>

                            
                                <div class="mb-3">
                                    <label class="form-label">Important Notes (Include Emoji)</label>
                                    <input type="text" name="note" value="{{ $course->note }}" class="form-control"
                                        placeholder="Note">
                                </div>
                            

                            <div class="mb-3">
                                <label class="form-label">Apply Now Link</label>
                                <input type="text" name="apply_link" class="form-control"
                                    value="{{ $course->apply_link }}">
                            </div>

                            <div class="mb-3">
                                <label for="order" class="form-label">Course Order</label>
                                <input type="number" name="order" class="form-control"
                                    value="{{  $course->order }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" {{ $course->status == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive" {{ $course->status == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>

                            <a onclick="history.back()" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Update Category</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
