@extends('layouts.admin')

@section('title', 'Hero Section')
@section('page-title', 'Hero Section')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Hero Sections</h2>
        <a href="#" class="btn btn-primary">+ Add New</a>
    </div>

    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($heroes as $hero)
                <tr>
                    <td>{{ $hero->title }}</td>
                    <td>
                        <span class="status-badge {{ $hero->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $hero->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>{{ $hero->created_at }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">No hero sections found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection