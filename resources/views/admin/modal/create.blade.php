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
                        <h5 class="card-title mb-12">Modal Content</h5>
                    </div>

                    <form id="sectionForm" action="{{ route('admin.modal.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Attach To</label>

                                    <select name="modalable_type" id="modalable_type" class="form-select">
                                        <option value="">Select Type</option>
                                        <option value="{{ \App\Models\notice::class}}">Public Notice</option>
                                        <option value="{{ \App\Models\CurrentEvent::class}}">Current Event</option>
                                        {{-- <option value="App\Models\notice">Public Notice</option>
                                        <option value="App\Models\CurrentEvent">Current Event</option> --}}
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Record</label>

                                    <select name="modalable_id" id="modalable_id" class="form-select">
                                        <option value="">Select First</option>
                                    </select>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Modal Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sub Title</label>
                                    <input type="text" name="sub_title" class="form-control"
                                        value="{{ old('sub_title') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label>Content (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;"></div>

                                <input type="hidden" name="description" id="description">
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

                            <div class="mb-3">
                                <label class="form-label">Status</label>

                                <select name="is_active" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                Back
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Save Modal
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

        <script>
    const notices = @json($notices);
    const events = @json($events);

    const typeSelect = document.getElementById('modalable_type');
    const recordSelect = document.getElementById('modalable_id');

    typeSelect.addEventListener('change', function() {

        recordSelect.innerHTML =
            '<option value="">Select Record</option>';

        let data = [];

        if (this.value === 'App\\Models\\notice') {
            data = notices;
        }

        if (this.value === 'App\\Models\\CurrentEvent') {
            data = events;
        }

        data.forEach(item => {

            let optionText =
                item.title ||
                item.heading ||
                'Untitled';

            if ((!item.title && !item.heading) && item.content) {

                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = item.content;

                optionText = tempDiv.textContent.trim();
            }

            recordSelect.innerHTML += `
                <option value="${item.id}">
                    ${optionText}
                </option>
            `;
        });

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
                        document.getElementById('description').value = quill.root.innerHTML;
                    });
                }

            });
        </script>

    @endsection
