@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span>Lists</span>
                <a href="{{ route('admin.announcement.docs.index') }}" class="btn btn-light btn-sm">
                    Add New
                </a>

            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Id</th>
                            <th>Title</th>
                            <th>Link</th>
                            <th>Gif</th>
                            <th>Syllabus Docs</th>
                            <th>Bulletin Docs</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($docs as $key => $bulletin)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $bulletin->title }}</td>
                                <td>{{ $bulletin->url }}</td>
                                <td>
                                    @if ($bulletin->gif)
                                        <a href="{{ asset('uploads/doc/gif/' . $bulletin->gif) }}">
                                            📄
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if ($bulletin->syllabus_docs)
                                        <a href="{{ asset('uploads/doc/syllabus_docs/' . $bulletin->syllabus_docs) }}" >
                                            📄
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if ($bulletin->info_bulltin_docs)
                                        <a href="{{ asset('uploads/doc/info_bulltin_docs/' . $bulletin->info_bulltin_docs) }}" >
                                            📄
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if ($bulletin->status == 'active')
                                        <span class="text-success">Active</span>
                                    @else
                                        <span class="text-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.announcement.docs.edit', $bulletin->id) }}"
                                        class="text-primary me-2" title="Edit">
                                        <i class="fa fa-edit fa-2x"></i>
                                    </a>
                                    <form action="{{ route('admin.announcement.docs.delete', $bulletin->id) }}"
                                        method="POST" style="display:inline-block"
                                        onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                            title="Delete" style="margin-top:-10px;">
                                            <i class="fa fa-trash fa-2x"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if ($docs->isEmpty())
                            <tr>
                                <td colspan="6">No Bulletins Found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
