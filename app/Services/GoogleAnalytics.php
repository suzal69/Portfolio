<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GoogleAnalytics
{
    /**
     * Whether a property ID and a usable auth method are configured.
     */
    public function isConfigured(): bool
    {
        return filled(config('analytics.property_id'))
            && ($this->hasRefreshToken() || $this->hasServiceAccount());
    }

    /**
     * OAuth credentials are complete.
     */
    private function hasRefreshToken(): bool
    {
        return filled(config('analytics.client_id'))
            && filled(config('analytics.client_secret'))
            && filled(config('analytics.refresh_token'));
    }

    /**
     * A readable service account key exists.
     */
    private function hasServiceAccount(): bool
    {
        $credentials = config('analytics.credentials_json');

        return is_string($credentials)
            && is_file($credentials)
            && is_readable($credentials);
    }

    /**
     * Fetch totals and top pages for the given period.
     *
     * @return array{users: int, views: int, top_pages: array<int, array{path: string, views: int}>}
     */
    public function summary(int $days = 7): array
    {
        $range = [['startDate' => "{$days}daysAgo", 'endDate' => 'today']];

        $totals = $this->report([
            'dateRanges' => $range,
            'metrics' => [['name' => 'activeUsers'], ['name' => 'screenPageViews']],
        ]);

        $topPages = $this->report([
            'dateRanges' => $range,
            'metrics' => [['name' => 'screenPageViews']],
            'dimensions' => [['name' => 'pagePath']],
            'orderBys' => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]],
            'limit' => 5,
        ]);

        $totalsRow = $totals['rows'][0]['metricValues'] ?? [];

        return [
            'users' => (int) ($totalsRow[0]['value'] ?? 0),
            'views' => (int) ($totalsRow[1]['value'] ?? 0),
            'top_pages' => collect($topPages['rows'] ?? [])
                ->map(fn (array $row) => [
                    'path' => $row['dimensionValues'][0]['value'] ?? '/',
                    'views' => (int) ($row['metricValues'][0]['value'] ?? 0),
                ])
                ->all(),
        ];
    }

    /**
     * Run a GA4 Data API report.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function report(array $payload): array
    {
        $property = config('analytics.property_id');

        return Http::withToken($this->accessToken())
            ->timeout(10)
            ->post("https://analyticsdata.googleapis.com/v1beta/properties/{$property}:runReport", $payload)
            ->throw()
            ->json();
    }

    /**
     * Exchange the configured credentials for an OAuth access token.
     */
    private function accessToken(): string
    {
        $identity = $this->hasRefreshToken() ? 'oauth' : 'service-account';
        $cacheKey = 'ga4_access_token_'.md5($identity.'|'.config('analytics.property_id'));

        return Cache::remember($cacheKey, now()->addMinutes(50), function (): string {
            if ($this->hasRefreshToken()) {
                return Http::asForm()
                    ->timeout(10)
                    ->post('https://oauth2.googleapis.com/token', [
                        'grant_type' => 'refresh_token',
                        'client_id' => config('analytics.client_id'),
                        'client_secret' => config('analytics.client_secret'),
                        'refresh_token' => config('analytics.refresh_token'),
                    ])
                    ->throw()
                    ->json('access_token');
            }

            $credentials = json_decode((string) file_get_contents(config('analytics.credentials_json')), true);

            $assertion = $this->signedJwt(
                $credentials['client_email'] ?? '',
                $credentials['private_key'] ?? ''
            );

            return Http::asForm()
                ->timeout(10)
                ->post('https://oauth2.googleapis.com/token', [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $assertion,
                ])
                ->throw()
                ->json('access_token');
        });
    }

    /**
     * Build a signed RS256 JWT for the service account.
     */
    private function signedJwt(string $clientEmail, string $privateKey): string
    {
        $now = time();

        $encode = fn (array $data): string => rtrim(
            strtr(base64_encode(json_encode($data)), '+/', '-_'),
            '='
        );

        $payload = $encode(['alg' => 'RS256', 'typ' => 'JWT']).'.'.$encode([
            'iss' => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]);

        openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        return $payload.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    }
}
