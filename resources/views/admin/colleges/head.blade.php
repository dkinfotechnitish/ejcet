@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-10 mx-auto">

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
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Colleges</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.college.head.store') }}" method="POST" id="sectionForm">
                            @csrf

                            @method('POST')

                            @php
                                $event = \App\Models\College::first();
                                $heading = $event->heading ?? null;
                            @endphp

                            @if (!$heading)
                                <div class="mb-8 my-3">
                                    <label for="heading" class="form-label">Heading</label>
                                    <input type="text" name="heading" class="form-control" id="heading"
                                        placeholder="heading" value="{{ old('heading') }}">
                                </div>
                                <div class="mb-8 my-3">
                                    <label for="heading" class="form-label">Sub Heading</label>
                                    <input type="text" name="subheading" class="form-control" id="subheading"
                                        placeholder="subheading" value="{{ old('subheading') }}">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Disclaimer</label>
                                <input type="text" name="disclaimer" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Description (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;"></div>

                                <input type="hidden" name="description" id="description">
                            </div>

                            <div class="mb-8 my-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <a onclick="history.back()" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Add Head</button>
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
