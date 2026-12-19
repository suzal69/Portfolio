<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleSearchConsole
{
    public function __construct(private GoogleAuth $auth)
    {
    }

    /**
     * Whether auth and a Search Console property are configured.
     */
    public function isConfigured(): bool
    {
        return $this->auth->isConfigured()
            && filled(config('analytics.search_console_site'));
    }

    /**
     * Fetch search performance totals and top queries.
     *
     * @return array{clicks: int, impressions: int, ctr: float, position: float, top_queries: array<int, array{query: string, clicks: int, impressions: int, position: float}>}
     */
    public function summary(int $days = 28): array
    {
        $range = [
            'startDate' => now()->subDays($days)->toDateString(),
            'endDate' => now()->toDateString(),
        ];

        $totals = $this->query($range);
        $queries = $this->query($range + ['dimensions' => ['query'], 'rowLimit' => 5]);

        $totalsRow = $totals['rows'][0] ?? [];

        return [
            'clicks' => (int) ($totalsRow['clicks'] ?? 0),
            'impressions' => (int) ($totalsRow['impressions'] ?? 0),
            'ctr' => round(((float) ($totalsRow['ctr'] ?? 0)) * 100, 1),
            'position' => round((float) ($totalsRow['position'] ?? 0), 1),
            'top_queries' => collect($queries['rows'] ?? [])
                ->map(fn (array $row) => [
                    'query' => $row['keys'][0] ?? '',
                    'clicks' => (int) ($row['clicks'] ?? 0),
                    'impressions' => (int) ($row['impressions'] ?? 0),
                    'position' => round((float) ($row['position'] ?? 0), 1),
                ])
                ->all(),
        ];
    }

    /**
     * Run a Search Console searchAnalytics query for the configured property.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function query(array $payload): array
    {
        $site = rawurlencode(trim((string) config('analytics.search_console_site')));

        return Http::withToken($this->auth->accessToken())
            ->timeout(10)
            ->post("https://www.googleapis.com/webmasters/v3/sites/{$site}/searchAnalytics/query", $payload)
            ->throw()
            ->json() ?? [];
    }
}
