@use('Illuminate\Support\Str')
@extends('layout')

@section('title', 'Users')

@section('content')
    <div class="page-header">
        <h1>Users</h1>
        <a href="{{ route('users.create') }}" class="btn-primary">Add user</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="filter-bar">
        <input
            type="text"
            name="q"
            class="search-input"
            placeholder="Search name or email"
            value="{{ request('q') }}"
        >

        <select name="status_id" class="status-select" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}" @selected((string) request('status_id') === (string) $status->id)>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filter</button>
        <a href="{{ route('users.index') }}" class="reset-link">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Blogs</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <x-status-badge :status="$user->status" />
                        </td>
                        <td>
                            <span class="badge badge-posts">
                                {{ $user->blogs_count }} {{ Str::plural('post', $user->blogs_count) }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('users.edit', $user) }}" class="link-edit">Edit</a>
                                <button
                                    type="button"
                                    class="link-delete"
                                    data-action="{{ route('users.destroy', $user) }}"
                                    data-title="Delete user?"
                                    data-message="{{ $user->name }} will be moved to Trash. You can still restore this user later."
                                    data-confirm-text="Delete"
                                    onclick="openDeleteDialog(this.dataset)"
                                >
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->total() > 0)
        <div class="pagination-wrap">
            <span>
                {{ $users->total() }} {{ Str::plural('user', $users->total()) }}
                @if (request('status_id'))
                    @php
                        $selectedStatus = $statuses->firstWhere('id', (int) request('status_id'));
                    @endphp
                    @if ($selectedStatus)
                        , status: {{ $selectedStatus->name }}
                    @endif
                @endif
            </span>

            <div>
                <x-pagination :paginator="$users" />
            </div>
        </div>
    @endif
@endsection
