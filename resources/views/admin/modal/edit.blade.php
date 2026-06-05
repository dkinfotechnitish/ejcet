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
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="col-md-12">

                <div class="card">

                    <div class="card-header">
                        <h5 class="mb-0">Edit Modal</h5>
                    </div>

                    <form action="{{ route('admin.modal.update', $modal->id) }}" method="POST"
                        enctype="multipart/form-data" id="sectionForm">

                        @csrf
                         @method('PUT')

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Attach To
                                    </label>

                                    <select name="modalable_type" id="modalable_type" class="form-select">

                                        <option value="">
                                            Select Type
                                        </option>

                                        <option value="{{ \App\Models\notice::class }}"
                                            {{ old('modalable_type', $modal->modalable_type) == \App\Models\notice::class ? 'selected' : '' }}>

                                            Public Notice

                                        </option>

                                        <option value="{{ \App\Models\CurrentEvent::class }}"
                                            {{ old('modalable_type', $modal->modalable_type) == \App\Models\CurrentEvent::class ? 'selected' : '' }}>

                                            Current Event

                                        </option>

                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Select Record
                                    </label>

                                    <select name="modalable_id" id="modalable_id" class="form-select">

                                        <option value="">
                                            Select Record
                                        </option>

                                    </select>

                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Modal Title
                                    </label>

                                    <input type="text" name="title" class="form-control"
                                        value="{{ old('title', $modal->title) }}">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Sub Title
                                    </label>

                                    <input type="text" name="sub_title" class="form-control"
                                        value="{{ old('sub_title', $modal->sub_title) }}">

                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Current Image
                                </label>

                                <br>

                                @if ($modal->image_url)
                                    <img src="{{ asset('storage/' . $modal->image_url) }}" width="120"
                                        class="img-thumbnail mb-2">
                                @else
                                    <p>No Image</p>
                                @endif

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Change Image
                                </label>

                                <input type="file" name="image" class="form-control">

                            </div>

                            <div class="mb-3">
                                <label>Content (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;">
                                    {!! old('description', $modal->description) !!}
                                </div>

                                <input type="hidden" name="description" id="description">
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Button Text
                                    </label>

                                    <input type="text" name="btn_txt" class="form-control"
                                        value="{{ old('btn_txt', $modal->btn_txt) }}">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Button Link
                                    </label>

                                    <input type="url" name="btn_link" class="form-control"
                                        value="{{ old('btn_link', $modal->btn_link) }}">

                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Status
                                </label>

                                <select name="is_active" class="form-select">

                                    <option value="1"
                                        {{ old('is_active', $modal->is_active) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0"
                                        {{ old('is_active', $modal->is_active) == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                            <a href="{{ route('admin.modal.index') }}" class="btn btn-secondary">

                                Back

                            </a>

                            <button type="submit" class="btn btn-primary">

                                Update Modal

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>
        const notices = @json($notices);
        const events = @json($events);

        const typeSelect = document.getElementById('modalable_type');
        const recordSelect = document.getElementById('modalable_id');

        const selectedType =
            @json(old('modalable_type', $modal->modalable_type));

        const selectedId =
            @json(old('modalable_id', $modal->modalable_id));

        function loadRecords(type) {

            recordSelect.innerHTML =
                '<option value="">Select Record</option>';

            let data = [];

            if (type === 'App\\Models\\notice') {
                data = notices;
            }

            if (type === 'App\\Models\\CurrentEvent') {
                data = events;
            }

            data.forEach(item => {

                let optionText =
                    item.title ||
                    item.heading ||
                    'Untitled';

                if ((!item.title && !item.heading) && item.content) {

                    const tempDiv =
                        document.createElement('div');

                    tempDiv.innerHTML =
                        item.content;

                    optionText =
                        tempDiv.textContent.trim();
                }

                recordSelect.innerHTML += `
            <option value="${item.id}">
                ${optionText}
            </option>
        `;
            });

            recordSelect.value = selectedId;
        }

        typeSelect.addEventListener('change', function() {
            loadRecords(this.value);
        });

        loadRecords(selectedType);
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
