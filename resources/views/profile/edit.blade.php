@extends('layouts.app')

@section('title', 'Edit Profile - HM Collection')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <h1 style="text-align: center; color: #667eea; margin-bottom: 2rem; font-size: 2rem;">Edit Profile</h1>
        
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control @error('name') error-border @enderror" 
                    value="{{ old('name', $user->name) }}" 
                    required 
                    autofocus
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control @error('email') error-border @enderror" 
                    value="{{ old('email', $user->email) }}" 
                    required
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">New Password (Leave blank to keep current password)</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control @error('password') error-border @enderror"
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
                <small style="color: #666; font-size: 0.875rem;">Password must be at least 6 characters</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm New Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    class="form-control"
                >
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Update Profile
                </button>
                <a href="{{ route('profile.show') }}" class="btn btn-outline" style="flex: 1; text-align: center;">
                    Cancel
                </a>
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
