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

            <div class="col ">
                <form action="{{ route('admin.home.event.update', $event->id) }}" method="POST"
                    enctype="multipart/form-data" id="sectionForm">
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-12">Edit Info</h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-8 my-3">
                                <label for="heading" class="form-label">Heading (Announcement Bar)</label>
                                <input type="text" name="heading" class="form-control" id="heading"
                                    placeholder="heading" value="{{ $event->heading ?? old('heading') }}">
                            </div>

                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" value="{{ $event->title }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Current GIF</label><br>
                                @if ($event->gif)
                                    <img src="{{ asset('uploads/notice/gif/' . $event->gif) }}" width="80"
                                        class="mb-2 border rounded">
                                @else
                                    <span class="text-muted">No GIF</span>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label>Current Document</label><br>
                                @if ($event->document)
                                    <a href="{{ asset('uploads/notice/' . $event->document) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        View Document
                                    </a>
                                @else
                                    <span class="text-muted">No Document</span>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label>Change Document</label>
                                <input type="file" name="file" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <small class="text-muted">Leave empty to keep existing document</small>
                            </div>

                            <div class="mb-3">
                                <label>Change GIF</label>
                                <input type="file" name="gif" class="form-control" accept="image/gif">
                                <small class="text-muted">Leave empty to keep existing GIF</small>
                            </div>
                        </div>
                    </div>
                    <div class="card">

                        <div class="card-body">


                            <div class="mb-3">
                                <label>Content (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;">
                                    {!! old('content', $event->content) !!}
                                </div>

                                <input type="hidden" name="description" id="description">
                            </div>

                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" {{ $event->status == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="upcoming" {{ $event->status == 'upcoming' ? 'selected' : '' }}>Upcoming
                                    </option>
                                    <option value="inactive" {{ $event->status == 'inactive' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Popup Information</h5>
                            </div>

                            <div class="card-body">

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="is_modal" id="is_modal"
                                        value="1" {{ $event->is_modal ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_modal">
                                        Enable Popup
                                    </label>
                                </div>

                                <div id="popupFields">
                                    <div class="mb-3">
                                        <label>Popup Content</label>
                                        <div id="modalEditor" style="height:200px;">{!! old('content', $event->modal_content) !!}</div>
                                        <input type="hidden" name="modal_content" id="modal_content">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Button Name</label>
                                                <input type="text" name="btn_txt" class="form-control"
                                                    value="{{ old('btn_txt', $event->btn_txt) }}"
                                                    placeholder="Apply Now">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Button Link</label>
                                                <input type="url" name="btn_link" class="form-control"
                                                    value="{{ old('btn_link', $event->btn_link) }}"
                                                    placeholder="https://example.com">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <a onclick="history.back()" class="btn btn-secondary">Back</a>
                        <button class="btn btn-success">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    </div>

    
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var quill = new Quill('#editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{
                            'header': [1, 2, 3, false]
                        }],
                        [{
                            'size': ['small', false, 'large', 'huge']
                        }],
                        ['bold', 'italic', 'underline'],
                        [{
                            'color': []
                        }, {
                            'background': []
                        }],
                        [{
                            'list': 'ordered'
                        }, {
                            'list': 'bullet'
                        }],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            var form = document.getElementById('sectionForm');

            if (form) {
                form.addEventListener('submit', function() {
                    document.getElementById('description').value = quill.root.innerHTML;
                });
            }

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var quill = new Quill('#modalEditor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{
                            'header': [1, 2, 3, false]
                        }],
                        [{
                            'size': ['small', false, 'large', 'huge']
                        }],
                        ['bold', 'italic', 'underline'],
                        [{
                            'color': []
                        }, {
                            'background': []
                        }],
                        [{
                            'list': 'ordered'
                        }, {
                            'list': 'bullet'
                        }],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            var form = document.getElementById('sectionForm');

            if (form) {
                form.addEventListener('submit', function() {
                    document.getElementById('modal_content').value = quill.root.innerHTML;
                });
            }

        });
    </script>
@endsection
