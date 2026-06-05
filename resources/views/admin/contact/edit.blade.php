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
                        <h5 class="card-title mb-12">Contact Page Content</h5>
                    </div>

                    <form action="{{ route('admin.contact.update', $contact->id) }}" method="POST" id="sectionForm">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            @php
                                $event = \App\Models\Contact::first();
                                $heading = $event->heading ?? null;
                            @endphp

                            @if (!$heading)
                                <div class="mb-8 my-3">
                                    <label for="heading" class="form-label">Heading</label>
                                    <input type="text" name="heading" class="form-control" id="heading"
                                        placeholder="heading" value="{{ old('heading') }}" value="{{ old('heading', $contact->heading) }}">
                                </div>
                                <div class="mb-8 my-3">
                                    <label for="subheading" class="form-label">Sub Heading</label>
                                    <input type="text" name="subheading" class="form-control" id="heading"
                                        placeholder="sub heading" value="{{ old('subheading', $contact->sub_heading) }}">
                                </div>
                            @endif

                            <div class="mb-8 my-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $contact->title) }}" placeholder="title">
                            </div>

                            <div class="mb-3">
                                <label>Content (HTML / Emojis / Links allowed)</label>

                                <div id="editor" style="height:200px;">{!! old('sub_description', $contact->description) !!}</div>

                                <input type="hidden" name="sub_description"  id="sub_description">
                            </div>

                            <div class="mb-3">
                                <label>Social Media & Add (Media Links in content)</label>
                                <select name="follow" class="form-select">
                                    <option value="">Select</option>
                                    <option value="fb" {{ $contact->follw == 'fb' ? 'selected' : '' }}>Facebook</option>
                                    <option value="insta" {{ $contact->follw == 'insta' ? 'selected' : '' }}>Instagram</option>
                                    <option value="youtube" {{ $contact->follw == 'youtube' ? 'selected' : '' }}>Youtube</option>
                                    <option value="twitter" {{ $contact->follw == 'twitter' ? 'selected' : '' }}>Twitter</option>
                                    <option value="whatsapp" {{ $contact->follw == 'whatsapp' ? 'selected' : '' }}>Whatsapp</option>
                                    <option value="other" {{ $contact->follw == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" {{ $contact->status == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ $contact->status == 'inactive' ? 'selected' : '' }}>Inactive
                                    </option>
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
