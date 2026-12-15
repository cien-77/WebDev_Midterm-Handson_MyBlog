<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const USER_STATUSES = ['Active', 'Inactive'];

    /**
     * Display the paginated Users list with search (?q=) and status (?status_id=) filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::with('status')
            ->withCount('blogs')
            ->when($search !== '', function ($query) use ($search) {
                // Use LOWER() so partial matching on name or email is always case-insensitive.
                $pattern = '%' . mb_strtolower($search) . '%';
                $query->where(function ($subQuery) use ($pattern) {
                    $subQuery->whereRaw('LOWER(name) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$pattern]);
                });
            })
            ->when($request->filled('status_id'), fn ($query) => $query->where('status_id', $request->status_id))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statuses = $this->availableStatuses();

        return view('users.index', compact('users', 'statuses'));
    }

    /**
     * Show the shared Add/Edit form in "Add user" mode.
     */
    public function create(): View
    {
        $user = new User();
        $statuses = $this->availableStatuses();

        return view('users.form', compact('user', 'statuses'));
    }

    /**
     * Validate and save a new user, then redirect to /users.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User saved');
    }

    /**
     * Show the shared Add/Edit form in "Edit user" mode.
     */
    public function edit(User $user): View
    {
        $statuses = $this->availableStatuses();

        return view('users.form', compact('user', 'statuses'));
    }

    /**
     * Validate and update an existing user, ignoring the user's own email.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated');
    }

    /**
     * Soft-delete a user so they move to Trash and can be restored later.
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User moved to trash');
    }

    /**
     * Show soft-deleted users and (if Person B's Blog supports SoftDeletes) soft-deleted blogs.
     */
    public function trash(): View
    {
        $trashedUsers = User::onlyTrashed()
            ->latest('deleted_at')
            ->get();

        // Guard against missing Blog table/SoftDeletes while Person B's work is in progress.
        $blogSupportsSoftDeletes = class_exists(Blog::class)
            && Schema::hasTable('blogs')
            && Schema::hasColumn('blogs', 'deleted_at')
            && in_array(SoftDeletes::class, class_uses_recursive(Blog::class));

        $trashedBlogs = $blogSupportsSoftDeletes
            ? Blog::onlyTrashed()
                ->with(['user' => fn ($query) => $query->withTrashed()])
                ->latest('deleted_at')
                ->get()
            : collect();

        return view('trash.index', compact('trashedUsers', 'trashedBlogs'));
    }

    /**
     * Restore a soft-deleted user from Trash (404 if missing or not trashed).
     */
    public function restore(string|int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'User restored');
    }

    /**
     * Permanently delete a trashed user along with their blogs and comments.
     */
    public function forceDelete(string|int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($user) {
            // Remove comments authored by this user or attached to this user's blogs first
            // so foreign key constraints never block force-deletion.
            if (Schema::hasTable('comments')) {
                if (Schema::hasTable('blogs')) {
                    $blogIds = DB::table('blogs')
                        ->where('user_id', $user->id)
                        ->pluck('id');

                    if ($blogIds->isNotEmpty() && Schema::hasColumn('comments', 'blog_id')) {
                        DB::table('comments')->whereIn('blog_id', $blogIds)->delete();
                    }
                }

                if (Schema::hasColumn('comments', 'user_id')) {
                    DB::table('comments')->where('user_id', $user->id)->delete();
                }
            }

            // Permanently delete the user's blogs (including any soft-deleted ones).
            if (Schema::hasTable('blogs')) {
                DB::table('blogs')->where('user_id', $user->id)->delete();
            }

            $user->forceDelete();
        });

        return redirect()
            ->route('trash.index')
            ->with('success', 'User permanently deleted');
    }

    /**
     * Shared validation rules for adding and editing a user.
     *
     * Note on soft-deleted emails: the database has a UNIQUE index on users.email
     * across all rows (including trashed users) so restoring a trashed user never fails.
     * We enforce uniqueness across all rows and show a clear message if the email is in Trash.
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) use ($user) {
                    $query = User::withTrashed()->where('email', $value);

                    if ($user) {
                        $query->where('id', '!=', $user->id);
                    }

                    $existing = $query->first();

                    if ($existing) {
                        $fail($existing->trashed()
                            ? 'This email belongs to a user in Trash. Restore or permanently delete them first.'
                            : 'The email has already been taken.');
                    }
                },
            ],
            'status_id' => [
                'nullable',
                Rule::exists('statuses', 'id')->whereIn('name', self::USER_STATUSES),
            ],
        ]);

        // Ensure blank status always stores null.
        $validated['status_id'] = $validated['status_id'] ?? null;

        return $validated;
    }

    private function availableStatuses(): Collection
    {
        return Status::query()
            ->whereIn('name', self::USER_STATUSES)
            ->orderBy('name')
            ->get();
    }
}
