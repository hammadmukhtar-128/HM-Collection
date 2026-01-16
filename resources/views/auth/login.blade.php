@extends('layouts.app')

@section('title', 'Login - HM Collection')

@section('content')
<div style="max-width: 450px; margin: 3rem auto;">
    <div class="card">
        <h1 style="text-align: center; color: #667eea; margin-bottom: 2rem; font-size: 2rem;">Login</h1>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control @error('email') error-border @enderror" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control @error('password') error-border @enderror" 
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin: 0;">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">
                Login
            </button>

            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e0e0e0;">
                <p style="color: #666;">Don't have an account? 
                    <a href="{{ route('register') }}" style="color: #667eea; text-decoration: none; font-weight: 500;">Create new account</a>
                </p>
            </div>
        </form>
    </div>
</div>

<style>
    .error-border {
        border-color: #e74c3c !important;
    }
</style>
@endsection
