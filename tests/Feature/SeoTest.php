<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Blog;
use App\Models\Department;
use App\Models\Organization;
use App\Models\Publication;
use App\Models\Report;
use App\Models\Resource;
use App\Models\Resource_Category;
use App\Models\Service;
use App\Models\Tag;
use App\Models\Team;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Organization::create([
            'name' => 'Sambhavya',
            'address' => 'Kathmandu',
            'phone' => '9800000000',
            'alt_phone' => '9800000001',
            'whatsapp_phone' => '9800000002',
            'email' => 'info@example.com',
            'facebook' => 'https://www.facebook.com',
            'instagram' => 'https://www.instagram.com/sambhavya',
        ]);
    }

    public function test_every_page_has_its_own_title_one_canonical_and_one_description(): void
    {
        $this->createContent();
        $titles = [];

        foreach ($this->sitemapUrls() as $url) {
            $page = $this->page($url);
            $this->assertStringStartsWith('<!doctype html>', strtolower(ltrim($this->get($url)->getContent())), $url);

            $titles[] = $page->evaluate('string(//title)');
            $this->assertSame(1, $page->query('//title[parent::head]')->length, $url);
            $this->assertSame(1, $page->query('//link[@rel="canonical"]')->length, $url);
            $this->assertSame(1, $page->query('//meta[@name="description"]')->length, $url);
            $this->assertSame(1, $page->query('//meta[@property="og:title"]')->length, $url);
            $this->assertNotSame('', $page->evaluate('string(//meta[@name="description"]/@content)'), $url);
        }

        $this->assertCount(20, $titles);
        $this->assertSame($titles, array_values(array_unique($titles)));
    }

    public function test_detail_page_uses_its_content_as_plain_text(): void
    {
        $service = Service::create([
            'title' => 'Couples & Family Therapy',
            'thumbnail' => 'storage/service.jpg',
            'description' => '<p>Support for couples &amp; families.</p><p>'.str_repeat('More detail. ', 30).'</p>',
        ]);

        $page = $this->page(route('web.service.show', $service->id));
        $description = $page->evaluate('string(//meta[@name="description"]/@content)');

        $this->assertStringStartsWith('Couples & Family Therapy | ', $page->evaluate('string(//title)'));
        $this->assertStringStartsWith('Support for couples & families. More detail.', $description);
        $this->assertLessThanOrEqual(158, mb_strlen($description));
        $this->assertSame(asset('storage/service.jpg'), $page->evaluate('string(//meta[@property="og:image"]/@content)'));
        $this->assertSame('Couples & Family Therapy', $page->evaluate('string(//h1)'));
    }

    public function test_clinic_details_are_published_as_structured_data(): void
    {
        $schema = json_decode($this->page(route('home.index'))->evaluate('string(//script[@type="application/ld+json"])'), true);

        $this->assertSame('MedicalClinic', $schema['@type']);
        $this->assertSame('9800000000', $schema['telephone']);
        $this->assertSame('Kathmandu', $schema['address']['streetAddress']);
        $this->assertSame(['https://www.instagram.com/sambhavya'], $schema['sameAs']);
    }

    public function test_search_and_questionnaire_pages_are_hidden_from_search_engines(): void
    {
        foreach ([route('web.search.index', ['q' => 'a']), route('web.funnel.index')] as $url) {
            $this->assertSame('noindex, follow', $this->page($url)->evaluate('string(//meta[@name="robots"]/@content)'));
        }

        $this->assertStringNotContainsString('noindex', $this->page(route('home.index'))->evaluate('string(//meta[@name="robots"]/@content)'));
    }

    #[DataProvider('missingPages')]
    public function test_missing_content_returns_not_found(string $path): void
    {
        $this->get($path)->assertNotFound();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function missingPages(): array
    {
        return [
            'service' => ['/service/999'],
            'blog' => ['/blog/missing'],
            'report' => ['/reports/missing'],
        ];
    }

    private function createContent(): void
    {
        $department = Department::create(['name' => 'Psychiatry']);
        Team::create(['department_id' => $department->id, 'name' => 'Asha Rai', 'image' => 'storage/asha.jpg']);
        Service::create(['title' => 'Counseling', 'thumbnail' => 'storage/a.jpg', 'description' => 'Text']);
        $tag = Tag::forceCreate(['name' => 'Wellbeing']);
        Blog::create(['title' => 'Sleeping well', 'slug' => 'sleeping-well', 'thumbnail' => 'storage/a.jpg', 'description' => 'Text', 'tag_id' => $tag->id]);
        $publication = Publication::create(['name' => 'Annual']);
        Report::create(['title' => 'Report 2026', 'slug' => 'report-2026', 'thumbnail' => 'storage/a.jpg', 'description' => 'Text', 'file' => 'storage/a.pdf', 'publication_id' => $publication->id]);
        $category = Resource_Category::create(['name' => 'Guides']);
        Resource::create(['title' => 'Stress guide', 'slug' => 'stress-guide', 'thumbnail' => 'storage/a.jpg', 'description' => 'Text', 'type' => 'resource', 'extra' => [], 'resource__category_id' => $category->id]);
        Album::create(['name' => 'Opening day']);
    }

    /**
     * @return list<string>
     */
    private function sitemapUrls(): array
    {
        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $urls = [];

        foreach (simplexml_load_string($response->getContent())->url as $url) {
            $urls[] = (string) $url->loc;
        }

        return $urls;
    }

    private function page(string $url): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="utf-8"?>'.$this->get($url)->assertOk()->getContent());

        return new DOMXPath($document);
    }
}
