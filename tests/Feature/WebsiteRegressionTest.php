<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Setting;
use App\Models\TeamCategory;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_hidden_category_cannot_be_deleted_until_its_members_are_moved(): void
    {
        $category = TeamCategory::create(['name' => 'Private Team', 'slug' => 'private-team', 'is_visible' => false]);
        $member = Employee::create(['name' => 'Private Test Member', 'role' => 'Engineer', 'team_category_id' => $category->id]);
        $this->actingAs(User::factory()->create());

        $this->delete(route('admin.team-categories.destroy', $category))->assertSessionHasErrors('category');
        $this->assertDatabaseHas('employees', ['id' => $member->id, 'team_category_id' => $category->id]);
        $this->get('/')->assertOk()->assertDontSee($member->name);
        $this->get('/team')->assertOk()->assertDontSee($member->name);

        $member->update(['team_category_id' => null]);
        $this->delete(route('admin.team-categories.destroy', $category))->assertSessionHasNoErrors();
        $this->assertModelMissing($category);
    }

    public function test_the_database_rejects_deleting_a_category_with_members(): void
    {
        $category = TeamCategory::create(['name' => 'Private Team', 'slug' => 'private-team', 'is_visible' => false]);
        Employee::create(['name' => 'Test Member', 'role' => 'Engineer', 'team_category_id' => $category->id]);

        $this->expectException(QueryException::class);
        $category->delete();
    }

    public function test_blank_sort_orders_save_and_employee_edits_keep_the_category_filter(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('admin.projects.store'), ['title' => 'New Project', 'type' => 'software', 'sort_order' => ''])
            ->assertRedirect(route('admin.projects.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('projects', ['title' => 'New Project', 'sort_order' => 0]);

        $category = TeamCategory::create(['name' => 'Engineers', 'slug' => 'engineers']);
        $filter = ['category' => $category->id];
        $index = route('admin.employees.index', $filter);
        $member = ['name' => 'New Member', 'role' => 'Engineer', 'team_category_id' => $category->id, 'sort_order' => ''];
        $this->post(route('admin.employees.store', $filter), $member)->assertRedirect($index)->assertSessionHasNoErrors();
        $employee = Employee::whereName($member['name'])->firstOrFail();
        $this->assertEquals(0, $employee->sort_order);

        $edit = route('admin.employees.edit', ['employee' => $employee, ...$filter]);
        $update = route('admin.employees.update', ['employee' => $employee, ...$filter]);
        $this->get($edit)->assertOk()->assertSee($update)->assertSee($index);
        $this->put($update, [...$member, 'role' => 'Lead'])->assertRedirect($index)->assertSessionHasNoErrors();
    }

    public function test_project_image_replacement_and_failed_saves_keep_the_right_file(): void
    {
        $disk = Storage::fake('public');
        $disk->put('projects/current.png', 'current image');
        $project = Project::create(['title' => 'Project', 'type' => 'software', 'image_path' => 'projects/current.png']);
        $url = route('admin.projects.update', $project);
        $data = ['title' => $project->title, 'type' => $project->type];
        $this->actingAs(User::factory()->create());

        $unavailableDisk = $this->createMock(FilesystemAdapter::class);
        $unavailableDisk->expects($this->once())->method('putFileAs')->willReturn(false);
        Storage::set('public', $unavailableDisk);
        try {
            $this->put($url, [...$data, 'image' => UploadedFile::fake()->image('replacement.png')])
                ->assertSessionHasErrors('image');
        } finally {
            Storage::set('public', $disk);
        }
        $disk->assertExists('projects/current.png');
        $this->assertSame('projects/current.png', $project->refresh()->image_path);

        DB::statement("CREATE TEMP TRIGGER fail_project_update BEFORE UPDATE ON projects BEGIN SELECT RAISE(ABORT, 'Test database failure'); END");
        try {
            $this->withoutExceptionHandling();
            $this->put($url, [...$data, 'image' => UploadedFile::fake()->image('replacement.png')]);
            $this->fail('The database update should fail.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('Test database failure', $exception->getMessage());
        } finally {
            DB::statement('DROP TRIGGER fail_project_update');
        }
        $this->assertSame(['projects/current.png'], $disk->allFiles('projects'));
        $this->assertSame('projects/current.png', $project->refresh()->image_path);

        $this->put($url, [...$data, 'image' => UploadedFile::fake()->image('replacement.png')])
            ->assertRedirect(route('admin.projects.index'))->assertSessionHasNoErrors();
        $disk->assertExists($project->refresh()->image_path);
        $disk->assertMissing('projects/current.png');
    }

    public function test_contact_returns_an_explicit_success_and_supports_validation_and_token_refresh(): void
    {
        $data = ['name' => 'Test Visitor', 'email' => 'visitor@example.test', 'message' => 'Example message'];
        $this->post('/contact', [...$data, 'email' => 'invalid'])
            ->assertRedirect(route('home').'#contact-form')->assertSessionHasErrors('email');
        $this->get('/')->assertOk()->assertSee('aria-describedby="c-email-error"', false);
        $this->postJson('/contact', [...$data, 'message' => ''])
            ->assertUnprocessable()->assertJsonValidationErrors('message');
        $this->postJson('/contact', $data)->assertOk()->assertJsonPath('sent', true);
        $this->assertDatabaseHas('contact_messages', $data);
        $this->getJson(route('contact.token'))->assertOk()->assertJsonStructure(['token'])
            ->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_removing_a_settings_background_updates_the_public_settings_cache(): void
    {
        $disk = Storage::fake('public');
        $disk->put('settings/current.png', 'current image');
        $setting = Setting::create(['bg_mode' => 'upload', 'bg_image_path' => 'settings/current.png']);
        $this->assertSame('upload', Setting::cached()->bg_mode);

        $url = route('admin.settings.update');
        $this->actingAs(User::factory()->create())->put($url, [
            ...Setting::DEFAULTS,
            'bg_mode' => 'upload',
            'remove_bg' => '1',
            'theme_a' => Setting::DEFAULT_THEME['a'],
            'theme_b' => Setting::DEFAULT_THEME['b'],
            'font_body' => Setting::DEFAULT_FONTS['body'],
            'font_heading' => Setting::DEFAULT_FONTS['heading'],
            'hero_text' => 'auto',
            'header_design' => 'classic',
        ])->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

        $this->assertNull($setting->refresh()->bg_image_path);
        $this->assertSame('demo', Setting::cached()->bg_mode);
        $disk->assertMissing('settings/current.png');
    }
}
