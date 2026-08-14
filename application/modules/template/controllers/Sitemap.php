<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Sitemap extends MX_Controller
{

    public function index()
    {
        $this->write_file();
    }

    private function slugify($value)
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim($value, '-');
    }

    private function load_state_cities($file, $state_slug)
    {
        $path = APPPATH . 'modules/packers_movers/views/data/' . $file . '.php';
        if (!is_file($path)) {
            return [];
        }

        $cities = [];
        include $path;

        if (empty($cities) || !is_array($cities)) {
            return [];
        }

        $items = [];
        foreach ($cities as $city) {
            if (empty($city['nm'])) {
                continue;
            }

            $items[] = [
                'slug' => $this->slugify($city['nm']),
                'state' => $state_slug
            ];
        }

        return $items;
    }

    private function imported_city_list()
    {
        $states = [
            'delhi' => 'delhi',
            'madhya-pradesh' => 'madhya-pradesh',
            'ghaziabad' => 'ghaziabad',
            'haryana' => 'haryana',
            'telangana' => 'telangana',
            'uttar-pradesh' => 'uttar-pradesh',
            'nagaland' => 'nagaland',
            'jharkhand' => 'andhra-pradesh',
            'maharashtra' => 'maharashtra',
            'kerala' => 'kerala',
            'tamil-nadu' => 'tamil-nadu',
            'west-bengal' => 'west-bengal',
            'karnataka' => 'karnataka',
            'odisha' => 'odisha',
            'rajasthan' => 'rajasthan',
            'chandigarh' => 'chandigarh',
            'chhattisgarh' => 'chhattisgarh',
            'bihar' => 'bihar',
            'indore' => 'indore',
            'ujjain' => 'ujjain',
            'dewas' => 'dewas',
            'sagar' => 'sagar',
            'jabalpur' => 'jabalpur',
            'pune' => 'pune',
            'nagpur' => 'nagpur',
            'wardha' => 'wardha',
            'mumbai' => 'mumbai',
            'gurugram' => 'gurugram'
            
        ];

        $cities = [];
        foreach ($states as $file => $state_slug) {
            $cities = array_merge($cities, $this->load_state_cities($file, $state_slug));
        }

        return $cities;
    }

    public function write_file()
    {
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

        $cities = [
                ['slug' => 'mumbai', 'state' => 'maharashtra'],
                ['slug' => 'delhi', 'state' => 'delhi'],
                ['slug' => 'bengaluru', 'state' => 'karnataka'],
                ['slug' => 'chennai', 'state' => 'tamil-nadu'],
                ['slug' => 'hyderabad', 'state' => 'telangana'],
                ['slug' => 'kolkata', 'state' => 'west-bengal'],
                ['slug' => 'pune', 'state' => 'maharashtra'],
                ['slug' => 'ahmedabad', 'state' => 'gujarat'],
                ['slug' => 'jaipur', 'state' => 'rajasthan'],
                ['slug' => 'chandigarh', 'state' => 'chandigarh'],
                ['slug' => 'gurgaon', 'state' => 'haryana'],
                ['slug' => 'noida', 'state' => 'uttar-pradesh'],
                ['slug' => 'faridabad', 'state' => 'haryana'],
                ['slug' => 'ghaziabad', 'state' => 'uttar-pradesh'],
                ['slug' => 'lucknow', 'state' => 'uttar-pradesh'],
                ['slug' => 'kanpur', 'state' => 'uttar-pradesh'],
                ['slug' => 'indore', 'state' => 'madhya-pradesh'],
                ['slug' => 'bhopal', 'state' => 'madhya-pradesh'],
                ['slug' => 'nagpur', 'state' => 'maharashtra'],
                ['slug' => 'surat', 'state' => 'gujarat'],
                ['slug' => 'vadodara', 'state' => 'gujarat'],
                ['slug' => 'rajkot', 'state' => 'gujarat'],
                ['slug' => 'udaipur', 'state' => 'rajasthan'],
                ['slug' => 'jodhpur', 'state' => 'rajasthan'],
                ['slug' => 'amritsar', 'state' => 'punjab'],
                ['slug' => 'ludhiana', 'state' => 'punjab'],
                ['slug' => 'patiala', 'state' => 'punjab'],
                ['slug' => 'dehradun', 'state' => 'uttarakhand'],
                ['slug' => 'haridwar', 'state' => 'uttarakhand'],
                ['slug' => 'ranchi', 'state' => 'jharkhand'],
                ['slug' => 'jamshedpur', 'state' => 'jharkhand'],
                ['slug' => 'bhubaneswar', 'state' => 'odisha'],
                ['slug' => 'cuttack', 'state' => 'odisha'],
                ['slug' => 'patna', 'state' => 'bihar'],
                ['slug' => 'gaya', 'state' => 'bihar'],
                ['slug' => 'guwahati', 'state' => 'assam'],
                ['slug' => 'shillong', 'state' => 'meghalaya'],
                ['slug' => 'kohima', 'state' => 'nagaland'],
                ['slug' => 'imphal', 'state' => 'manipur'],
                ['slug' => 'aizawl', 'state' => 'mizoram'],
                ['slug' => 'agartala', 'state' => 'tripura'],
                ['slug' => 'itanagar', 'state' => 'arunachal-pradesh'],
                ['slug' => 'thiruvananthapuram', 'state' => 'kerala'],
                ['slug' => 'kochi', 'state' => 'kerala'],
                ['slug' => 'coimbatore', 'state' => 'tamil-nadu'],
                ['slug' => 'madurai', 'state' => 'tamil-nadu'],
                ['slug' => 'trichy', 'state' => 'tamil-nadu'],
                ['slug' => 'salem', 'state' => 'tamil-nadu'],

        ];

        $cities = array_merge($this->imported_city_list(), $cities);

        $services = [
            // 'home-shifting-in-',
            // 'best-packing-and-moving-in-',
        ];

        $urls = [];

        // Static pages
        $static_pages = [
            ['', '1.0', 'weekly'],
            ['about', '0.8', 'monthly'],
            ['why-choose-us', '0.8', 'monthly'],
            ['reviews', '0.8', 'monthly'],
            ['blog/view', '0.8', 'monthly'],
            ['privacy-policy', '0.8', 'monthly'],
            ['fraud-detect', '0.8', 'monthly'],
            ['home-shifting', '0.8', 'monthly'],
            ['office-shifting', '0.8', 'monthly'],
            ['car-transportation', '0.8', 'monthly'],
            ['international', '0.8', 'monthly'],
            ['automobile-relocation', '0.8', 'monthly'],
            ['warehousing', '0.8', 'monthly'],
            ['contacts', '0.8', 'monthly'],
            ['photo-gallery', '0.8', 'monthly'],


        ];

        foreach ($static_pages as $page) {
            $urls[] = [
                'loc' => $base_url . '/' . $page[0],
                'priority' => $page[1],
                'changefreq' => $page[2],
                'lastmod' => date('Y-m-d')
            ];
        }

        // City + Service pages
        $seen_urls = [];
        foreach ($cities as $city) {
            // Packers movers pages
            $city_url = $base_url . '/' . $city['slug'] . '-packers-movers-' . $city['state'];
            if (empty($seen_urls[$city_url])) {
                $urls[] = [
                    'loc' => $city_url,
                    'priority' => '0.8',
                    'changefreq' => 'weekly',
                    'lastmod' => date('Y-m-d')
                ];
                $seen_urls[$city_url] = true;
            }

            // Service-specific pages
            foreach ($services as $service) {
                $service_url = $base_url . '/' . $service . $city['slug'];
                if (!empty($seen_urls[$service_url])) {
                    continue;
                }

                $urls[] = [
                    'loc' => $service_url,
                    'priority' => '0.8',
                    'changefreq' => 'weekly',
                    'lastmod' => date('Y-m-d')
                ];
                $seen_urls[$service_url] = true;
            }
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