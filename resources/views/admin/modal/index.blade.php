@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span>Modal List</span>

                <a href="{{ route('admin.modal.create') }}" class="btn btn-light btn-sm">
                    Add Modal
                </a>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Type</th>
                            <th>Attached Record</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Button</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($modalData as $key => $modal)
                            @php

                                $type = '-';
                                $recordName = '-';

                                if ($modal->modalable_type == 'App\Models\notice') {
                                    $type = 'Public Notice';

                                    $recordName =
                                        $modal->modalable->title ?? strip_tags($modal->modalable->content ?? '-');
                                }

                                if ($modal->modalable_type == 'App\Models\CurrentEvent') {
                                    $type = 'Current Event';

                                    $recordName =
                                        $modal->modalable->title ?? strip_tags($modal->modalable->content ?? '-');
                                }

                            @endphp

                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $type }}
                                    </span>
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($recordName, 50) }}
                                </td>

                                <td>
                                    {{ $modal->title ?? '-' }} <br> {{ $modal->sub_title ?? '-' }}
                                </td>
                                <td>{!! $modal->description ?? '-' !!}</td>


                                <td>

                                    @if ($modal->image_url)
                                        <img src="{{ asset('storage/' . $modal->image_url) }}" width="60"
                                            class="img-thumbnail">
                                    @else
                                        -
                                    @endif

                                </td>

                                <td>

                                    @if ($modal->btn_txt)
                                            <a href="{{ $modal->btn_link }}" class="badge bg-success" target="_blank">
                                                {{ $modal->btn_txt }}
                                            </a>
                                    @else
                                        -
                                    @endif

                                </td>

                                <td>

                                    @if ($modal->is_active)
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>
                                    @endif

                                </td>

                                <td>

                                    <a href="{{ route('admin.modal.edit', $modal->id) }}" class="text-primary me-2">

                                        <i class="fa fa-edit fa-lg"></i>

                                    </a>

                                    <form action="{{ route('admin.modal.delete', $modal->id) }}" method="POST"
                                        style="display:inline-block">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="border-0 bg-transparent text-danger"
                                            onclick="return confirm('Delete this modal?')">

                                            <i class="fa fa-trash fa-lg"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="text-center text-danger">
                                    No Modals Found!  😊
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection
