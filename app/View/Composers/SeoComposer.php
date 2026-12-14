<?php

namespace App\View\Composers;

use App\Models\Post;
use App\Models\SiteSetting;
use App\Services\Seo\CanonicalUrl;
use App\Services\Seo\SchemaBuilder;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Shares canonical URL, verification meta tokens and the JSON-LD
 * structured-data graph with every page rendered through
 * <x-site-layout>.
 */
class SeoComposer
{
    /**
     * Paths that must never be indexed even though they render publicly.
     */
    private const NOINDEX_ROUTES = [
        'newsletter.unsubscribe.form',
        'newsletter.unsubscribe.confirm',
        'legal.pdf',
        'dashboard.*',
    ];

    public function compose(View $view): void
    {
        $request = request();
        $schema = new SchemaBuilder;

        $path = $request->path() === '/' ? '/' : '/'.ltrim($request->path(), '/');
        $title = $view->getData()['title'] ?? null;
        $description = $view->getData()['description'] ?? null;

        $jsonLd = [$schema->organization(), $schema->website()];
        $jsonLd[] = $schema->webPage($title ?: 'ECPG GLOBAL — E-Commerce, Courier and Postal Gateway', $path, $description);

        if ($breadcrumbs = $schema->breadcrumbs($this->crumbs($request, $title))) {
            $jsonLd[] = $breadcrumbs;
        }

        if ($request->routeIs('insights.show')) {
            $post = $request->route('post');
            if ($post instanceof Post) {
                $jsonLd[] = $schema->article($post);
            }
        }

        $view->with('seoCanonical', CanonicalUrl::for($path));
        $view->with('seoJsonLd', $jsonLd);
        $view->with('seoNoindex', $request->routeIs(self::NOINDEX_ROUTES));
        $view->with('seoVerification', [
            'google' => SiteSetting::value('gsc.verification_token', ''),
            'bing' => SiteSetting::value('bing.verification_token', ''),
        ]);
    }

    /**
     * Breadcrumb trail for the current page: [name, path|null].
     *
     * @return array<int, array{0: string, 1: string|null}>
     */
    private function crumbs($request, ?string $title): array
    {
        $home = ['Home', '/'];
        $pageName = $title ? trim(Str::beforeLast($title, '|')) : null;

        if ($request->routeIs('insights.show')) {
            $post = $request->route('post');

            return [$home, ['News & Insights', '/insights'], [$post?->title ?? $pageName ?? 'Article', null]];
        }

        if ($request->routeIs('insights.index')) {
            return [$home, ['News & Insights', null]];
        }

        if ($request->routeIs('legal.index')) {
            return [$home, ['Legal & Policies', null]];
        }

        if ($request->routeIs('terms', 'privacy-policy', 'legal.*')) {
            return [$home, ['Legal & Policies', '/legal'], [$pageName ?? 'Policy', null]];
        }

        if ($request->routeIs('home')) {
            return [$home];
        }

        return [$home, [$pageName ?? ucfirst(trim($request->path(), '/')), null]];
    }
}
