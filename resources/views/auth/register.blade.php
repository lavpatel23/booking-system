@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-center mt-5">
    <div class="border p-4 rounded" style="width: 400px;">
        <h3 class="text-center mb-3">Sign Up</h3>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group mb-3">
                <label for="firstNameInput">First Name</label>
                <input type="text" class="form-control" id="firstNameInput" name="first_name" required>
                @error('first_name')
                    <p class="text-danger">{{$message}}</p>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="lastNameInput">Last Name</label>
                <input type="text" class="form-control" id="lastNameInput" name="last_name" required>
                @error('last_name')
                    <p class="text-danger">{{$message}}</p>
                @enderror
            </div>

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

            <button type="submit" class="btn btn-primary w-100">Sign up</button>

            <p>Already have an account? <a href="{{route('login')}}">Login</a></p>
        </form>
    </div>
</div>

@endsection
