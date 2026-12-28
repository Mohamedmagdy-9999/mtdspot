@extends('website.layout')

@section('title', 'Create account')

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>Create your account</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>Sign up</span>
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
            @if(session('message'))
                <div class="alert">{{ session('message') }}</div>
            @endif

            <form action="{{ route('create_account') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form__group">
                    <label class="form__label" for="name">Full name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required class="form__input @error('name') is-invalid @enderror">
                </div>
                <div class="form__group">
                    <label class="form__label" for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="form__input @error('email') is-invalid @enderror">
                </div>
                <div class="form__group">
                    <label class="form__label" for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required class="form__input @error('phone') is-invalid @enderror">
                </div>
                <div class="form__grid">
                    <div class="form__group">
                        <label class="form__label" for="password">Password</label>
                        <div class="password">
                            <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required class="form__input @error('password') is-invalid @enderror">
                            <button type="button" class="password__toggle" data-toggle-password aria-label="Show password"><i class="far fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="form__group">
                        <label class="form__label" for="password_confirmation">Confirm password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required class="form__input">
                    </div>
                </div>
                <div class="form__group">
                    <label class="form__label" for="image">Profile photo <small>(optional)</small></label>
                    <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp" class="form__input">
                </div>
                <div class="form__group">
                    <label class="form__check">
                        <input type="checkbox" name="terms" required {{ old('terms') ? 'checked' : '' }}>
                        I agree to the Terms &amp; Conditions
                    </label>
                </div>
                <button type="submit" class="btn btn--primary btn--block">Create account</button>
                <p class="auth__foot">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
            </form>
        </div>
    </div>
</main>
@endsection
