<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Status;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MergedFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_renders_trash_link_and_delete_modal_script(): void
    {
        $response = $this->get(route('users.index'));

        $response->assertOk();
        $response->assertSee(route('trash.index'), false);
        $response->assertSee('id="delete-modal"', false);
        $response->assertSee('window.openDeleteDialog', false);
    }

    public function test_users_crud_search_filter_pagination_and_trash_flow(): void
    {
        $active = Status::create(['name' => 'Active']);
        $inactive = Status::create(['name' => 'Inactive']);

        for ($i = 1; $i <= 11; $i++) {
            User::create([
                'name' => "Author {$i}",
                'email' => "author{$i}@example.com",
                'status_id' => $i === 1 ? $inactive->id : $active->id,
            ]);
        }

        // Pagination renders custom pagination component instead of unstyled Tailwind SVGs.
        $indexResponse = $this->get(route('users.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('class="custom-pagination"', false);

        // Search and status filter work.
        $filtered = $this->get(route('users.index', ['q' => 'author1@', 'status_id' => $inactive->id]));
        $filtered->assertOk();
        $filtered->assertSee('Author 1');
        $filtered->assertDontSee('Author 2');

        // Create, edit, update, and soft-delete a user.
        $this->post(route('users.store'), [
            'name' => 'New Writer',
            'email' => 'writer@example.com',
            'status_id' => $active->id,
        ])->assertRedirect(route('users.index'));

        $writer = User::where('email', 'writer@example.com')->firstOrFail();

        $this->get(route('users.edit', $writer))
            ->assertOk()
            ->assertSee('Edit user');

        $this->put(route('users.update', $writer), [
            'name' => 'Updated Writer',
            'email' => 'writer@example.com',
            'status_id' => '',
        ])->assertRedirect(route('users.index'));

        $this->assertNull($writer->fresh()->status_id);

        $this->delete(route('users.destroy', $writer))
            ->assertRedirect(route('users.index'));
        $this->assertSoftDeleted('users', ['id' => $writer->id]);

        // Duplicate email check catches trashed users too.
        $this->post(route('users.store'), [
            'name' => 'Duplicate',
            'email' => 'writer@example.com',
            'status_id' => $active->id,
        ])->assertSessionHasErrors('email');

        // Trash lists user, restore brings them back, forceDelete removes user + blogs.
        $this->get(route('trash.index'))
            ->assertOk()
            ->assertSee('Updated Writer');

        $this->patch(route('trash.users.restore', $writer->id))
            ->assertRedirect(route('trash.index'));
        $this->assertNotSoftDeleted('users', ['id' => $writer->id]);

        Blog::create([
            'user_id' => $writer->id,
            'title' => 'Writer Post',
            'description' => null,
            'body' => '<p>Body</p>',
        ]);

        $writer->delete();
        $this->delete(route('trash.users.force-delete', $writer->id))
            ->assertRedirect(route('trash.index'));

        $this->assertDatabaseMissing('users', ['id' => $writer->id]);
        $this->assertDatabaseMissing('blogs', ['user_id' => $writer->id]);
    }

    public function test_user_status_options_are_limited_and_badges_are_color_coded(): void
    {
        $active = Status::create(['name' => 'Active']);
        $inactive = Status::create(['name' => 'Inactive']);
        $other = Status::create(['name' => 'Pending']);

        User::create([
            'name' => 'Active User',
            'email' => 'active@example.com',
            'status_id' => $active->id,
        ]);
        User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@example.com',
            'status_id' => $inactive->id,
        ]);
        User::create([
            'name' => 'Unassigned User',
            'email' => 'unassigned@example.com',
        ]);

        $this->get(route('users.create'))
            ->assertOk()
            ->assertSee('Active')
            ->assertSee('Inactive')
            ->assertDontSee('Pending');

        $index = $this->get(route('users.index'))->assertOk();
        $index->assertSee('class="badge badge-active"', false)
            ->assertSee('class="badge badge-inactive"', false)
            ->assertSee('No status');
        $this->assertSame(2, substr_count($index->getContent(), 'class="badge badge-inactive"'));

        $this->post(route('users.store'), [
            'name' => 'Pending User',
            'email' => 'pending@example.com',
            'status_id' => $other->id,
        ])->assertSessionHasErrors('status_id');
    }

    public function test_blogs_title_search_nullable_description_tags_and_trash_flow(): void
    {
        $user = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $category = Category::create(['name' => 'Laravel', 'color' => '#dbeafe']);
        $tag = Tag::create(['name' => 'PHP']);

        // Store with null description and HTML containing double quotes.
        $storeResponse = $this->post(route('blogs.store'), [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Routing Deep Dive',
            'description' => '',
            'body' => '<p>Read <a href="https://example.com">docs</a></p>',
            'tags' => [$tag->id],
        ]);

        $blog = Blog::firstOrFail();
        $storeResponse->assertRedirect(route('blogs.show', $blog));
        $this->assertNull($blog->description);

        // Show page renders attached tags.
        $this->get(route('blogs.show', $blog))
            ->assertOk()
            ->assertSee('Routing Deep Dive')
            ->assertSee('#PHP');

        // Catalog search by title works (no literal \% bug).
        $this->get(route('blogs.index', ['q' => 'Deep Dive']))
            ->assertOk()
            ->assertSee('Routing Deep Dive');

        // Soft-deleted author remains selectable on edit and update succeeds.
        $user->delete();
        $this->get(route('blogs.edit', $blog))
            ->assertOk()
            ->assertSee('Alice (In Trash)');

        $this->put(route('blogs.update', $blog), [
            'user_id' => $user->id,
            'category_id' => '',
            'title' => 'Routing Updated',
            'description' => null,
            'body' => '<p>Updated body</p>',
            'tags' => [$tag->id],
        ])->assertRedirect(route('blogs.show', $blog));

        // Blog soft-delete, trash display with action buttons, restore, and force-delete.
        $this->delete(route('blogs.destroy', $blog))
            ->assertRedirect(route('blogs.index'));
        $this->assertSoftDeleted('blogs', ['id' => $blog->id]);

        $this->get(route('trash.index'))
            ->assertOk()
            ->assertSee('Routing Updated')
            ->assertSee(route('trash.blogs.restore', $blog->id), false)
            ->assertSee(route('trash.blogs.force-delete', $blog->id), false);

        $this->patch(route('trash.blogs.restore', $blog->id))
            ->assertRedirect(route('trash.index'));
        $this->assertNotSoftDeleted('blogs', ['id' => $blog->id]);

        $blog->delete();
        $this->delete(route('trash.blogs.force-delete', $blog->id))
            ->assertRedirect(route('trash.index'));

        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        $this->assertDatabaseMissing('blog_tag', ['blog_id' => $blog->id]);
    }
}
