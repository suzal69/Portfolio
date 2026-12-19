<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\PortfolioItem;
use App\Models\SiteContent;
use App\Models\SiteLink;
use App\Models\TimelineEntry;
use App\Services\GoogleAnalytics;
use App\Services\GoogleSearchConsole;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Admin overview: content counters, visit stats, and recent activity.
     */
    public function index(GoogleAnalytics $analytics, GoogleSearchConsole $searchConsole): View
    {
        $content = [
            ['label' => 'Portfolio Items', 'value' => PortfolioItem::count(), 'route' => 'portfolio.index'],
            ['label' => 'Bug Reports', 'value' => BugReport::count(), 'route' => 'bugs.index'],
            ['label' => 'Timeline Entries', 'value' => TimelineEntry::count(), 'route' => 'timeline.index'],
            ['label' => 'Unread Messages', 'value' => ContactMessage::where('is_read', false)->count(), 'route' => 'messages.index'],
            ['label' => 'Site Links', 'value' => SiteLink::count(), 'route' => 'links.index'],
            ['label' => 'Content Blocks', 'value' => SiteContent::count(), 'route' => 'site-contents.edit'],
        ];

        $weekStart = today()->subDays(6)->toDateString();

        $visits = [
            'total' => PageView::count(),
            'today' => PageView::where('viewed_on', today()->toDateString())->count(),
            'unique' => PageView::distinct()->count('visitor_hash'),
            'week' => PageView::where('viewed_on', '>=', $weekStart)->count(),
        ];

        $dailyVisits = PageView::query()
            ->selectRaw('viewed_on, count(*) as views, count(distinct visitor_hash) as visitors')
            ->where('viewed_on', '>=', $weekStart)
            ->groupBy('viewed_on')
            ->orderBy('viewed_on')
            ->get();

        $topPaths = PageView::query()
            ->selectRaw('path, count(*) as views')
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        $gaStats = null;
        $gaFailed = false;

        if ($analytics->isConfigured()) {
            try {
                $gaStats = $analytics->summary(7);
            } catch (\Throwable $e) {
                report($e);
                $gaFailed = true;
            }
        }

        $scStats = null;
        $scFailed = false;

        if ($searchConsole->isConfigured()) {
            try {
                $scStats = $searchConsole->summary(28);
            } catch (\Throwable $e) {
                report($e);
                $scFailed = true;
            }
        }

        return view('dashboard', [
            'content' => $content,
            'visits' => $visits,
            'dailyVisits' => $dailyVisits,
            'topPaths' => $topPaths,
            'recentMessages' => ContactMessage::latest()->limit(5)->get(),
            'gaMeasurementId' => trim(SiteContent::get('ga_measurement_id')),
            'gaStats' => $gaStats,
            'gaFailed' => $gaFailed,
            'scStats' => $scStats,
            'scFailed' => $scFailed,
        ]);
    }
}
