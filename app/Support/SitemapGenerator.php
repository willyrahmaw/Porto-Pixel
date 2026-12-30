<?php

namespace App\Support;

use App\Models\Project;

class SitemapGenerator
{
    public static function generate(): void
    {
        $projects = Project::where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . e(url('/')) . "</loc>\n";
        $xml .= "    <changefreq>weekly</changefreq>\n";
        $xml .= "    <priority>1.0</priority>\n";
        $xml .= "  </url>\n";

        foreach ($projects as $project) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e(route('proyek.show', $project->slug)) . "</loc>\n";
            if ($project->updated_at) {
                $xml .= '    <lastmod>' . $project->updated_at->toAtomString() . "</lastmod>\n";
            }
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        file_put_contents(public_path('sitemap.xml'), $xml);
    }
}
