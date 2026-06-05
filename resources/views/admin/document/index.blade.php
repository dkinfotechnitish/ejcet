@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-10 mx-auto">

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

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <strong>Create Announcements</strong>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.announcement.docs.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Announcements Title </label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                    placeholder="Enter announcements title">

                            </div>
                            <div class="mb-3">
                                <label class="form-label">Announcements Link </label>
                                <input type="text" name="url" class="form-control" value="{{ old('url') }}"
                                    placeholder="Enter announcements Link">

                            </div>
                            <div class="mb-3">
                                <label class="form-label">Announcements Gif </label>
                                <input type="file" name="gif" class="form-control" value="{{ old('gif') }}"
                                    placeholder="Enter announcements Gif">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Syllabus Document</label>
                                <input type="file" name="syllabus_docs" class="form-control">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Information Bulletin Document</label>
                                <input type="file" name="info_bulltin_docs" class="form-control">

                            </div>

                            <div class="mb-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>

                            </div>

                            <div class="text-end">
                                <a onclick="history.back()" class="btn btn-secondary">
                                    Back
                                </a>
                                <button type="submit" class="btn btn-success">
                                    Save
                                </button>
                            </div>

                        </form>
                    </div>
                </div>


            </div>
        </div>

    </div>
@endsection
