@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-12 mx-auto">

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

            <div class="container py-4">

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>Scholarship Slab List</span>

                        <a href="{{ route('admin.scholarship.index') }}" class="btn btn-light btn-sm">
                            Add New
                        </a>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Heading</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Rank</th>
                                    <th>Benefit Title</th>
                                    <th>Benefit Description</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th width="120">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($slabs as $key => $item)
                                    <tr>

                                        <td class="fw-bold">
                                            {{ $item->heading }}  <br> <span class="text-muted">{{ $item->sub_heading }}</span>
                                        </td>
                                        <td class="fw-bold">
                                            {{ $item->title }}  <br> {{ $item->subtitle }}
                                        </td>
                                        <td class="fw-light">
                                            {!! $item->description !!}
                                        </td>
                                        <td class="fw-bold">
                                            {{ $item->rank }}
                                        </td>

                                        <td>
                                            {{ $item->benefit_title }}
                                        </td>
                                        <td>
                                            {{ $item->benefit_description }}
                                        </td>

                                        <td>
                                            {{ $item->amount ?? '-' }}
                                        </td>

                                        <td>
                                            @if ($item->status === 'active')
                                                <span class="text-success fw-semibold">Active</span>
                                            @else
                                                <span class="text-danger fw-semibold">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-2">

                                            <a href="{{ route('admin.scholarship.edit', $item->id) }}" class="text-primary"
                                                title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.scholarship.delete', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this slab?');">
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
                                        <td colspan="6" class="text-center text-muted">
                                            No Scholarship Slabs Found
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
