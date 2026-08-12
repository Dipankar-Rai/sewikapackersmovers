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
    function get_title($city, $state, $phone, $address)
    {
        $seo = array(
            "Bhopal" => array(
                // "title" => "Packers and Movers Bhopal: Household & Office Shifting | Call $phone",
                // "desc" => "We are best packers movers in $city as we offers good Packing Moving services in $city including home, car/bike shifting, call $phone."
                "title" => "Packers and Movers in Bhopal, MP | Home, Office & Vehicle Shifting",
                "desc" => "Trusted packers and movers in Bhopal for home, office, car and bike transport. Get safe packing, insured and transparent pricing. Call 9669453460."
            ),
        );
        foreach ($seo as $k => $s) {
            if ($k == $city) {
                return $s;
            }
        }
        //edit by Arshad 15-11-2024
        return array(
            'title' => "VP Max Packers Movers in $city Packing Moving specialist $phone",
            'desc' => "We are best packers movers in $city as we offers good Packing Moving services in $city including home, car/bike shifting, call $phone."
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
        $phone = "";
        $phonehtml = "";
        $address = "";

        if (in_array($city, ["Indore"])) {
            $phone = "9669453460";
            $address = "Phase No.1, RH 517, Scheme No. 78, Pink City, Indore, Madhya Pradesh 452010";
        } elseif (in_array($state, ["Indore"])) {
            $phone = "9669453460";
            $address = "Phase No.1, RH 517, Scheme No. 78, Pink City, Indore, Madhya Pradesh 452010";
        } elseif (in_array($city, ["Bhopal"])) {
            $phone = "9630153460";
            $address = "Office No. 542, Rajadhani Paras City, Transport Nagar, Patel Nagar, Kokta, Bhopal, Madhya Pradesh 462022";
        } elseif (in_array($city, ["Sagar"])) {
            $phone = "9669453460";
            $address = "Ground floor, Shop 2, JL Institute of study center, Tilak Ganj, Ward 14, Sagar, Madhya Pradesh 470002";
        } elseif (in_array($city, ["Jabalpur"])) {
            $phone = "9993603460";
            $address = "1355, Kanchan Vihar, Vijay Nagar, Jabalpur, Raksha, Madhya Pradesh 482002";
        } elseif (in_array($city, ["Damoh"])) {
            $phone = "9630483460";
            $address = "Shop No 22, Rd, near SBI Bank, Naka, Killai, Jabalpur, Madhya Pradesh 470661";
        } elseif (in_array($city, ["Katni"])) {
            $phone = "9630483460";
            $address = "Shop No 2, near SBI ATM, Jharra Tikuriya, Katni, Madhya Pradesh 483501";
        } elseif (in_array($state, ["Madhya Pradesh"]) && in_array($city, ["Chhatarpur"])) {
            $phone = "9993983460";
            $address = "Office No 530, Suncity Colony, Ramji Nagar, Chhatarpur, Kanti, Madhya Pradesh 471001";
        } elseif (in_array($city, ["Gwalior"])) {
            $phone = "9752383460";
            $address = "Shop No.8, City Center, Jiwaji University, Mahalgaon, Gwalior, Madhya Pradesh 474011";
        } elseif (in_array($city, ["Bina"])) {
            $phone = "9109083460";
            $address = "Shop No.5, Malkhedi Railway Station Rd, Chitrakoot, Bina, Bina Railway Colony, Madhya Pradesh 470113";
        } elseif (in_array($city, ["Tikamgarh"])) {
            $phone = "9993983460";
            $address = "Shop No. 11, State Bank, Kile Ka Maidan, near Anand Lodge, Tikamgarh, Madhya Pradesh 472001";
        } elseif (in_array($city, ["Bahadurgarh"])) {
            $phone = "9109063460";
            $address = "422, Shiv Chowk, near Shiv Mandir, Kailash Colony, Bahadurgarh, Haryana 124507";
        } elseif (in_array($city, ["Rewari"])) {
            $phone = "9034921515";
            $address = "Shop No.25 , Ground Floor, New Balaji market, beside BMG Mall, New Colony, Rewari, Haryana 123401";
        } elseif (in_array($city, ["Manesar"])) {
            $phone = "9109063460";
            $address = "Shop No 52, opposite Bal Bharti School, Sector 1, Manesar, Gurugram, Haryana 122052";
        } elseif (in_array($city, ["Gurugram"])) {
            $phone = "9870104515";
            $address = "Plot No. 5, Gali Number 1, near CRPF Camp Chowk, Shiv Vihar, Sector 12, Gurugram, Haryana 122001";
        } elseif (in_array($city, ["Sector 53"])) {
            $phone = "9109063460";
            $address = "Shop No.33, Golf Course Rd, near South Point Mall, Parsvnath Exotica, Sector 53, Gurugram, Haryana 122011";
        } elseif (in_array($state, ["Delhi"]) && in_array($city, ["Chhatarpur"])) {
            $phone = "9034951515";
            $address = "Shop No 44, D-87, near Chattarpur Enclave, Chhatarpur Enclave Phase 2, Chattarpur Enclave, Chhatarpur, New Delhi, Delhi 110074";
        } elseif (in_array($state, ["Maharashtra"])) {
            $phone = "9671113460";
            $address = "Shop No 52, opposite Bal Bharti School, Sector 1, Manesar, Gurugram, Haryana 122052";
        } elseif (in_array($city, ["Chandigarh"])) {
            $phone = "9630263460";
            $address = "Plot No. -15, Sector-26 Transport Nagar, Chandigarh -160101 <br> Branch Head: Mr. Amit Kumar";
        } elseif (in_array($city, ["Bangalore"])) {
            $phone = "9379005001";
            $address = "Sy.No.65/1 Heggadadevanapura Village, Dasanapura Hobli, Bangalore North Taluk - 562162 <br> Branch Head: Mr. Sandeep Kumar";
        } elseif (in_array($city, ["Ghaziabad"])) {
            $phone = "9810666641";
            $address = "First floor, shop no-36, Orbit plaza, Crossings Republik, Ghaziabad, Uttar Pradesh 201016 <br> Branch Head: Mr. Pankaj Sir";
        } elseif (in_array($city, ["Pune"])) {
            $phone = "9671113460";
            $address = "House No. 35, Niranjan Madhav Rd, Shaniwar Peth, Pune, Maharashtra 411030";
        } else {
            $phone = "9669453460";
            $address = "Phase No.1, RH 517, Scheme No. 78, Pink City, Indore, Madhya Pradesh 452010";
        }

        $phonehtml = ($phone != "") ? "tel:" . $phone : "";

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
            $data['title'] = "Packers Movers from " . ucwords($from) . " to " . ucwords($to) . " , VP Max Packers and Movers";
            $data['company'] = "Vp Max Packers and Movers";
            $data['description'] = "Book trusted Packers and Movers from $from to $to for safe home shifting, office relocation, car and bike transport. Get affordable moving charges, professional packing, secure transportation, and a free quote from VP Max Packers and Movers.";
            $data['img'] = base_url('assets') . "/img/logo/favicon.png";
            $data['module'] = "packers_movers";
            $data['view_file'] = "from_city_to_city";
            echo Modules::run('template/layout2', $data);
        } else {
            redirect("home/error");
        }
    }
}
