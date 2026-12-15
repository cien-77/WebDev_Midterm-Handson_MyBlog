@extends('layout')

@php
    $isEdit = $user->exists;
    // If validation failed, keep whatever status_id the user submitted (even null for "No status").
    $selectedStatusId = $errors->any() ? old('status_id') : $user->status_id;
@endphp

@section('title', $isEdit ? 'Edit user' : 'Add user')

@section('content')
    <div class="page-header">
        <h1>{{ $isEdit ? 'Edit user' : 'Add user' }}</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ $isEdit ? route('users.update', $user) : route('users.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="name">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="255"
                    value="{{ old('name', $user->name) }}"
                    class="@error('name') input-error @enderror"
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="255"
                    value="{{ old('email', $user->email) }}"
                    class="@error('email') input-error @enderror"
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status_id">Status</label>
                <select
                    id="status_id"
                    name="status_id"
                    class="@error('status_id') input-error @enderror"
                >
                    <option value="">No status</option>
                    @foreach ($statuses as $status)
                        <option
                            value="{{ $status->id }}"
                            @selected((string) $selectedStatusId === (string) $status->id)
                        >
                            {{ $status->name }}
                        </option>
                    @endforeach
                </select>
                @error('status_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <button type="submit">{{ $isEdit ? 'Save changes' : 'Save user' }}</button>
                <a href="{{ route('users.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
@endsection
