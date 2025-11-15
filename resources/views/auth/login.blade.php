@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-center mt-5">
    <div class="border p-4 rounded" style="width: 400px;">
        <h3 class="text-center mb-3">Login</h3>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group mb-3">
                <label for="emailInput">Email</label>
                <input type="email" class="form-control" id="emailInput" name="email" required>
                @error('email')
                    <p class="text-danger">{{$message}}</p>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="passwordInput">Password</label>
                <input type="password" class="form-control" id="passwordInput" name="password" required>
                @error('password')
                    <p class="text-danger">{{$message}}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>

            <p>Don't have an account? <a href="{{route('register')}}">Sign up</a></p>
        </form>
    </div>
</div>

@endsection

