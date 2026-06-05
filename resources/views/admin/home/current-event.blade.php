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
                <div>
                    <form action="{{ route('admin.home.submitEvent') }}" method="POST" enctype="multipart/form-data"
                        id="sectionForm">
                        @csrf
                        @method('POST')

                        @php
                            $event = \App\Models\CurrentEvent::first();
                            $heading = $event->heading ?? null;
                        @endphp
                    
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-12">Add Event</h5>
                            </div>

                            <div class="card-body">
                                @if (!$heading)
                                    <div class="mb-8 my-3">
                                        <label for="heading" class="form-label">Heading (Announcement Bar)</label>
                                        <input type="text" name="heading" class="form-control" id="heading"
                                            placeholder="heading" value="{{ old('heading') }}">
                                    </div>
                                @endif

                                <div class="mb-8 my-3">
                                    <label for="title" class="form-label">Title (For Files)</label>
                                    <input type="text" name="title" class="form-control" id="title"
                                        placeholder="Title" value="{{ old('title') }}">
                                </div>

                                <div class="mb-8 my-3">
                                    <label for="file" class="form-label">Attach Files</label>
                                    <input type="file" name="file" class="form-control" id="file">
                                </div>

                                <div class="mb-8 my-3">
                                    <label for="gif" class="form-label">Upload GIF (optional)</label>
                                    <input type="file" name="gif" class="form-control" id="gif"
                                        accept="image/gif">
                                </div>
                            </div>
                        </div>

                         <h3 class="text-warning">Advice To Add Anyone From Both editor content </h3>


                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-12">Add Event</h5>
                            </div>

                            <div class="card-body">

                                <div class="mb-8 my-3">
                                    <label>Content (HTML / Emojis / Links allowed)</label>

                                    <div id="editor" style="height:200px;"></div>

                                    <input type="hidden" name="description" id="description">
                                </div>

                                <div class="mb-8 my-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" name="status" id="status" required>
                                        <option value="">Select Status</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="upcoming">Upcoming</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 : Popup Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Popup Information</h5>
                            </div>

                            <div class="card-body">

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="is_modal" id="is_modal"
                                        value="1">
                                    <label class="form-check-label" for="is_modal">
                                        Enable Popup
                                    </label>
                                </div>

                                <div id="popupFields">
                                    <div class="mb-3">
                                        <label>Popup Content</label>
                                        <div id="modalEditor" style="height:200px;"></div>
                                        <input type="hidden" name="modal_content" id="modal_content">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Button Name</label>
                                                <input type="text" name="btn_txt" class="form-control"
                                                    value="{{ old('btn_txt') }}" placeholder="Apply Now">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Button Link</label>
                                                <input type="url" name="btn_link" class="form-control"
                                                    value="{{ old('btn_link') }}" placeholder="https://example.com">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="mb-8 my-3">
                            <a onclick="history.back()" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>

                </div>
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
