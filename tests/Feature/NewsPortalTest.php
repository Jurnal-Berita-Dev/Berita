<?php

namespace Tests\Feature;

use App\Models\Ad;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\NewsPortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(NewsPortalSeeder::class);
    }

    public function test_homepage_renders_headlines_latest_news_categories_and_ad_slots(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Warta Nusantara');
        $response->assertSee('Berita Utama');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Terpopuler');
        $response->assertSee('Pasang Iklan Header 728x90');
    }

    public function test_post_detail_page_renders_article_in_article_ad_and_increments_views(): void
    {
        $post = Post::query()->published()->firstOrFail();
        $initialViews = $post->views_count;

        $response = $this->get(route('posts.show', $post->slug));

        $response->assertOk();
        $response->assertSee($post->title);
        $response->assertSee('Berita Terkait');
        $response->assertSee('Slot Iklan Tengah Artikel');

        $this->assertSame($initialViews + 1, $post->fresh()->views_count);

        // Second request in same session should not double count
        $this->get(route('posts.show', $post->slug))->assertOk();
        $this->assertSame($initialViews + 1, $post->fresh()->views_count);
    }

    public function test_draft_post_returns_404_on_public_route(): void
    {
        $category = Category::query()->firstOrFail();
        $author = User::query()->firstOrFail();

        $draft = Post::query()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'Berita Draft Rahasia',
            'slug' => 'berita-draft-rahasia',
            'content' => '<p>Konten draft</p>',
            'status' => Post::STATUS_DRAFT,
        ]);

        $this->get(route('posts.show', $draft->slug))->assertNotFound();
    }

    public function test_category_tag_page_and_search_routes_work(): void
    {
        $category = Category::query()->where('slug', 'daerah')->firstOrFail();
        $this->get(route('categories.show', $category->slug))
            ->assertOk()
            ->assertSee($category->name);

        $this->get(route('tags.show', 'sragen'))
            ->assertOk()
            ->assertSee('#Sragen');

        $page = Page::query()->where('slug', 'pedoman-media-siber')->firstOrFail();
        $this->get(route('pages.show', $page->slug))
            ->assertOk()
            ->assertSee('Pedoman Pemberitaan Media Siber');

        $this->get(route('search.index', ['q' => 'UMKM']))
            ->assertOk()
            ->assertSee('UMKM');

        $this->getJson(route('search.suggest', ['q' => 'UMKM']))
            ->assertOk()
            ->assertJsonStructure(['items' => [['title', 'url', 'category', 'published_at']]]);
    }

    public function test_ad_click_increments_counter_and_redirects(): void
    {
        $ad = Ad::query()->active()->firstOrFail();
        $initialClicks = $ad->clicks_count;

        $response = $this->get(route('ads.click', $ad));

        $response->assertRedirect();
        $this->assertSame($initialClicks + 1, $ad->fresh()->clicks_count);
    }

    public function test_sitemap_xml_returns_valid_xml(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee(route('home'), false);
    }
}
