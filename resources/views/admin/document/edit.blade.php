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
            <div class="card shadow-sm">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Announcement</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.announcement.docs.update', $bulletin->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Title & Announcement</label>
                                <input type="text" name="title" class="form-control"
                                    value="{{ old('title', $bulletin->title) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Announcements Link </label>
                                <input type="text" name="url" class="form-control"
                                    value="{{ old('url', $bulletin->url) }}" placeholder="Enter announcements Link">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Announcements Gif </label>
                                <input type="file" name="gif" class="form-control"
                                    value="{{ old('gif', $bulletin->gif) }}" placeholder="Enter announcements Gif">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Syllabus Document</label>
                                <input type="file" name="syllabus_docs" class="form-control">
                                @if ($bulletin->syllabus_docs)
                                    <a href="{{ asset('storage/' . $bulletin->syllabus_docs) }}" target="_blank">📄 Existing
                                        File</a>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Information Bulletin Document</label>
                                <input type="file" name="info_bulltin_docs" class="form-control">
                                @if ($bulletin->info_bulltin_docs)
                                    <a href="{{ asset('storage/' . $bulletin->info_bulltin_docs) }}" target="_blank">📄
                                        Existing File</a>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active"
                                        {{ old('status', $bulletin->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive"
                                        {{ old('status', $bulletin->status) == 'inactive' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>

                            <a onclick="history.back()"  class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-success">Update Announcement</button>
                        </form>
                    </div>
                </div>

            </div>

        </div>

    </div>
@endsection
