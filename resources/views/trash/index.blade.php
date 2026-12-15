@extends('layout')

@section('title', 'Trash')

@section('content')
    <div class="page-header">
        <h1>Trash</h1>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <h2 style="font-size: 1.15rem; margin-bottom: 0.75rem;">Users</h2>
    <div class="table-wrap" style="margin-bottom: 2rem;">
        <table>
            <tbody>
                @forelse ($trashedUsers as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            <span style="color: #64748b; font-size: 0.875rem;">
                                · deleted {{ $user->deleted_at->diffForHumans() }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <form method="POST" action="{{ route('trash.users.restore', $user->id) }}" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-restore">Restore</button>
                                </form>

                                <button
                                    type="button"
                                    class="link-delete"
                                    data-action="{{ route('trash.users.force-delete', $user->id) }}"
                                    data-title="Delete user forever?"
                                    data-message="{{ $user->name }} will be permanently removed and cannot be undone. All of this user's blogs and comments will also be removed."
                                    data-confirm-text="Delete forever"
                                    onclick="openDeleteDialog(this.dataset)"
                                >
                                    Delete forever
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="color: #64748b;">No deleted users in Trash.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 style="font-size: 1.15rem; margin-bottom: 0.75rem;">Blogs</h2>
    <div class="table-wrap">
        <table>
            <tbody>
                @forelse ($trashedBlogs as $blog)
                    <tr>
                        <td>
                            <strong>{{ $blog->title }}</strong>
                            <span style="color: #64748b; font-size: 0.875rem;">
                                · by {{ $blog->user?->name ?? 'Unknown author' }}
                                · deleted {{ $blog->deleted_at->diffForHumans() }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                @if (Route::has('trash.blogs.restore'))
                                    <form method="POST" action="{{ route('trash.blogs.restore', $blog->id) }}" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="link-restore">Restore</button>
                                    </form>
                                @endif

                                @if (Route::has('trash.blogs.force-delete'))
                                    <button
                                        type="button"
                                        class="link-delete"
                                        data-action="{{ route('trash.blogs.force-delete', $blog->id) }}"
                                        data-title="Delete blog forever?"
                                        data-message="&quot;{{ $blog->title }}&quot; will be permanently removed and cannot be undone."
                                        data-confirm-text="Delete forever"
                                        onclick="openDeleteDialog(this.dataset)"
                                    >
                                        Delete forever
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="color: #64748b;">No deleted blogs in Trash.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
