@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-12 mx-auto">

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

            <div class="container py-4">

                <div class="card px-5 py-2">

                    <h5>Bulk College Addition</h5>
                    <a href="{{ asset('participating_institutes_sample.csv') }}" class="text-success" target="_blank">
                        <i class="fa fa-file text-success"></i> View Sample
                    </a>

                    <form action="{{ route('admin.college.upload-csv') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label for="">Upload Files (CSV ONLY)</label>
                        <input type="file" name="file" required class="form-control">
                        {{-- <button class="btn btn-primary mt-2" type="submit" name="import_mode" value="preview">Upload & Preview</button> --}}
                        <button class="btn btn-success mt-2 ms-2" type="submit" name="import_mode" value="queue">Upload & Queue Import</button>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>List of Sections</span>
                        <a href="{{ route('admin.college.head') }}" class="btn btn-light btn-sm">Add New</a>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Heading</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Disclaimer</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sections as $key => $section)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>{{ $section->heading }} <br> {{ $section->subheading }}</td>
                                        <td>{{ $section->title }}</td>
                                        <td>{!! $section->description ?? '-' !!}</td>
                                        <td>{{ $section->disclaimer }}</td>

                                        <td>
                                            @if ($section->status == 'active')
                                                <span class="text-success">Active</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="d-flex">
                                            <a href="{{ route('admin.college.head.edit', $section->id) }}"
                                                class="text-primary px-1" title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.college.head.delete', $section->id) }}"
                                                method="POST" style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                    title="Delete">
                                                    <i class="fa fa-trash fa-2x"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No Sections Found</td>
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
