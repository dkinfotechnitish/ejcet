@extends('admin.index')

@section('adminContent')
    <div class="container-fluid">

        <div class="row col-md-10 mx-auto">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-12">Policies Page Content</h5>
                    </div>

                    <form action="{{ route('admin.policy.store') }}" method="POST" id="sectionForm">
                        @csrf

                        <div class="card-body">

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

                            <div class="mb-3">
                                <label>Content (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;"></div>

                                <input type="hidden" name="sub_description" id="sub_description">
                            </div>
                            <div class="mb-3">
                                <label>Select Page Where Content Will Be Added</label>
                                <select name="page_name" class="form-select">
                                    <option value="">Select</option>
                                    {{-- <option value="faq">FAQ</option> --}}
                                    <option value="pp">Privacy & Policy</option>
                                    <option value="tc">Term & Conditions</option>
                                    <option value="cp">Copyright Policy</option>
                                    <option value="rcp">Refund & Cancellation Policy </option>
                                    <option value="d">Disclaimer</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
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
                    document.getElementById('sub_description').value = quill.root.innerHTML;
                });
            }

        });
    </script>
@endsection
