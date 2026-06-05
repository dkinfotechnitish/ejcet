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
                        <span>List Of Course Category</span>
                        <a href="{{ route('admin.course.category.index') }}" class="btn btn-light btn-sm">
                            Add New
                        </a>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Heading</th>
                                    <th>Title</th>
                                    <th>Note</th>
                                    <th>Apply Link</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($sections as $key => $section)
                                    <tr>
                                        <td>{{ $key + 1 }} </td>

                                        <td><strong>{{ $section->heading }} <br>  {{ $section->subheading }}</strong></td>
                                        <td><strong>{{ $section->title }} <br>  {{ $section->subtitle }}</strong></td>

                                        <td>{{ $section->note}}</td>

                                        <td>
                                            @if ($section->apply_link)
                                                <a href="{{ $section->apply_link }}" target="_blank">
                                                    Open Link
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>
                                            @if ($section->status === 'active')
                                                <span class="text-success">Active</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('admin.course.category.edit', $section->id) }}"
                                                    class="text-primary px-1" title="Edit Section">
                                                    <i class="fa fa-edit fa-2x"></i>
                                                </a>

                                                <form action="{{ route('admin.course.category.delete', $section->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('This will delete the category and all courses. Continue?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                        title="Delete">
                                                        <i class="fa fa-trash fa-2x"></i>
                                                    </button>
                                                </form>
                                            </div>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center  text-danger">
                                            No Course Sections Found!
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
