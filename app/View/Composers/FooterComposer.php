<?php

namespace App\View\Composers;

use App\Models\FooterNavGroup;
use App\Models\SiteSetting;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class FooterComposer
{
    public const CACHE_KEY = 'site.footer';

    /**
     * Bind footer data to the site footer component.
     * Cached as plain arrays so it survives `allowed_classes = false`.
     */
    public function compose(View $view): void
    {
        $groups = Cache::rememberForever(self::CACHE_KEY, function () {
            try {
                return FooterNavGroup::active()
                    ->ordered()
                    ->with(['links' => fn ($q) => $q->active()])
                    ->get()
                    ->map(fn (FooterNavGroup $g) => [
                        'title' => $g->title === 'Partnerships' ? 'Opportunities' : $g->title,
                        'links' => $g->links->map(fn ($l) => [
                            'label' => $l->label,
                            'url' => str_replace('/partnerships', '/opportunities', $l->url),
                            'external' => $l->isExternal(),
                        ])->all(),
                    ])
                    ->all();
            } catch (QueryException) {
                return [];
            }
        });

        $view->with([
            'footerNavGroups' => collect($groups),
            'settings' => SiteSetting::map(),
        ]);
    }

    /**
     * Flush cached footer content after admin updates.
     */
    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        SiteSetting::flushCache();
    }
}
