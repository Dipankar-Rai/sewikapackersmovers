<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * /sitemap.xml — built on every request, never written to disk.
 *
 * Nothing has to be run after a change: the list is read from the same
 * sources the site itself navigates by, so a page shows up here as soon as
 * a visitor can reach it.
 *
 *   - Fixed pages: the $pages list below. Add a line when you add a route.
 *   - States: template/views/locations_list.php — the list behind
 *     /our-location. A state is included when its entry there is
 *     uncommented AND it has a route in config/routes.php.
 *   - Cities: every uncommented city in packers_movers/views/data/{state}.php
 *     for each of those states — exactly the cards its state page shows.
 *   - Blog: every row in the blog table.
 *
 * Only URLs that answer 200 with a real page belong here: not redirects
 * ("blog" 302s to blog/view, so blog/view is listed), and not the ~2,000
 * city pages that render but that nothing on the site links to — submitting
 * those is what Google calls a doorway page set.
 */
class Sitemap extends MX_Controller
{
    /** [path, priority, changefreq] */
    private $pages = [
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

        // Locations. The state and city pages under it are added in index().
        ['our-location', '0.7', 'weekly'],

        // Content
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

    public function index()
    {
        $base = 'https://' . $this->comp['companydomain'] . '/';

        // lastmod for the fixed pages: the newest page template on disk, i.e.
        // the last time page content was deployed. Not today's date — a
        // lastmod that changes on every crawl is one Google learns to ignore.
        $site_mod = $this->newest_mtime(glob(APPPATH . 'modules/*/views/*.php'));

        $urls = [];
        foreach ($this->pages as $p) {
            $urls[$p[0]] = [$p[1], $p[2], $site_mod];
        }

        // States listed on /our-location, then each one's cities.
        $data_dir = APPPATH . 'modules/packers_movers/views/data/';
        foreach (include APPPATH . 'modules/template/views/locations_list.php' as $loc) {
            $state = $loc['slug'];
            $file  = $data_dir . $state . '.php';
            // No route = the state card links to a 404; no data file = the
            // state page has nothing to list. Neither belongs in a sitemap.
            if (! isset($this->router->routes[$state]) || ! is_file($file)) {
                continue;
            }
            $mod = date('Y-m-d', filemtime($file));
            $urls[$state] = ['0.7', 'weekly', $mod];

            foreach ($this->cities_in($file) as $name) {
                // Same slug the state page builds for its city cards.
                $city = urlencode(strtolower(str_replace(' ', '-', $name)));
                // Packers_movers::city_by_slug() turns "-" back into spaces to
                // find the city; a name that doesn't survive that round trip
                // (e.g. one with its own hyphen) 404s, so leave it out.
                if (strtolower(str_replace('-', ' ', urldecode($city))) !== strtolower($name)) {
                    continue;
                }
                $urls["packers-and-movers-in-$city-$state"] = ['0.9', 'weekly', $mod];
            }
        }

        // Blog posts, linked the same way the blog list links them.
        $this->load->database();
        $posts = $this->db->select('b_id, title, timestamp')->order_by('b_id', 'DESC')->get('blog')->result();
        foreach ($posts as $b) {
            $slug = rtrim(str_replace('--', '-', urlencode(str_replace(' ', '-', str_replace(',', ' ', $b->title)))), '-');
            $urls[strtolower("blog/read/$slug/{$b->b_id}")] = ['0.6', 'monthly', substr($b->timestamp, 0, 10)];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
             . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $path => $u) {
            $xml .= "  <url>\n"
                  . '    <loc>' . htmlspecialchars($base . $path, ENT_XML1, 'UTF-8') . "</loc>\n"
                  . "    <lastmod>{$u[2]}</lastmod>\n"
                  . "    <changefreq>{$u[1]}</changefreq>\n"
                  . "    <priority>{$u[0]}</priority>\n"
                  . "  </url>\n";
        }
        $xml .= "</urlset>\n";

        $this->output->set_content_type('application/xml', 'UTF-8')->set_output($xml);
    }

    /** Names of the uncommented cities in one data/{state}.php file. */
    private function cities_in($file)
    {
        $cities = [];
        include $file;
        $names = [];
        foreach ((array) $cities as $ct) {
            if (! empty($ct['nm'])) {
                $names[] = trim($ct['nm']);
            }
        }
        return $names;
    }

    private function newest_mtime($files)
    {
        $t = 0;
        foreach ((array) $files as $f) {
            $t = max($t, (int) @filemtime($f));
        }
        return date('Y-m-d', $t ?: time());
    }
}
