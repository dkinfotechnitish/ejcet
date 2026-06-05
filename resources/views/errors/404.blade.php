@extends('index')

@section('title', 'Page Not Found')

@section('content')

    <main class="fix">

        <div style="text-align: center; padding: 80px;">

            <h1 style="font-size: 100px; color: #ff4d4f; margin-top:150px;">404</h1>

            <h2>Oops! Page not found</h2>

            <p>The page you’re looking for doesn’t exist or has been moved.</p>

            <a href="{{ url('/') }}"
                style="display: inline-block; padding: 10px 30px; background-color: #0d5ef4;
                color: #fff; border-radius: 5px; text-decoration: none; box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;">
                Go Home
            </a>
        </div>

    </main>
@endsection
