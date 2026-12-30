@extends('layouts.app')

@section('title', 'Edit ' . $yogaClass->class_name . ' · Admin Panel')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Yoga Class</h1>
            <p class="page-subtitle">Update schedule and capacity details for <strong>{{ $yogaClass->class_name }}</strong>.</p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.classes.show', $yogaClass) }}" class="btn btn-secondary">View Class Roster</a>
            <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">&larr; Back to Admin Classes</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.classes.update', $yogaClass) }}">
                @csrf
                @method('PUT')

                @include('yoga_classes._form', ['yogaClass' => $yogaClass, 'styles' => $styles])

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px; padding-top:18px; border-top:1px solid var(--border);">
                    <a href="{{ route('admin.classes.show', $yogaClass) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection
