<?php

namespace App\Services\Seo;

class DnsCheck
{
    /**
     * Resolve DNS records for the configured domain and its www variant.
     * Returns the raw records found so the checklist can verify DNS setup.
     */
    public function check(string $host): array
    {
        $result = [
            'host' => $host,
            'resolves' => false,
            'a' => [],
            'aaaa' => [],
            'cname' => [],
            'mx' => [],
            'txt' => [],
            'google_verification_found' => false,
        ];

        foreach (['A' => DNS_A, 'AAAA' => DNS_AAAA, 'CNAME' => DNS_CNAME, 'MX' => DNS_MX, 'TXT' => DNS_TXT] as $name => $type) {
            $records = @dns_get_record($host, $type) ?: [];
            foreach ($records as $record) {
                match ($name) {
                    'A' => $result['a'][] = $record['ip'] ?? null,
                    'AAAA' => $result['aaaa'][] = $record['ipv6'] ?? null,
                    'CNAME' => $result['cname'][] = $record['target'] ?? null,
                    'MX' => $result['mx'][] = ($record['pri'] ?? '').' '.($record['target'] ?? ''),
                    'TXT' => $result['txt'][] = $record['txt'] ?? null,
                };
            }
        }

        $result['a'] = array_values(array_filter($result['a']));
        $result['aaaa'] = array_values(array_filter($result['aaaa']));
        $result['cname'] = array_values(array_filter($result['cname']));
        $result['mx'] = array_values(array_filter($result['mx']));
        $result['txt'] = array_values(array_filter($result['txt']));

        $result['resolves'] = $result['a'] !== [] || $result['aaaa'] !== [] || $result['cname'] !== [];

        foreach ($result['txt'] as $txt) {
            if (str_starts_with((string) $txt, 'google-site-verification=')) {
                $result['google_verification_found'] = true;
            }
        }

        return $result;
    }
}
