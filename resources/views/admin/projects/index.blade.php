@extends('layouts.admin')

@section('title', 'Projects')
@section('page-title', 'Projects')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Projects</h2>
        <a href="#" class="btn btn-primary">+ Add Project</a>
    </div>

    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Tech Stack</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td>{{ $project->title }}</td>
                    <td>
                        <span class="status-badge {{ $project->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </td>
                    <td>{{ $project->tech_stack }}</td>
                    <td>{{ $project->created_at }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">No projects found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection