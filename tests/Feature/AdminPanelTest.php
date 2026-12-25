<?php

namespace Tests\Feature;

use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_only_admin_can_open_the_panel(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::where('is_admin', true)->first())->get('/admin')->assertOk();
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $this->actingAs(User::where('is_admin', true)->first());
        $full = Category::has('products')->first();
        $empty = Category::create(['name' => 'صنف فارغ']);

        Livewire::test(ListCategories::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($full));
        $this->assertModelExists($full);

        Livewire::test(ListCategories::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($empty));
        $this->assertModelMissing($empty);
    }

    public function test_store_pages_open(): void
    {
        $this->get('/')->assertOk();
        $this->get('/category/1')->assertOk();
        $this->get('/product/1')->assertOk();
    }
}
