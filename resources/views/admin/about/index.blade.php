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
                        <h5 class="card-title mb-12">About page Content</h5>
                    </div>

                    <form action="{{ route('admin.about.store') }}" method="POST" id="sectionForm">
                        @csrf
                        <div class="card-body">
                            <div class="mb-8 my-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Description (Emojis  allowed)</label>

                                <input type="text" name="description" class="form-control">

                            </div>
                            <div class="mb-3">
                                <label>Content (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;"></div>

                                <input type="hidden" name="sub_description" id="sub_description">
                            </div>


                            <div class="mb-8 my-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <a onclick="history.back()" class="btn btn-secondary">Back</a>
                            <button class="btn btn-primary">Submit</button>

                        </div>
                    </form>
                </div>
            </div>

        </div>

        <script>
            const sectionType = document.getElementById('section_type');
            const extraInput = document.getElementById('extra_input');
            const extraLabel = document.getElementById('extra_label');

            sectionType.addEventListener('change', function() {

                if (this.value === 'state') {
                    extraInput.disabled = false;
                    extraLabel.innerText = 'State Name';
                    extraInput.placeholder = 'Enter state name';
                } else if (this.value === 'courses') {
                    extraInput.disabled = false;
                    extraLabel.innerText = 'Course Name';
                    extraInput.placeholder = 'Enter course name';
                } else {
                    extraInput.disabled = true;
                    extraInput.value = '';
                    extraLabel.innerText = 'State / Course';
                }

            });
        </script>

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
                        document.getElementById('sub_description').value = quill.root.innerHTML;
                    });
                }

            });
        </script>

    @endsection
