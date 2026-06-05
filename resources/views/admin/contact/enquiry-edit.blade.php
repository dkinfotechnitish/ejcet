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
                <div class="card p-3">
                    <div class="card-header">
                        <h5 class="card-title mb-12">Students Questions </h5>
                    </div>

                    <form action="{{ route('admin.enquiry.update', $enquiry->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <input type="text" name="name" value="{{ old('name', $enquiry->name) }}" class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="mb-3">
                            <input type="text" name="mobile" value="{{ old('mobile', $enquiry->mobile) }}" class="form-control"  placeholder="Mobile Number" required>
                        </div>

                        <div class="mb-3">
                            <input type="email" name="email" value="{{ old('email', $enquiry->email) }}" class="form-control"  placeholder="Email Address">
                        </div>

                        <div class="mb-3">
                            <input type="text" name="subject" value="{{ old('subject', $enquiry->subject) }}" class="form-control" placeholder="Subject">
                        </div>

                        <div class="mb-3">
                            <textarea name="message" rows="4" class="form-control" placeholder="Your Message" required>{{ old('message', $enquiry->message) }}</textarea>
                        </div>

                        <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="rejected" {{ $enquiry->status == 'rejected' ? 'selected' : '' }}>Rejected
                                    </option>
                                    <option value="pending" {{ $enquiry->status == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="resolved" {{ $enquiry->status == 'resolved' ? 'selected' : '' }}>Resolved
                                    </option>
                                </select>
                            </div>

                             <a onclick="history.back()" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-submit text-white w-25 rounded-4 btn-warning">
                                Submit Enquiry
                            </button>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection
