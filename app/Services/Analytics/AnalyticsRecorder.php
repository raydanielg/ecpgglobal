<?php

namespace App\Services\Analytics;

use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;

/**
 * Records first-party analytics events sent by the consent-gated
 * client tracker. Privacy by design: no IP addresses are stored;
 * the session id is a daily-rotating hash of IP + UA + date.
 */
class AnalyticsRecorder
{
    private const BOT_UA = '/bot|crawl|spider|slurp|headless|phantom|wget|curl|python-requests|uptime|pingdom|lighthouse/i';

    public function record(Request $request): ?AnalyticsEvent
    {
        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match(self::BOT_UA, $ua)) {
            return null;
        }

        $event = $request->input('event');
        if (! in_array($event, AnalyticsEvent::EVENTS, true)) {
            return null;
        }

        $path = $this->sanitisePath($request->input('path'));

        return AnalyticsEvent::create([
            'event' => $event,
            'session_id' => $this->sessionId($request, $ua),
            'path' => $path,
            'referrer_host' => $this->referrerHost($request->input('referrer')),
            'device_type' => $this->deviceType($ua),
            'meta' => $this->sanitiseMeta($request->input('meta')),
            'created_at' => now(),
        ]);
    }

    /**
     * Daily-rotating anonymous session identifier — correlates events
     * within a single day without enabling cross-day tracking.
     */
    private function sessionId(Request $request, string $ua): string
    {
        return sha1(($request->ip() ?? '0.0.0.0').'|'.$ua.'|'.now('UTC')->toDateString());
    }

    private function sanitisePath(?string $path): string
    {
        $path = '/'.ltrim((string) parse_url((string) $path, PHP_URL_PATH), '/');

        return mb_substr($path === '/' ? '/' : rtrim($path, '/'), 0, 255);
    }

    private function referrerHost(?string $referrer): ?string
    {
        if (! $referrer) {
            return null;
        }
        $host = parse_url($referrer, PHP_URL_HOST);

        return $host ? mb_substr(strtolower($host), 0, 255) : null;
    }

    private function deviceType(string $ua): string
    {
        if (preg_match('/ipad|tablet/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/mobi|iphone|android/i', $ua)) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function sanitiseMeta(mixed $meta): ?array
    {
        if (! is_array($meta)) {
            return null;
        }

        return collect($meta)
            ->only(['cta', 'form', 'label'])
            ->map(fn ($v) => mb_substr((string) $v, 0, 120))
            ->all() ?: null;
    }
}
