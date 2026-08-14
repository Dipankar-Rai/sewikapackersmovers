<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Packers_movers extends MX_Controller
{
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
            "Bhopal" => array(
                "title" => "Packers and Movers in Bhopal, MP | Home, Office & Vehicle Shifting",
                "desc" => "Trusted packers and movers in Bhopal for home, office, car and bike transport. Safe packing, insured transit and transparent pricing. Call $phone."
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
