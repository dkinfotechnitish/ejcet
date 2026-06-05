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

            <!-- Course Category Card -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Course Category</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.course.category.store') }}" method="POST">
                            @csrf

                            @method('POST')

                            @php
                                $event = \App\Models\CourseSection::first();
                                $heading = $event->heading ?? null;
                            @endphp

                            @if (!$heading)
                                <div class="mb-8 my-3">
                                    <label for="heading" class="form-label">Heading</label>
                                    <input type="text" name="heading" class="form-control" id="heading"
                                        placeholder="heading" value="{{ old('heading') }}">
                                </div>
                                <div class="mb-8 my-3">
                                    <label for="heading" class="form-label">Sub Heading</label>
                                    <input type="text" name="subheading" class="form-control" id="subheading"
                                        placeholder="subheading" value="{{ old('subheading') }}">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Title (Include Emoji)</label>
                                <input type="text" name="title" value="{{ old('title') }}" class="form-control"
                                    placeholder="🩺 Nursing Courses">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subtitle / Description</label>
                                <textarea name="subtitle" value="{{ old('subtitle') }}" class="form-control" rows="3"></textarea>
                            </div>

                            @php
                                $noteData = \App\Models\CourseSection::where('status', 'active')
                                    ->latest()
                                    ->first('note');
                            @endphp
                            @if (!$noteData)
                                <div class="mb-3">
                                    <label class="form-label">Important Notes (Include Emoji)</label>
                                    <input type="text" name="note" value="{{ old('note') }}" class="form-control"
                                        placeholder="Note">
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label">Apply Now Link</label>
                                <input type="text" name="apply_link" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="order" class="form-label">Course Order</label>
                                <input type="number" name="order" class="form-control"
                                    value="{{ old('order') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>


                            <a onclick="history.back()" class="btn btn-secondary">
                                Back
                            </a>
                            <button type="submit" class="btn btn-primary">Add Category</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
