<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Renders policy content stored as light-weight structured text:
 *
 *   ## Section Heading       -> numbered <h2> + TOC entry
 *   ### Sub Heading          -> <h3>
 *   - item                   -> list item (consecutive lines grouped)
 *   plain text               -> paragraph
 *   [label](https://url)     -> link
 */
class PolicyRenderer
{
    /**
     * @return array<int, array{id: string, heading: string, html: string}>
     */
    public static function sections(string $content): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($content));
        $sections = [];
        $current = null;
        $buffer = [];

        $flush = function () use (&$sections, &$current, &$buffer) {
            if ($current !== null) {
                $current['html'] = self::blocks($buffer);
                $sections[] = $current;
            }
            $current = null;
            $buffer = [];
        };

        foreach ($lines as $line) {
            if (preg_match('/^##\s+(.+)$/', $line, $m)) {
                $flush();
                $current = ['heading' => trim($m[1])];

                continue;
            }
            $buffer[] = $line;
        }
        $flush();

        foreach ($sections as $i => $section) {
            $sections[$i]['id'] = 'section-'.($i + 1);
        }

        return $sections;
    }

    /**
     * @return array<int, array{id: string, label: string}>
     */
    public static function toc(string $content): array
    {
        return collect(self::sections($content))
            ->map(fn ($s, $i) => ['id' => $s['id'], 'label' => $s['heading']])
            ->all();
    }

    private static function blocks(array $lines): string
    {
        $html = '';
        $list = [];
        $paragraph = [];

        $flushList = function () use (&$html, &$list) {
            if ($list) {
                $html .= '<ul class="legal-list">';
                foreach ($list as $item) {
                    $html .= '<li>'.self::inline($item).'</li>';
                }
                $html .= '</ul>';
                $list = [];
            }
        };
        $flushParagraph = function () use (&$html, &$paragraph) {
            if ($paragraph) {
                $html .= '<p>'.self::inline(implode(' ', $paragraph)).'</p>';
                $paragraph = [];
            }
        };

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                $flushList();
                $flushParagraph();

                continue;
            }
            if (preg_match('/^###\s+(.+)$/', $line, $m)) {
                $flushList();
                $flushParagraph();
                $html .= '<h3>'.e(trim($m[1])).'</h3>';

                continue;
            }
            if (str_starts_with($line, '- ')) {
                $flushParagraph();
                $list[] = substr($line, 2);

                continue;
            }
            $paragraph[] = $line;
        }
        $flushList();
        $flushParagraph();

        return $html;
    }

    private static function inline(string $text): string
    {
        $escaped = e($text);

        // Bold **text**
        $escaped = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $escaped);

        // Links [label](url) — url was escaped together, unescape quotes
        $escaped = preg_replace_callback(
            '/\[([^\]]+)\]\(([^)\s]+)\)/',
            function ($m) {
                $url = str_replace('&amp;', '&', $m[2]);
                $external = Str::startsWith($url, 'http');

                return '<a href="'.e($url).'"'
                    .($external ? ' target="_blank" rel="noopener"' : '')
                    .' class="legal-link">'.$m[1].'</a>';
            },
            $escaped
        );

        return $escaped;
    }
}
