@extends('layouts.admin')

@section('title', 'Site Settings')
@section('page-title', 'Site Settings')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Site Settings</h2>
    </div>

    <div class="card-body">

        @if($settings)
        <p><strong>Site Name:</strong> {{ $settings->site_name }}</p>
        <p><strong>Primary Color:</strong> {{ $settings->primary_color }}</p>
        <p><strong>Secondary Color:</strong> {{ $settings->secondary_color }}</p>
        <p><strong>Accent Color:</strong> {{ $settings->accent_color }}</p>
        <p><strong>Footer:</strong> {{ $settings->footer_text }}</p>
        @else
        <p>No settings found.</p>
        @endif

    </div>
</div>

@endsection