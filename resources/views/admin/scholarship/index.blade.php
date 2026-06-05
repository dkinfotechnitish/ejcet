@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-8 mx-auto">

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
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Add Scholarship Slab</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.scholarship.store') }}" method="POST" id="sectionForm">
                            @csrf

                            @php
                                $event = \App\Models\Scholarship::first();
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
                                    placeholder="Title">
                            </div>
                            <div class="mb-8 my-3">
                                <label for="sub-title" class="form-label">Sub Title</label>
                                <input type="text" name="sub-title" class="form-control" id="sub-title"
                                    placeholder="Sub Title">
                            </div>

                            <div class="mb-8 my-3">
                                <label>Content (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;"></div>

                                <input type="hidden" name="description" id="description">
                            </div>

                            <hr>
                            <hr>

                            <div class="mb-3">
                                <label class="form-label">Rank (Include Emoji)</label>
                                <input type="text" name="rank" class="form-control" placeholder="🏆 Rank 1–10"
                                    >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Benefit Title</label>
                                <input type="text" name="benefit_title" class="form-control"
                                    placeholder="100% Fee Waiver" >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Benefit Description</label>
                                <textarea name="benefit_description" class="form-control" rows="3" placeholder="Applicable for top rank holders"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Scholarship Amount / Percentage</label>
                                <input type="text" name="amount" class="form-control"
                                    placeholder="₹50,000 / 75% Scholarship">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <a onclick="history.back()" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">
                                Add Scholarship Slab
                            </button>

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
