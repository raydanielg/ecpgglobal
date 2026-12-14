<?php

namespace App\Services\Seo;

use App\Models\Post;
use App\Models\SiteSetting;

/**
 * Builds JSON-LD structured data from verified site settings only.
 * Nothing here is fabricated — unset values are simply omitted.
 */
class SchemaBuilder
{
    /**
     * Organization node — the corporate identity graph.
     */
    public function organization(): array
    {
        $org = [
            '@type' => 'Organization',
            '@id' => CanonicalUrl::base().'/#organization',
            'name' => 'ECPG GLOBAL',
            'alternateName' => [
                'E-Commerce, Courier and Postal Gateway',
                'ECPG Global Trade Gateway',
                'ECPG GLOBAL Tanzania',
            ],
            'url' => CanonicalUrl::base().'/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => CanonicalUrl::for('/brand/logo.png'),
            ],
            'description' => SiteSetting::value(
                'footer.description',
                'ECPG GLOBAL is a developing strategic trade infrastructure initiative combining physical gateway development, digital technology and international logistics connectivity to support the evolution of cross-border commerce.'
            ),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Dar es Salaam',
                'addressCountry' => 'TZ',
            ],
        ];

        $sameAs = array_values(array_filter([
            SiteSetting::value('social.facebook'),
            SiteSetting::value('social.instagram'),
            SiteSetting::value('social.tiktok'),
            SiteSetting::value('social.linkedin'),
            SiteSetting::value('social.x'),
        ]));
        if ($sameAs) {
            $org['sameAs'] = $sameAs;
        }

        if ($email = SiteSetting::value('contact.email')) {
            $org['contactPoint'] = [[
                '@type' => 'ContactPoint',
                'contactType' => 'corporate enquiries',
                'email' => $email,
            ]];
        }

        // Approved parent/initiative relationship:
        // ECPG GLOBAL → initiative of Xerin Logistics Limited → within Xerin Group Limited.
        $xerinGroupUrl = SiteSetting::value('corporate.xerin_group_url');
        $org['parentOrganization'] = [
            '@type' => 'Organization',
            'name' => 'Xerin Logistics Limited',
            'parentOrganization' => array_filter([
                '@type' => 'Organization',
                'name' => 'Xerin Group Limited',
                'url' => $xerinGroupUrl ?: null,
            ]),
        ];

        return $org;
    }

    /**
     * WebSite node referencing the Organization.
     */
    public function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => CanonicalUrl::base().'/#website',
            'name' => 'ECPG GLOBAL',
            'url' => CanonicalUrl::base().'/',
            'publisher' => ['@id' => CanonicalUrl::base().'/#organization'],
        ];
    }

    /**
     * WebPage node for a given page.
     */
    public function webPage(string $title, string $path, ?string $description = null): array
    {
        return array_filter([
            '@type' => 'WebPage',
            '@id' => CanonicalUrl::for($path).'#webpage',
            'url' => CanonicalUrl::for($path),
            'name' => $title,
            'description' => $description,
            'isPartOf' => ['@id' => CanonicalUrl::base().'/#website'],
            'about' => ['@id' => CanonicalUrl::base().'/#organization'],
        ]);
    }

    /**
     * Article node for a published insight post.
     */
    public function article(Post $post): array
    {
        $org = CanonicalUrl::base().'/#organization';

        return array_filter([
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'url' => CanonicalUrl::for('/insights/'.$post->slug),
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'author' => ['@id' => $org],
            'publisher' => ['@id' => $org],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => CanonicalUrl::for('/insights/'.$post->slug),
            ],
        ]);
    }

    /**
     * BreadcrumbList for a path like /legal or /insights/{slug}.
     *
     * @param  array<int, array{0: string, 1: string|null}>  $crumbs  [name, path|null]
     */
    public function breadcrumbs(array $crumbs): ?array
    {
        if (count($crumbs) < 2) {
            return null;
        }

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn ($crumb, $i) => array_filter([
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb[0],
                'item' => $crumb[1] ? CanonicalUrl::for($crumb[1]) : null,
            ]))->all(),
        ];
    }
}
