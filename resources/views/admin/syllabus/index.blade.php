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
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-12">Add Info</h5>
                    </div>

                    <div class="card-body">
                        <div>
                            <form action="{{ route('admin.syllabus.store') }}" method="POST" id="sectionForm">
                                @csrf
                                @method('POST')


                                @php
                                    $event = \App\Models\Syllabus::first();
                                    $heading = $event->heading ?? null;
                                @endphp

                                @if (!$heading)
                                    <div class="mb-8 my-3">
                                        <label for="heading" class="form-label">Heading</label>
                                        <input type="text" name="heading" class="form-control" id="heading"
                                            placeholder="heading" value="{{ old('heading') }}">
                                    </div>
                                    <div class="mb-8 my-3">
                                        <label for="subheading" class="form-label">Sub Heading</label>
                                        <input type="text" name="subheading" class="form-control" id="heading"
                                            placeholder="sub heading" value="{{ old('sub_heading') }}">
                                    </div>
                                @endif

                                <div class="mb-8 my-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" id="title"
                                        placeholder="Title" >
                                </div>
                                <div class="mb-8 my-3">
                                    <label for="sub-title" class="form-label">Sub Title</label>
                                    <input type="text" name="sub-title" class="form-control" id="sub-title"
                                        placeholder="Sub Title" >
                                </div>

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
    @endsection
