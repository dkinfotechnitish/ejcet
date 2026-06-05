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
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>Students Enquiry</span>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped p-3">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>subject</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($enquiryData as $section)
                                    <tr>
                                        <td>{{ $section->name }}</td>
                                        <td>{{ $section->mobile }}</td>
                                        <td>{{ $section->subject }}</td>
                                        <td>{!! $section->message !!}</td>

                                        <td>
                                            @if ($section->status == 'rejected')
                                                <span class="text-danger">Rejected</span>
                                            @elseif($section->status == 'pending')
                                                <span class="text-warning">Pending</span>
                                            @elseif($section->status == 'resolved')
                                                <span class="text-success">Resolved</span>
                                            @endif
                                        </td>
                                        <td class="d-flex">
                                            <a href="{{ route('admin.enquiry.edit', $section->id) }}"
                                                class="text-primary px-1" title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.enquiry.delete', $section->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this Enquiry?');">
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
                                        <td colspan="8" class="text-center text-danger">No Enquirys Details Found!</td>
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
