@extends('layouts.app')

@section('title', 'Register - HM Collection')

@section('content')
<div style="max-width: 450px; margin: 3rem auto;">
    <div class="card">
        <h1 style="text-align: center; color: #667eea; margin-bottom: 2rem; font-size: 2rem;">Create New Account</h1>
        
        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control @error('name') error-border @enderror" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
                <div class="error" id="nameError" style="display: none;"></div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control @error('email') error-border @enderror" 
                    value="{{ old('email') }}" 
                    required
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
                <div class="error" id="emailError" style="display: none;"></div>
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
                <div class="error" id="passwordError" style="display: none;"></div>
                <small style="color: #666; font-size: 0.875rem;">Password must be at least 6 characters</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    class="form-control" 
                    required
                >
                <div class="error" id="passwordConfirmationError" style="display: none;"></div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">
                Register
            </button>

            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e0e0e0;">
                <p style="color: #666;">Already have an account? 
                    <a href="{{ route('login') }}" style="color: #667eea; text-decoration: none; font-weight: 500;">Login</a>
                </p>
            </div>
        </form>
    </div>
</div>

@section('scripts')
@endsection

@push('scripts')
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Clear previous errors
    document.querySelectorAll('.error').forEach(el => {
        if (el.id) el.style.display = 'none';
    });
    
    let isValid = true;
    
    // Name validation
    const name = document.getElementById('name').value.trim();
    if (name === '') {
        document.getElementById('nameError').textContent = 'Name is required';
        document.getElementById('nameError').style.display = 'block';
        isValid = false;
    }
    
    // Email validation
    const email = document.getElementById('email').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === '') {
        document.getElementById('emailError').textContent = 'Email is required';
        document.getElementById('emailError').style.display = 'block';
        isValid = false;
    } else if (!emailRegex.test(email)) {
        document.getElementById('emailError').textContent = 'Please enter a valid email address';
        document.getElementById('emailError').style.display = 'block';
        isValid = false;
    }
    
    // Password validation
    const password = document.getElementById('password').value;
    if (password === '') {
        document.getElementById('passwordError').textContent = 'Password is required';
        document.getElementById('passwordError').style.display = 'block';
        isValid = false;
    } else if (password.length < 6) {
        document.getElementById('passwordError').textContent = 'Password must be at least 6 characters';
        document.getElementById('passwordError').style.display = 'block';
        isValid = false;
    }
    
    // Password confirmation validation
    const passwordConfirmation = document.getElementById('password_confirmation').value;
    if (passwordConfirmation === '') {
        document.getElementById('passwordConfirmationError').textContent = 'Please confirm your password';
        document.getElementById('passwordConfirmationError').style.display = 'block';
        isValid = false;
    } else if (password !== passwordConfirmation) {
        document.getElementById('passwordConfirmationError').textContent = 'Passwords do not match';
        document.getElementById('passwordConfirmationError').style.display = 'block';
        isValid = false;
    }
    
    if (isValid) {
        this.submit();
    }
});

// Real-time validation
document.getElementById('email').addEventListener('blur', function() {
    const email = this.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email && !emailRegex.test(email)) {
        document.getElementById('emailError').textContent = 'Please enter a valid email address';
        document.getElementById('emailError').style.display = 'block';
    } else {
        document.getElementById('emailError').style.display = 'none';
    }
});

document.getElementById('password_confirmation').addEventListener('blur', function() {
    const password = document.getElementById('password').value;
    const passwordConfirmation = this.value;
    if (passwordConfirmation && password !== passwordConfirmation) {
        document.getElementById('passwordConfirmationError').textContent = 'Passwords do not match';
        document.getElementById('passwordConfirmationError').style.display = 'block';
    } else {
        document.getElementById('passwordConfirmationError').style.display = 'none';
    }
});
</script>
@endpush

<style>
    .error-border {
        border-color: #e74c3c !important;
    }
</style>
@endsection
