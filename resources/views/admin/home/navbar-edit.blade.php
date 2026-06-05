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

                @if (!empty($data->navbar))
                    <!-- Menu Section Edit -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-12">Navigation Menu Info</h5>
                        </div>

                        <div class="card-body">
                            <div>
                                <form action="{{ route('admin.home.menu.update', $data->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-8 my-3">
                                        <label for="navbar" class="form-label">Navbar Name</label>
                                        <input type="text" name="navbar" value="{{ $data->navbar }}"
                                            class="form-control" placeholder="navbar">
                                    </div>

                                    <div class="mb-8 my-3">
                                        <label for="order" class="form-label">Navbar Order</label>
                                        <input type="number" name="navbar_order" class="form-control"
                                            value="{{ $data->navbar_order }}" placeholder="rename">
                                    </div>

                                    <div class="mb-8 my-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" {{ $data->status == 'active' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="inactive" {{ $data->status == 'inactive' ? 'selected' : '' }}>
                                                Inactive
                                            </option>
                                        </select>
                                    </div>

                                    <div class="mb-8 my-3">
                                        <a onclick="history.back()" class="btn btn-secondary">Back</a>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                @elseif (!empty($data->hero_images || $data->hero_title))
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-12">Hero Section</h5>
                        </div>

                        <div class="card-body">
                            <div>
                                <form action="{{ route('admin.home.hero.update', $data->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-8 my-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $data->hero_title }}" placeholder="navbar">
                                    </div>
                                    <div class="mb-8 my-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text" name="description" class="form-control"
                                            value="{{ $data->hero_description }}" placeholder="navbar">
                                    </div>
                                    {{-- <div class="mb-8 my-3">
                                        <label class="form-label">Images (jpg,jpeg,png,webp | max:2MB)</label>
                                        <input type="file" name="images[]" class="form-control" multiple>
                                    </div> --}}

                                    <label class="form-label">Images (jpg,jpeg,png,webp | max:2MB)</label>
                                    @if ($data->hero_images)
                                        @foreach ($data->hero_images as $key => $img)
                                            <div class="mb-8 my-3  d-flex">
                                                <img src="{{ asset($img) }}" width="100">
                                                <input type="file" name="replace_images[{{ $key }}]"
                                                    class="form-control mt-2 mx-2">

                                                <input type="hidden" name="old_images[]" value="{{ $img }}">
                                            </div>
                                        @endforeach
                                    @endif

                                    <div class="mb-8 my-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" {{ $data->status == 'active' ? 'selected' : '' }}>
                                                Active
                                            </option>
                                            <option value="inactive" {{ $data->status == 'inactive' ? 'selected' : '' }}>
                                                Inactive
                                            </option>
                                        </select>
                                    </div>

                                    <div class="mb-8 my-3">
                                        <a onclick="history.back()" class="btn btn-secondary">Back</a>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>

                                {{-- <form action="{{ route('admin.home.hero.update', $data->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-8 my-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $data->hero_title }}" placeholder="navbar">
                                    </div>
                                    <div class="mb-8 my-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text" name="description" class="form-control"
                                            value="{{ $data->hero_description }}" placeholder="navbar">
                                    </div>
                                    <div class="mb-8 my-3">
                                        <label class="form-label">Images (jpg,jpeg,png,webp | max:2MB)</label>
                                        <input type="file" name="images[]" class="form-control" multiple>
                                    </div>

                                    <div class="mb-8 my-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" {{ $data->status == 'active' ? 'selected' : '' }}>
                                                Active
                                            </option>
                                            <option value="inactive" {{ $data->status == 'inactive' ? 'selected' : '' }}>
                                                Inactive
                                            </option>
                                        </select>
                                    </div>

                                    <div class="mb-8 my-3">
                                        <a onclick="history.back()" class="btn btn-secondary">Back</a>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form> --}}

                            </div>
                        </div>
                    </div>
                @elseif (!empty($data->logo || $data->head_btn))
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-12">Hero Section</h5>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('admin.home.update.Head', $data->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-8 my-3">
                                    <label for="logo" class="form-label">Logo (jpg,jpeg,png,webp | max:2MB) </label>
                                    <input type="file" name="logo" class="form-control" placeholder="Title">
                                    @if (!empty($data->logo))
                                        Current Logo :
                                        <img src="{{ asset('uploads/logo/' . $data->logo) }}" alt="Logo"
                                            style="height:80px; width:auto; padding:5px;">
                                    @else
                                        <p>No logo uploaded</p>
                                    @endif
                                </div>


                                <div class="mb-8 my-3">
                                    <label for="rename" class="form-label">Button Rename</label>
                                    <input type="text" name="rename" class="form-control"
                                        value="{{ $data->head_btn }}" placeholder="rename">
                                </div>

                                <div class="mb-8 my-3">
                                    <label>Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="active" {{ $data->status == 'active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="inactive" {{ $data->status == 'inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-8 my-3">
                                    <a onclick="history.back()" class="btn btn-secondary">Back</a>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>

                        </div>
                    </div>
                @endif

            </div>

        </div>
    @endsection
