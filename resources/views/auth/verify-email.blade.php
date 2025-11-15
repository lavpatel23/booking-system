@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center mt-5">
    <div class="border p-4" style="width: 450px;">
        <h4 class="text-center mb-3">Verify Your Email</h4>

        <p class="text-muted small">
            Thanks for signing up! Before getting started, please verify your email address by clicking on the link we sent to you.
            If you didn’t receive the email, click the button below to resend it.
        </p>

        {{-- Show status message --}}
        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success py-2">
                A new verification link has been sent to your email address.
            </div>
        @endif

        <div class="mt-4 d-flex justify-content-between align-items-center">

            {{-- Resend verification email --}}
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button class="btn btn-primary">
                    Resend Email
                </button>
            </form>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-decoration-none">
                    Log Out
                </button>
            </form>

        </div>
    </div>
</div>
@endsection
