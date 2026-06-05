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
                        <strong>Create Candidate Profile</strong>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.candidate.profile.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                    placeholder="Enter Title">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">SubTitle</label>
                                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}"
                                    placeholder="Enter Subtitle">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">subtitle Link</label>
                                <input type="text" name="url" class="form-control" value="{{ old('url') }}"
                                    placeholder="Enter Subtitle Link">

                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Title Emoji</label>
                                <input type="text" name="emoji" class="form-control" value="{{ old('emoji') }}"
                                    placeholder="Enter title Emoji">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">New Title</label>
                                <input type="text" name="newtitle" class="form-control" value="{{ old('newtitle') }}"
                                    placeholder="Enter New title">

                            </div>
                            <div class="mb-3">
                                <label class="form-label">New SubTitle</label>
                                <input type="text" name="newsubtitle" class="form-control"
                                    value="{{ old('newsubtitle') }}" placeholder="Enter New Subtitle">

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
