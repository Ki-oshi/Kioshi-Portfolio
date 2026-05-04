@extends('layouts.admin')

@section('title', 'Profile')
@section('page-title', 'Profile')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Profile Information</h2>
    </div>

    <div class="card-body">
        @if($profile)
        <p><strong>Name:</strong> {{ $profile->full_name }}</p>
        <p><strong>Headline:</strong> {{ $profile->headline }}</p>
        @else
        <p>No profile found.</p>
        @endif
    </div>
</div>

@endsection