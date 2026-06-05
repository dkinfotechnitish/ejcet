@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-10 mx-auto">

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
                        <span>List of Notices</span>
                        <a href="{{ route('admin.home.notice') }}" class="btn btn-light btn-sm">Add New</a>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Heading</th>
                                    <th>Title</th>
                                    <th>Document</th>
                                    <th>Gif</th>
                                    <th>Content</th>
                                    <th>Popup Content</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($notices as $key => $notice)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $notice->heading }}</td>
                                        <td>{{ $notice->title }}</td>

                                        <td>
                                            @if ($notice->document)
                                                <a href="{{ asset('uploads/notice/' . $notice->document) }}"
                                                    target="_blank">
                                                    Download
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>
                                            @if ($notice->gif)
                                                <img src="{{ asset('uploads/notice/gif/' . $notice->gif) }}" width="50">
                                            @else
                                                —
                                            @endif
                                        </td>

                                          <td>{!! $notice->content !!}</td>
                                          <td>{!! $notice->modal_content !!} <span class="badge badge-info">{{ $notice->is_modal == 1 ? 'Visible' : 'Hidden' }}</span>
                                            <a class="btn btn-primary btn-sm" href="{{$notice->btn_link}}" target="_blank"> {{$notice->btn_txt}} </a>   </td>

                                        <td>
                                            @if ($notice->status == 'active')
                                                <span class="text-success">Active</span>
                                            @elseif ($notice->status == 'upcoming')
                                                <span class="text-warning">Upcoming</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex" >
                                            <a href="{{ route('admin.home.notice.edit', $notice->id) }}"
                                                class="text-primary px-1" title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.home.notice.delete', $notice->id) }}"
                                                method="POST" style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this notice?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                    title="Delete"  >
                                                    <i class="fa fa-trash fa-2x" ></i>
                                                </button>
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">No Notices Found</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
