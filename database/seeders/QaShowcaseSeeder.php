<?php

namespace Database\Seeders;

use App\Models\BugReport;
use App\Models\PortfolioItem;
use Illuminate\Database\Seeder;

class QaShowcaseSeeder extends Seeder
{
    /**
     * Seed a sanitized QA case study with sample bug reports.
     *
     * Run with: php artisan db:seed --class=QaShowcaseSeeder
     */
    public function run(): void
    {
        // Keep the existing project categories meaningful on the homepage filter.
        $categoryByKeyword = [
            'Laravel Portfolio' => 'full-stack',
            'Helmet Nepal' => 'full-stack',
            'Ekantipur' => 'data',
            'Hostel' => 'full-stack',
            'Retail' => 'data',
        ];

        foreach ($categoryByKeyword as $keyword => $category) {
            PortfolioItem::where('title', 'like', "%{$keyword}%")->update(['category' => $category]);
        }

        $caseStudy = PortfolioItem::updateOrCreate(
            ['title' => 'CRM Application – QA Testing'],
            [
                'description' => 'Manual and automated QA of a role-based CRM covering authentication, dashboards, CRUD workflows, and permission boundaries. Testing combined functional, exploratory, API, and security checks across admin and standard-user roles.',
                'tech_stack' => 'Playwright, Postman, Browser DevTools, OWASP ZAP',
                'category' => 'qa',
                'testing_types' => 'Functional, Exploratory, RBAC, API',
                'testing_scope' => "Admin, standard user, and authentication flows.\nDashboard metrics, CRUD forms, and input validation.\nRole permissions and restricted admin routes.\nREST API status codes, payloads, and error handling.",
                'outcome' => "Four representative defects were documented with reproduction steps and evidence. The RBAC and API issues were fixed and re-verified; the validation and mobile layout issues were closed after regression testing. Recommendation: add automated regression coverage for permission boundaries before the next release.",
                'coverage_matrix' => [
                    ['area' => 'Functional', 'status' => 'Passed', 'notes' => 'Login, CRUD, and form validation happy paths'],
                    ['area' => 'API', 'status' => 'Passed', 'notes' => 'Status codes, payload shape, and error responses'],
                    ['area' => 'Security', 'status' => 'Partial', 'notes' => 'RBAC matrix plus OWASP ZAP baseline scan'],
                    ['area' => 'Cross-Browser', 'status' => 'Passed', 'notes' => 'Chromium, Firefox, and WebKit checks'],
                ],
            ]
        );

        $bugs = [
            [
                'bug_id' => 'BUG-001',
                'title' => 'Standard user could reach admin-only export endpoint',
                'severity' => 'critical',
                'priority' => 'high',
                'environment' => 'Staging environment · Chrome 120 · Windows 11',
                'preconditions' => 'An account with the standard-user role exists. The admin export route is known.',
                'steps' => "1. Sign in as a standard user.\n2. Navigate directly to the admin export URL.\n3. Trigger the export request.",
                'expected' => 'The request is rejected with 403 Forbidden and the export is never generated.',
                'actual' => 'The export was generated and downloaded even though the navigation link is hidden for the user.',
                'status' => 'verified',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-002',
                'title' => 'Profile form accepted invalid email and overlong input',
                'severity' => 'high',
                'priority' => 'high',
                'environment' => 'Staging environment · Firefox 121 · Windows 11',
                'preconditions' => 'Signed in as any role.',
                'steps' => "1. Open the profile edit page.\n2. Enter an invalid email and a 300-character display name.\n3. Submit the form.",
                'expected' => 'Inline validation blocks the submission and keeps the entered values.',
                'actual' => 'The request reached the server and returned a 500 error page instead of a validation message.',
                'status' => 'fixed',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-003',
                'title' => 'API returned 200 with an empty body for a missing record',
                'severity' => 'medium',
                'priority' => 'medium',
                'environment' => 'Staging API · Postman',
                'preconditions' => 'A record ID that does not exist.',
                'steps' => "1. Send GET /api/items/{id} with a non-existent ID.\n2. Inspect the status code and body.",
                'expected' => '404 Not Found with a JSON error message.',
                'actual' => '200 OK with an empty response body, which makes clients treat the miss as a success.',
                'status' => 'verified',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-004',
                'title' => 'Dashboard cards overflowed the viewport at 414px',
                'severity' => 'low',
                'priority' => 'low',
                'environment' => 'Staging environment · iPhone 13 emulation · Safari',
                'preconditions' => 'Signed in with data present on the dashboard.',
                'steps' => "1. Open the dashboard at 414x846.\n2. Observe the stat card row.\n3. Rotate to 846x414.",
                'expected' => 'Cards stack or wrap within the viewport with no horizontal scrolling.',
                'actual' => 'The card row exceeded the viewport width, forcing horizontal scroll and clipping the last card.',
                'status' => 'fixed',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-005',
                'title' => 'Session ID was not rotated after a successful login',
                'severity' => 'critical',
                'priority' => 'high',
                'environment' => 'Staging environment · Chrome 120 · Windows 11',
                'preconditions' => 'A pre-authentication session cookie can be observed. A valid account exists.',
                'steps' => "1. Open the login page and note the session cookie value.\n2. Sign in with valid credentials.\n3. Compare the cookie value before and after authentication.",
                'expected' => 'The session identifier is regenerated on login so a pre-auth cookie cannot be reused.',
                'actual' => 'The session identifier stayed the same after login, leaving the pre-auth cookie valid for the authenticated session.',
                'status' => 'fixed',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-006',
                'title' => 'Logout did not invalidate the session',
                'severity' => 'high',
                'priority' => 'high',
                'environment' => 'Staging environment · Chrome 120 · Windows 11',
                'preconditions' => 'Signed in on a shared device.',
                'steps' => "1. Sign in and open a protected page.\n2. Log out.\n3. Use the browser back button and reload the page.\n4. Replay the previous session cookie with a request client.",
                'expected' => 'The session is invalidated and protected pages redirect to the login screen.',
                'actual' => 'The back button restored the authenticated page and the old cookie still returned protected content.',
                'status' => 'verified',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-007',
                'title' => 'Manager could assign the admin role to their own account',
                'severity' => 'high',
                'priority' => 'high',
                'environment' => 'Staging environment · Chrome 120 · Windows 11',
                'preconditions' => 'Signed in with the manager role, which can edit users but not roles.',
                'steps' => "1. Open user management and edit your own account.\n2. Change the role field to admin.\n3. Submit the form and refresh.",
                'expected' => 'The role change is rejected or requires approval from an admin.',
                'actual' => 'The update was accepted, and admin-only navigation appeared after refresh.',
                'status' => 'fixed',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-008',
                'title' => 'API returned 500 instead of 422 for missing required fields',
                'severity' => 'medium',
                'priority' => 'medium',
                'environment' => 'Staging API · Postman',
                'preconditions' => 'A valid API token for a standard user.',
                'steps' => "1. Send POST /api/items without the name field.\n2. Send the same request with quantity set to -5.\n3. Inspect the status code and response body.",
                'expected' => '422 Unprocessable Entity with field-level errors, and negative quantities rejected.',
                'actual' => 'The missing field produced a 500 error page, and the negative quantity was stored and returned.',
                'status' => 'verified',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-009',
                'title' => 'Search filter treated % and blank whitespace as match-all',
                'severity' => 'medium',
                'priority' => 'low',
                'environment' => 'Staging environment · Chrome 120 · Windows 11',
                'preconditions' => 'The list contains records with distinct names.',
                'steps' => "1. Enter % in the search box and submit.\n2. Enter three spaces and submit.\n3. Compare the result counts with an empty search.",
                'expected' => 'Wildcard characters are treated literally, and a whitespace-only query is trimmed to the empty state.',
                'actual' => 'Both queries returned every record, bypassing the empty-query check.',
                'status' => 'fixed',
                'is_public' => true,
            ],
            [
                'bug_id' => 'BUG-010',
                'title' => 'Mobile filter bar overflowed and icon actions were below a 44px tap target at 320px',
                'severity' => 'low',
                'priority' => 'low',
                'environment' => 'Staging environment · 320x568 emulation · Chrome',
                'preconditions' => 'Signed in with several filter options on the list page.',
                'steps' => "1. Open the list page at 320px width.\n2. Apply a filter.\n3. Try to tap the edit and delete icon actions.",
                'expected' => 'Filter chips wrap or scroll inside the viewport and every control is at least 44px tall.',
                'actual' => 'The chip row pushed the layout wider than the viewport, and the icon actions measured roughly 28px.',
                'status' => 'fixed',
                'is_public' => true,
            ],
        ];

        foreach ($bugs as $bug) {
            BugReport::updateOrCreate(
                ['bug_id' => $bug['bug_id']],
                $bug + ['portfolio_item_id' => $caseStudy->id]
            );
        }
    }
}
