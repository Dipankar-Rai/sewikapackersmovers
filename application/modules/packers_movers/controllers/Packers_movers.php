<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Packers_movers extends MX_Controller
{
    /**
     * States with their own branch/city listing, used by city_by_slug() to
     * split a packers-and-movers-in-{city}-{state} slug in two. Keep this in
     * sync with the flat "$route[state-slug] = .../state_services/..." lines
     * in application/config/routes.php — it is the same set of states, just
     * tested here instead of matched one literal URL at a time.
     *
     * Two-word states are listed first so "madhya-pradesh" is tried as a
     * whole before any shorter slug that could also match the tail of the
     * same string.
     */
    private $stateSlugs = array(
        'madhya-pradesh', 'uttar-pradesh', 'tamil-nadu', 'west-bengal',
        'bihar', 'gurugram', 'haryana', 'telangana', 'nagaland', 'delhi',
        'jharkhand', 'maharashtra', 'kerala', 'karnataka', 'odisha',
        'rajasthan', 'chandigarh', 'chhattisgarh', 'indore', 'ujjain',
        'dewas', 'sagar', 'jabalpur', 'pune', 'nagpur', 'wardha', 'mumbai',
        'bhopal', 'ghaziabad', 'gujarat',
    );

    function index()
    {
        $data['title'] = "All India Service " . $this->comp['company3'];
        $data['description'] = $this->comp['company3'] . " is best packers and movers service provider.";
        $data['module'] = "packers_movers";
        $data['view_file'] = "states";
        echo Modules::run('template/layout2', $data);
    }
    function state()
    {
        $data['title'] = "All India Service " . $this->comp['company3'];
        $data['description'] = $this->comp['company3'] . " is best packers and movers service provider.";
        $data['module'] = "packers_movers";
        $data['view_file'] = "states";
        echo Modules::run('template/layout2', $data);
    }
    function state_services($state)
    {
        $this->load->module('home');
        $this->home->oldurl_to_newurl();
        $this->load->helper('text');
        $state = str_replace("_", " ", ucwords($state));
        $data = array(
            "state" => $state,
            "title" => $this->comp['company3'] . " in $state",
            "description" => $this->comp['company3'] . " in $state",
            "keywords" => "$state " . $this->comp['company3'] . " in $state",
            "module" => "packers_movers",
            "view_file" => "city_list",
        );
        echo Modules::run('template/layout2', $data);
    }
    /**
     * Title and meta description for a city page.
     *
     * $phone is passed in from the branch lookup, so the number quoted in the
     * search result is the one the page actually shows. Never write a number
     * literally here — it comes from the company details block.
     */
    function get_title($city, $state, $phone, $address)
    {
        $company = $this->comp['company3'];

        $seo = array(
            "Siliguri" => array(
                "title" => "Packers and Movers in Siliguri | Best & Trusted Relocation Services",
                "desc" => "Looking for the Best Packers and Movers in Siliguri? Sewika offers trusted, affordable home and office relocation, safe packing and on-time delivery across Siliguri, Darjeeling and North Bengal. Call $phone."
            ),
            "Amarpur" => array(
                "title" => "Packers and Movers in Amarpur | Best & Trusted Shifting in Banka",
                "desc" => "Best Packers and Movers in Amarpur, Banka: house shifting, office relocation and car or bike transport to Bhagalpur, Patna and across India. Free quote. Call $phone."
            ),
            "Araria" => array(
                "title" => "Packers and Movers in Araria | Best & Trusted Relocation Services",
                "desc" => "Trusted Packers and Movers in Araria for house shifting, office relocation and vehicle transport along NH-27 to Purnia, Forbesganj, Siliguri and beyond. Call $phone."
            ),
            "Arrah" => array(
                "title" => "Packers and Movers in Arrah | Best & Trusted Shifting in Bhojpur",
                "desc" => "Best Packers and Movers in Arrah (Ara) for house shifting, office relocation and car or bike transport across Bhojpur, Patna and all of India. Free quote. Call $phone."
            ),
            "Arwal" => array(
                "title" => "Packers and Movers in Arwal | Best & Trusted Relocation Services",
                "desc" => "Trusted Packers and Movers in Arwal for door-to-door house shifting, office relocation and vehicle transport on NH-139 to Patna, Jehanabad and Gaya. Call $phone."
            ),
            "Asarganj" => array(
                "title" => "Packers and Movers in Asarganj | Best & Trusted Shifting in Munger",
                "desc" => "Best Packers and Movers in Asarganj, Munger: house shifting, office relocation and vehicle transport to Sultanganj, Bhagalpur, Munger and across India. Call $phone."
            ),
            "Aurangabad" => array(
                "title" => "Packers and Movers in Aurangabad, Bihar | Best & Trusted Shifting",
                "desc" => "Best Packers and Movers in Aurangabad, Bihar: house shifting, office relocation and vehicle transport on NH-19 to Gaya, Patna, Varanasi and all India. Call $phone."
            ),
            "Bagaha" => array(
                "title" => "Packers and Movers in Bagaha | Best & Trusted Shifting in West Champaran",
                "desc" => "Trusted Packers and Movers in Bagaha for house shifting, office relocation and car or bike transport to Bettiah, Gorakhpur, Patna and across India. Call $phone."
            ),
            "Bahadurganj" => array(
                "title" => "Packers and Movers in Bahadurganj | Best & Trusted Shifting in Kishanganj",
                "desc" => "Best Packers and Movers in Bahadurganj, Kishanganj: house shifting, office relocation and vehicle transport to Siliguri, Purnia, Kolkata and beyond. Call $phone."
            ),
            "Bairagnia" => array(
                "title" => "Packers and Movers in Bairagnia | Best & Trusted Shifting in Sitamarhi",
                "desc" => "Trusted Packers and Movers in Bairagnia (Bairgania), Sitamarhi: house shifting, office relocation and vehicle transport to Muzaffarpur, Patna and India. Call $phone."
            ),
            "Baisi" => array(
                "title" => "Packers and Movers in Baisi | Best & Trusted Shifting in Purnia",
                "desc" => "Best Packers and Movers in Baisi, Purnia: house shifting, office relocation and vehicle transport to Purnia, Dalkola, Siliguri, Kolkata and all India. Call $phone."
            ),
        );
        foreach ($seo as $k => $s) {
            if ($k == $city) {
                return $s;
            }
        }

        return array(
            'title' => "Packers and Movers in $city | $company",
            'desc' => "$company handles home shifting, office relocation and car or bike transport in $city. Professional packing, insured transit and a clear written quote. Call $phone."
        );
    }
    function city($state = 'Bihar', $city = 'Patna')
    {
        $this->load->module('home');
        $this->home->oldurl_to_newurl();
        $this->load->helper('text');
        $state = str_replace("_", " ", $state);
        $state = ucwords(str_replace("-", " ", $state));
        $city = str_replace("_", " ", $city);
        $city = urldecode(ucwords(str_replace("-", " ", $city)));
        /* Branch contact for this city. The whole directory — phone numbers,
           addresses, branch heads — lives in the company details block in
           application/third_party/MX/Controller.php, so a city that has no
           office of its own falls back to the head office automatically and
           nothing is hard-coded here. */
        $branch    = $this->branch_contact($city);
        $phone     = $branch["phone"];
        $phonehtml = $branch["phonehtml"];
        $address   = $branch["address"];

        // -------------------------------
        // NOW SEO WILL GET PHONE NUMBER
        // -------------------------------
        $seo = $this->get_title($city, $state, $phone, $address);

        $statelink = trim(preg_replace('/-+/', '-', preg_replace('/[^a-z0-9]+/i', '-', strtolower($state))), '-');
        $data = array(
            "city" => $city,
            "state" => $state,
            'img' => base_url('assets') . "/images/state/$statelink.jpg",
            "title" => $seo['title'],
            "phone" => $phone,
            "phonehtml" => $phonehtml,
            "address" => $address,
            "description" => $seo['desc'],
            "keywords" => "movers and packers in $city, Movers Packers $city, Movers near me $city, Packers and movers in $city, Moving companies near me $city, Movers $city, Packers and movers near me $city",
            "Removal companies in $city, Moving services in $city, Cheap movers in $city, Local movers in $city, Local moving companies in $city",
            "$city best moving companies, House movers $city, Packers movers $city, Moving services near $city, House removals $city, Cheap moving companies in $city",
            "Professional movers in $city, House movers near $city, Cheap movers $city, Best packers and movers in $city, Affordable movers $city, International movers from $city, International moving companies in $city",
            "module" => "packers_movers",
            "view_file" => "view_service",
        );
        echo Modules::run('template/layout2', $data);
    }
    /**
     * City page: packers-and-movers-in-{city}-{state}.
     *
     * The route hands over one slug with no separator between the city and
     * the state, and several states are themselves two words, so the split
     * can't be found with a regex alone (see the route comment in
     * routes.php). This tries each entry in $stateSlugs as a candidate
     * suffix and keeps the first one whose remainder is an actual city in
     * that state's data file, then hands off to city() to render the page
     * exactly as the old URL did.
     */
    function city_by_slug($slug)
    {
        // $slug is the first (and only) route parameter, and
        // $route['translate_uri_dashes'] — via MX_Router, which applies it to
        // the module/method/first-param segments — has already turned every
        // "-" in it into "_" before this method ever sees it. city() below
        // hits the same thing on its own first parameter, hence the same
        // fix-up there.
        $slug = str_replace('_', '-', strtolower((string) $slug));
        $slug = trim($slug, '-');

        foreach ($this->stateSlugs as $stateSlug) {
            $suffix = '-' . $stateSlug;
            if (substr($slug, -strlen($suffix)) !== $suffix) {
                continue;
            }
            $citySlug = substr($slug, 0, -strlen($suffix));
            $dataFile = "./application/modules/packers_movers/views/data/$stateSlug.php";
            if ($citySlug === '' || ! file_exists($dataFile)) {
                continue;
            }
            include $dataFile;
            $cityName = ucwords(str_replace('-', ' ', $citySlug));
            foreach ($cities as $ct) {
                if (strtolower(@$ct['nm']) === strtolower($cityName)) {
                    return $this->city($stateSlug, $citySlug);
                }
            }
        }

        redirect('error?Invalid+Request');
    }
    /**
     * Old city address: {city}-packers-movers-{state}. 301s straight to the
     * packers-and-movers-in-{city}-{state} page above instead of rendering
     * it, so old links and anything already indexed under the old address
     * keep working, but only the new address is ever linked to or crawled
     * from here on.
     */
    function city_old($citySlug, $stateSlug)
    {
        redirect("packers-and-movers-in-$citySlug-$stateSlug", 'location', 301);
    }
    function from_to($from = '', $to = '')
    {
        if (@$from && @$to) {
            $from = str_replace("_", " ", $from);
            $from = ucwords(str_replace("-", " ", $from));
            $to = str_replace("_", " ", $to);
            $to = ucwords(str_replace("-", " ", $to));
            $data['from'] = $from;
            $data['to'] = $to;
            $data['city'] = ucwords($from);
            $data['title'] = "Packers Movers from " . ucwords($from) . " to " . ucwords($to) . " , Sewika Packers and Movers";
            $data['company'] = "Sewika Packers and Movers";
            $data['description'] = "Book trusted Packers and Movers from $from to $to for safe home shifting, office relocation, car and bike transport. Get affordable moving charges, professional packing, secure transportation, and a free quote from Sewika Packers and Movers.";
            $data['img'] = base_url('assets') . "/img/logo/favicon.png";
            $data['module'] = "packers_movers";
            $data['view_file'] = "from_city_to_city";
            echo Modules::run('template/layout2', $data);
        } else {
            redirect("home/error");
        }
    }
}
