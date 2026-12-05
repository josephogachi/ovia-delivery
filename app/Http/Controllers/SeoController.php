<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function robots()
    {
        // staging / local copies must never be indexed
        if (! app()->environment('production')) {
            $lines = ['User-agent: *', 'Disallow: /'];
        } else {
            $lines = [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /account',
                'Disallow: /checkout',
                'Disallow: /login',
                'Disallow: /register',
                'Disallow: /forgot-password',
                'Disallow: /reset-password',
                'Disallow: /mpesa',
                'Disallow: /livewire',
                '',
                'Sitemap: ' . url('/sitemap.xml'),
            ];
        }

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = [
                ['loc' => url('/'),           'changefreq' => 'daily',   'priority' => '1.0'],
                ['loc' => url('/menu'),       'changefreq' => 'daily',   'priority' => '0.9'],
                ['loc' => url('/promotions'), 'changefreq' => 'daily',   'priority' => '0.8'],
                ['loc' => url('/privacy'),    'changefreq' => 'yearly',  'priority' => '0.2'],
                ['loc' => url('/terms'),      'changefreq' => 'yearly',  'priority' => '0.2'],
                ['loc' => url('/cookies'),    'changefreq' => 'yearly',  'priority' => '0.2'],
            ];

            foreach (Promotion::active()->get() as $promotion) {
                $urls[] = [
                    'loc'        => url('/promotions/' . $promotion->id),
                    'lastmod'    => $promotion->updated_at?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority'   => '0.6',
                ];
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($urls as $u) {
                $out .= "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
                if (! empty($u['lastmod'])) {
                    $out .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
                }
                $out .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n    <priority>" . $u['priority'] . "</priority>\n  </url>\n";
            }

            return $out . "</urlset>\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
