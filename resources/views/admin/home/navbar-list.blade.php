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

            <div class="container py-4">

                <a href="{{ route('admin.home.navbar') }}" class="btn btn-light btn-lg my-4">Head section</a>

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>Lists</span>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>logo</th>
                                    <th>button name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($head as $key => $head)
                                    <tr>
                                        <td>
                                            @if ($head->logo)
                                                <img src="{{ asset('uploads/logo/' . $head->logo) }}" width="80"
                                                    height="50">
                                            @endif
                                        </td>
                                        <td>{{ $head->head_btn }}</td>
                                        <td>
                                            @if ($head->status == 'active')
                                                <span class="text-success">Active</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex">
                                            <a href="{{ route('admin.home.menu.edit', $head->id) }}"
                                                class="text-primary px-1" title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.home.header.delete', $head->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this section?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                    title="Delete">
                                                    <i class="fa fa-trash fa-2x"></i>
                                                </button>
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No Navigation Menu Found!</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>Navigation Menu Lists</span>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Menu Name</th>
                                    <th>Menu Order</th>
                                    <th>status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($top as $key => $top)
                                    <tr>
                                        <td>{{ $top->navbar }}</td>
                                        <td>{{ $top->navbar_order }}</td>
                                        <td>
                                            @if ($top->status == 'active')
                                                <span class="text-success">Active</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex">
                                            <a href="{{ route('admin.home.menu.edit', $top->id) }}"
                                                class="text-primary px-1" title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.home.menu.delete', $top->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this menu?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                    title="Delete">
                                                    <i class="fa fa-trash fa-2x"></i>
                                                </button>
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No Navigation Menu Found!</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>Hero Section Lists</span>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>title</th>
                                    <th>Description</th>
                                    <th>Images</th>
                                    <th>status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($hero as  $item)
                                    <tr>
                                        <td>{{ $item->hero_title }}</td>
                                        <td>{{ $item->hero_description }}</td>
                                        <td>
                                            @if (!empty($item->hero_images))
                                                @foreach ($item->hero_images as $img)
                                                    <img src="{{ asset($img) }}" width="60"
                                                        style="margin-right:5px;">
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status == 'active')
                                                <span class="text-success">{{$item->status}}</span>
                                            @else
                                                <span class="text-danger">{{$item->status}}</span>
                                            @endif
                                        </td>

                                        <td class="d-flex">
                                            <a href="{{ route('admin.home.hero.edit', $item->id) }}"
                                                class="text-primary px-1" title="Edit">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </a>

                                            <form action="{{ route('admin.home.hero.delete', $item->id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this hero?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm p-0 border-0 bg-transparent text-danger"
                                                    title="Delete">
                                                    <i class="fa fa-trash fa-2x"></i>
                                                </button>
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No Hero Scetion Found!</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
        </div>
    @endsection
