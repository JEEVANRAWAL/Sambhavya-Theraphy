<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Blog;
use App\Models\Department;
use App\Models\Publication;
use App\Models\Report;
use App\Models\Resource;
use App\Models\Resource_Category;
use App\Models\Service;
use App\Models\Team;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    private const STATIC_ROUTES = [
        'home.index',
        'web.about.index',
        'web.service.index',
        'web.department.index',
        'web.blog.index',
        'web.publication.index',
        'web.resourceCategory.index',
        'web.gallery.index',
        'web.video.index',
        'web.contact.index',
        'web.funnel.types',
    ];

    /** Route name => [model, column used in the URL]. */
    private const MODEL_ROUTES = [
        'web.service.show' => [Service::class, 'id'],
        'web.department.teams' => [Department::class, 'id'],
        'web.team.show' => [Team::class, 'id'],
        'web.blog.details' => [Blog::class, 'slug'],
        'web.publication.reports' => [Publication::class, 'id'],
        'web.report.show' => [Report::class, 'slug'],
        'web.resourceCategory.resources' => [Resource_Category::class, 'id'],
        'web.resource.show' => [Resource::class, 'slug'],
        'web.gallery.album.show' => [Album::class, 'id'],
    ];

    public function index(): Response
    {
        $urls = collect(self::STATIC_ROUTES)->map(fn (string $name): array => ['loc' => route($name), 'lastmod' => null]);

        foreach (self::MODEL_ROUTES as $name => [$model, $column]) {
            $rows = $model::query()->whereNotNull($column)->where($column, '!=', '')->orderBy('id')->toBase()->get([$column, 'updated_at']);

            foreach ($rows as $row) {
                $urls->push([
                    'loc' => route($name, $row->{$column}),
                    'lastmod' => $row->updated_at ? substr($row->updated_at, 0, 10) : null,
                ]);
            }
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
