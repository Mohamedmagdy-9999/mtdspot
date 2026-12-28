@extends('website.layout')

@section('title', 'Log in')

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>Welcome back</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>Log in</span>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="auth">
            @if($errors->any())
                <div class="alert alert--danger">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert--danger">{{ session('error') }}</div>
            @endif
            @if(session('message'))
                <div class="alert">{{ session('message') }}</div>
            @endif

            <form action="{{ route('postLogin') }}" method="POST">
                @csrf
                <div class="form__group">
                    <label class="form__label" for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="form__input @error('email') is-invalid @enderror">
                </div>
                <div class="form__group">
                    <label class="form__label" for="password">Password</label>
                    <div class="password">
                        <input type="password" id="password" name="password" autocomplete="current-password" required class="form__input @error('password') is-invalid @enderror">
                        <button type="button" class="password__toggle" data-toggle-password aria-label="Show password"><i class="far fa-eye"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn btn--primary btn--block">Log in</button>
                <p class="auth__foot">New to Vibe Vamp? <a href="{{ route('register') }}">Create an account</a></p>
            </form>
        </div>
    </div>
</main>
@endsection
