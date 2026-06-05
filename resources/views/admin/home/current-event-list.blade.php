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
                        <span>List of Current Events</span>
                        <a href="{{ route('admin.home.currentEvent') }}" class="btn btn-light btn-sm">Add New</a>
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
                                    <th>Modal Content</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($events as $key => $event)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $event->heading }}</td>
                                        <td>{{ $event->title }}</td>

                                        <td>
                                            @if ($event->document)
                                                <a href="{{ asset('uploads/event/' . $event->document) }}" target="_blank">
                                                    Download
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>
                                            @if ($event->gif)
                                                <img src="{{ asset('uploads/event/gif/' . $event->gif) }}" width="50">
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>{!! $event->content !!}</td>

                                         <td>{!! $event->modal_content !!} <span class="badge badge-info">{{ $event->is_modal == 1 ? 'Visible' : 'Hidden' }}</span>
                                            <a class="btn btn-primary btn-sm" href="{{$event->btn_link}}" target="_blank"> {{$event->btn_txt}} </a>   </td>


                                        <td>
                                            @if ($event->status == 'active')
                                                <span class="text-success">Active</span>
                                            @elseif ($event->status == 'upcoming')
                                                <span class="text-warning">Upcoming</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.home.event.edit', $event->id) }}" class="text-primary"
                                                title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.home.event.delete', $event->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this event?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                    title="Delete" style="margin-top:-10px;" >
                                                    <i class="fa fa-trash fa-2x" ></i>
                                                </button>
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">No events Found!</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
