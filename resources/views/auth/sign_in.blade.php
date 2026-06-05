@extends('auth.index')

@section('authContent')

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

    <div class="card border-0 shadow-lg">
        <div class="card-body p-5">
            <div class="text-center">
                <div class="mx-auto mb-4 text-center auth-logo">
                    @php
                        $headlogo = \App\Models\TopHead::where('status', 'active')
                            ->where('logo', '!=', '')
                            ->latest()
                            ->first();
                    @endphp
                    <a href="{{ url('/') }}" class="logo-dark">
                        @if (!empty($headlogo->logo))
                            <img  src="{{ asset('uploads/logo/' . $headlogo->logo) }}"
                                alt="EducationJi Logo" height="30">
                        @else
                            <span>No Logo</span>
                        @endif
                    </a>

                    <a href="{{ url('/') }}" class="logo-light">
                        @if (!empty($headlogo->logo))
                            <img  src="{{ asset('uploads/logo/' . $headlogo->logo) }}"
                                alt="EducationJi Logo" height="30">
                        @else
                            <span>No Logo</span>
                        @endif
                    </a>
                </div>
                <h4 class="fw-bold text-dark mb-2">Welcome Back!</h4>
                <p class="text-muted">Sign in to your account to continue</p>
            </div>

            <form class="mt-4" action={{ route('login') }} method="POST">
                @csrf
                @method('POST')
                <div class="mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Enter your password">
                </div>

                <div class="d-grid">
                    <button class="btn btn-dark btn-lg fw-medium" type="submit">Sign In</button>
                </div>
            </form>
        </div>
    </div>
    {{-- <p class="text-center mt-4 text-white text-opacity-50">Don't have an account?
        <a href="{{ url('signup') }}" class="text-decoration-none text-white fw-bold">Sign Up</a>
    </p> --}}
@endsection
