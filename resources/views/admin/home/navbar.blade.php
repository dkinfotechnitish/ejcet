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
                        <h5 class="card-title mb-12">Header Info</h5>
                    </div>

                    <div class="card-body">
                        <div>
                            <form action="{{ route('admin.home.submitHeader') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="mb-8 my-3">
                                    <label for="logo" class="form-label">Logo (jpg,jpeg,png,webp | max:2MB) </label>
                                    <input type="file" name="logo" class="form-control" placeholder="Title">
                                </div>

                                <div class="mb-8 my-3">
                                    <label for="rename" class="form-label">Button Rename</label>
                                    <input type="text" name="rename" class="form-control" value="{{ old('rename') }}"
                                        placeholder="rename">
                                </div>


                                <div class="mb-8 my-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>


                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-12">Navigation Menu Info</h5>
                    </div>

                    <div class="card-body">
                        <div>
                            <form action="{{ route('admin.home.submitMenu') }}" method="POST">
                                @csrf

                                <div class="mb-8 my-3">
                                    <label for="navbar" class="form-label">Navbar Name</label>
                                    <input type="text" name="navbar" class="form-control" value="{{ old('navbar') }}"
                                        placeholder="navbar">
                                </div>

                                <div class="mb-8 my-3">
                                    <label for="order" class="form-label">Navbar Order</label>
                                    <input type="number" name="navbar_order" class="form-control"
                                        value="{{ old('navbar_order') }}" placeholder="rename">
                                </div>

                                <div class="mb-8 my-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>


                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-12">Hero Section</h5>
                    </div>

                    <div class="card-body">
                        <div>
                            <form action="{{ route('admin.home.submitHero') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-8 my-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                        placeholder="navbar">
                                </div>
                                <div class="mb-8 my-3">
                                    <label for="description" class="form-label">Description</label>
                                    <input type="text" name="description" class="form-control"
                                        value="{{ old('description') }}" placeholder="navbar">
                                </div>
                                <div class="mb-8 my-3">
                                    <label class="form-label">Images (jpg,jpeg,png,webp | max:2MB)</label>
                                    <input type="file" name="images[]" class="form-control" multiple>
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
    @endsection
