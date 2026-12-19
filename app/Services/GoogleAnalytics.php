<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleAnalytics
{
    public function __construct(private GoogleAuth $auth)
    {
    }

    /**
     * Whether a property ID and a usable auth method are configured.
     */
    public function isConfigured(): bool
    {
        return filled(config('analytics.property_id')) && $this->auth->isConfigured();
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

        return Http::withToken($this->auth->accessToken())
            ->timeout(10)
            ->post("https://analyticsdata.googleapis.com/v1beta/properties/{$property}:runReport", $payload)
            ->throw()
            ->json();
    }
}
