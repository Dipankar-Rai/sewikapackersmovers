<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Writes sitemap.xml.
 *
 * The list below is deliberately hand-held rather than generated from the
 * city data files. It was last checked against the live site on 2026-09-24
 * by requesting every URL and keeping only those that answered 200 with a
 * real page. Two rules decide what belongs here:
 *
 *   1. The URL must be the address the site actually serves, not one that
 *      redirects to it. "branch-address" (301 -> our-location) and "blog"
 *      (302 -> blog/view) were both in the previous list; a sitemap of
 *      redirects wastes crawl budget and reads as a quality problem.
 *
 *   2. The page must be reachable by a visitor. The site navigates
 *      our-location -> west-bengal -> siliguri, and that is the only city
 *      page linked from anywhere on it. The ~2,000 other
 *      packers-and-movers-in-{city}-{state} addresses still render, but
 *      nothing links to them and they are near-identical copies of one
 *      template. Submitting them is what Google calls a doorway page set,
 *      so they are not listed.
 *
 * Adding a city back means adding it to $city_pages AND linking it from the
 * relevant state page — a URL that only the sitemap knows about is the
 * problem this list exists to avoid.
 */
class Sitemap extends MX_Controller
{

    public function index()
    {
        $this->write_file();
    }

    public function write_file()
    {
        // This endpoint writes the sitemap to disk, so it cannot be left open
        // to anonymous requests. The CLI path is exempt: reaching a shell on the
        // server already implies more access than this route grants.
        if (! is_cli()) {
            $supplied = (string) $this->input->get('key');
            // hash_equals compares in constant time, so the token cannot be
            // recovered a character at a time by timing the responses.
            if ($supplied === '' || ! hash_equals(SEWIKA_SITEMAP_TOKEN, $supplied)) {
                show_404();
                return;
            }
        }
        $xml = $this->generate_sitemap_xml();
        $path = FCPATH . 'sitemap.xml';

        if (file_put_contents($path, $xml) === false) {
            show_error('Unable to write sitemap.xml file.', 500);
            return;
        }

        header('Content-Type: text/plain; charset=utf-8');
        echo 'Sitemap written to ' . $path;
    }

    private function generate_sitemap_xml()
    {
        /* Canonical host for the sitemap. Taken from the company details block so
           it follows the domain if that ever changes. */
        $base_url = 'https://' . $this->comp['companydomain'];

        $pages = [
            ['', '1.0', 'weekly'],

            // Company
            ['about', '0.8', 'monthly'],
            ['why-choose-us', '0.8', 'monthly'],
            ['mission-and-vision', '0.6', 'monthly'],
            ['certificates', '0.5', 'yearly'],
            ['iba-approved-packers', '0.6', 'monthly'],
            ['contacts', '0.8', 'monthly'],

            // Services
            ['office-shifting', '0.8', 'monthly'],
            ['household-shifting', '0.8', 'monthly'],
            ['local-shifting', '0.8', 'monthly'],
            ['domestic-shifting', '0.8', 'monthly'],
            ['international-shifting', '0.8', 'monthly'],
            ['car-transportation-service', '0.8', 'monthly'],
            ['bike-transportation-service', '0.8', 'monthly'],
            ['loading-and-unloading', '0.7', 'monthly'],
            ['warehouse-and-storage-services', '0.7', 'monthly'],

            // Locations. our-location is the only route into the city pages,
            // and west-bengal is the only state it links.
            ['our-location', '0.7', 'weekly'],
            ['west-bengal', '0.7', 'weekly'],

            // Content. "blog" itself 302s to blog/view, so the destination is
            // what gets listed. The blog index currently has no posts; add
            // them here when it does.
            ['blog/view', '0.7', 'weekly'],
            ['reviews', '0.7', 'weekly'],
            ['photo-gallery', '0.6', 'monthly'],
            ['faqs', '0.6', 'monthly'],
            ['avoid-fraud-packers-and-movers', '0.6', 'monthly'],

            // Legal. Low priority but worth indexing: their absence is a trust
            // signal Google weighs for a business handling customers' goods.
            ['privacy-and-policy', '0.3', 'yearly'],
            ['terms-and-conditions', '0.3', 'yearly'],
            ['refund-policy', '0.3', 'yearly'],
            ['disclaimer', '0.3', 'yearly'],
            ['payment-mode', '0.4', 'yearly'],
        ];

        /* City pages. One entry, because one city page is reachable on the
           site — see the class comment. The slug is the full
           {city}-{state} tail of packers-and-movers-in-{...}. */
        $city_pages = [
            'siliguri-west-bengal',
        ];

        foreach ($city_pages as $city_slug) {
            $pages[] = ['packers-and-movers-in-' . $city_slug, '0.9', 'weekly'];
        }

        $urls = [];
        $seen = [];
        foreach ($pages as $page) {
            $loc = $base_url . '/' . $page[0];
            if (isset($seen[$loc])) {
                continue;
            }
            $seen[$loc] = true;

            $urls[] = [
                'loc' => $loc,
                'priority' => $page[1],
                'changefreq' => $page[2],
                'lastmod' => date('Y-m-d')
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8') . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $url['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        return $xml;
    }
}
