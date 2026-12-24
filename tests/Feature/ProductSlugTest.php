<?php

namespace Tests\Feature;

use App\Models\Hero;
use App\Models\Bio;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_and_update_generate_slug_when_it_is_empty(): void
    {
        $this->actingAs(User::factory()->create([
            'username' => 'product-admin',
            'is_admin' => true,
        ]));

        $this->postJson(route('products.store'), [
            'name' => 'V-KOOL 40',
        ])->assertOk()->assertJson(['success' => true]);

        $product = Product::where('name', 'V-KOOL 40')->firstOrFail();
        $this->assertSame('v-kool-40', $product->slug);

        $this->putJson(route('products.update', $product), [
            'name' => 'V-KOOL 40 Premium',
            'slug' => 'custom-film-url',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'slug' => 'custom-film-url',
        ]);

        $this->putJson(route('products.update', $product), [
            'name' => 'V-KOOL 40 Premium',
            'slug' => '',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'slug' => 'v-kool-40-premium',
        ]);
    }

    public function test_detail_product_route_resolves_by_slug_not_id(): void
    {
        Bio::create([
            'title' => 'Test',
            'brand_name' => 'Test',
        ]);

        Hero::create([
            'title' => 'Produk',
            'image' => 'heroes/test.jpg',
        ]);

        $product = Product::create(['name' => 'Slug Target']);

        $this->get(route('detail-produk', $product->slug))->assertOk();
        $this->get(route('detail-produk', $product->id))->assertNotFound();
    }
}
