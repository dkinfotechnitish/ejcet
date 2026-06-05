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
                        <h5 class="card-title mb-0">Update Scholarship Slab</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.scholarship.update', $slab->id) }}" method="POST" id="sectionForm">
                            @csrf
                            @method('PUT')

                            @php
                                $event = \App\Models\Scholarship::find($slab->id)
                                    ->whereNotNull('heading')
                                    ->where('heading', '!=', '')
                                    ->first();

                                $heading = $event->heading ?? null;
                            @endphp

                            @if ($heading)
                                <div class="mb-8 my-3">
                                    <label for="heading" class="form-label">Heading</label>
                                    <input type="text" name="heading" class="form-control" id="heading"
                                        placeholder="heading" value="{{ $slab->heading }}">
                                </div>
                                <div class="mb-8 my-3">
                                    <label for="subheading" class="form-label">Sub Heading</label>
                                    <input type="text" name="subheading" class="form-control" id="heading"
                                        placeholder="sub heading" value="{{ $slab->sub_heading }}">
                                </div>
                            @endif

                            <div class="mb-8 my-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" id="title" placeholder="Title"
                                    value="{{ $slab->title }}">
                            </div>
                            <div class="mb-8 my-3">
                                <label for="sub-title" class="form-label">Sub Title</label>
                                <input type="text" name="sub-title" class="form-control" id="sub-title"
                                    placeholder="Sub Title" value="{{ $slab->subtitle }}">
                            </div>

                            <div class="mb-3">
                                <label>Description (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;">
                                    {!! old('description', $slab->description) !!}
                                </div>

                                <input type="hidden" name="description" id="description">
                            </div>

                            <hr>
                            <hr>

                            <div class="mb-3">
                                <label class="form-label">Rank (Include Emoji)</label>
                                <input type="text" name="rank" class="form-control"
                                    value="{{ old('rank', $slab->rank) }}" placeholder="🏆 Rank 1–10">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Benefit Title</label>
                                <input type="text" name="benefit_title" class="form-control"
                                    value="{{ old('benefit_title', $slab->benefit_title) }}" placeholder="100% Fee Waiver"
                                    >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Benefit Description</label>
                                <textarea name="benefit_description" class="form-control" rows="3" placeholder="Applicable for top rank holders">{{ old('benefit_description', $slab->benefit_description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Scholarship Amount / Percentage</label>
                                <input type="text" name="amount" class="form-control"
                                    value="{{ old('amount', $slab->amount) }}" placeholder="₹50,000 / 75% Scholarship">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="active" {{ $slab->status == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive" {{ $slab->status == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <a onclick="history.back()" class="btn btn-secondary mx-3 my-2">Back</a>
                                <button type="submit" class="btn btn-primary">
                                    Update Slab
                                </button>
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
