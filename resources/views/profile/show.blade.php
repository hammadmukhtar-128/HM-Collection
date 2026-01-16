@extends('layouts.app')

@section('title', 'Profile - HM Collection')

@section('content')
<div style="max-width: 700px; margin: 0 auto;">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="color: #667eea; font-size: 2rem;">My Profile</h1>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
        </div>
        
        <div style="background: #f8f9fa; padding: 2rem; border-radius: 0.5rem;">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: #666; font-weight: 500; margin-bottom: 0.5rem;">Full Name</label>
                <div style="font-size: 1.1rem; color: #333;">{{ $user->name }}</div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: #666; font-weight: 500; margin-bottom: 0.5rem;">Email Address</label>
                <div style="font-size: 1.1rem; color: #333;">{{ $user->email }}</div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: #666; font-weight: 500; margin-bottom: 0.5rem;">Member Since</label>
                <div style="font-size: 1.1rem; color: #333;">{{ $user->created_at->format('F Y') }}</div>
            </div>
        </div>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="{{ route('dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
