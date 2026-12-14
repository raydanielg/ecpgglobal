<?php

namespace App\Services\Seo;

class SslMonitor
{
    /**
     * Inspect the TLS certificate presented by a host on port 443.
     * Returns honest status — 'unknown' when the host cannot be reached
     * (domain not live yet), never a fabricated success.
     */
    public function check(string $host, int $port = 443): array
    {
        $result = [
            'ok' => false,
            'status' => 'unknown',
            'detail' => null,
            'issuer' => null,
            'subject' => null,
            'valid_from' => null,
            'valid_to' => null,
            'days_remaining' => null,
        ];

        $context = stream_context_create([
            'ssl' => [
                'capture_peer_cert' => true,
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
                'SNI_enabled' => true,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client(
            'ssl://'.$host.':'.$port,
            $errno,
            $errstr,
            8,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (! $socket) {
            $result['detail'] = trim($errstr) !== '' ? $errstr : "Could not open TLS connection to {$host}:{$port}";

            return $result;
        }

        $params = stream_context_get_params($socket);
        fclose($socket);

        $cert = $params['options']['ssl']['peer_certificate'] ?? null;
        if (! $cert) {
            $result['detail'] = 'Connected but no peer certificate was presented.';

            return $result;
        }

        $info = openssl_x509_parse($cert) ?: [];

        $validTo = isset($info['validTo_time_t']) ? (int) $info['validTo_time_t'] : null;
        $validFrom = isset($info['validFrom_time_t']) ? (int) $info['validFrom_time_t'] : null;
        $daysRemaining = $validTo ? (int) floor(($validTo - time()) / 86400) : null;

        $result['issuer'] = $info['issuer']['O'] ?? $info['issuer']['CN'] ?? null;
        $result['subject'] = $info['subject']['CN'] ?? null;
        $result['valid_from'] = $validFrom ? date('Y-m-d', $validFrom) : null;
        $result['valid_to'] = $validTo ? date('Y-m-d', $validTo) : null;
        $result['days_remaining'] = $daysRemaining;

        if ($daysRemaining !== null && $daysRemaining < 0) {
            $result['status'] = 'expired';
            $result['detail'] = 'Certificate expired on '.$result['valid_to'];
        } elseif ($daysRemaining !== null && $daysRemaining <= 14) {
            $result['ok'] = true;
            $result['status'] = 'expiring';
            $result['detail'] = "Certificate expires in {$daysRemaining} days ({$result['valid_to']})";
        } else {
            $result['ok'] = true;
            $result['status'] = 'valid';
            $result['detail'] = "Valid TLS certificate — expires {$result['valid_to']} ({$daysRemaining} days)";
        }

        return $result;
    }
}
