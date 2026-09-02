<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); ?>
<?php
class Home extends MX_Controller
{
    function error()
    {
        // Handles legacy .php URLs first: those 301 away and never reach the
        // status header below.
        $this->oldurl_to_newurl();

        // Send a real 404. Without this the error page is served with HTTP 200,
        // which Google treats as a "soft 404" — it indexes the error page as a
        // genuine one, and every mistyped URL becomes a thin duplicate page
        // competing with the real content.
        $this->output->set_status_header(404);

        $data['title'] = "Page Not Found | " . $this->comp['company3'];
        $data['description'] = "Error Page";
        $data['module'] = "home";
        $data['view_file'] = "error";
        echo Modules::run('template/layout2', $data);
    }
    function search()
    {
        $data['title'] = "Search | Sewika Packers and Movers";
        $data['description'] = "Find packing and moving services near you with Sewika. Get an instant quote and reliable relocation across India.";
        $data['module'] = "home";
        $data['view_file'] = "search";
        echo Modules::run('template/layout2', $data);
    }
    function index()
    {
        $data['title'] = "Sewika Packers and Movers | Safe, On-Time Relocation Across India";
        $data['description'] = "Household, office and vehicle relocation with professional packing, insured transit and fixed, itemised pricing. Get a free quote from Sewika Packers and Movers.";
        $data['keywords'] = "Packers and Movers, Moving Services, Relocation Services, Household Shifting, Office Relocation, Local Movers, Long-Distance Moving, Home Relocation, Professional Movers, Packing Services, Moving Company, Storage Services, Furniture Movers, Car Transportation, Bike Transportation, Movers Near Me, Affordable Moving Services, Residential Movers, Commercial Movers, Moving Solutions,Safe Relocation, Logistics Services, Reliable Movers";
        $data['module'] = "home";
        $data['view_file'] = "home";
        echo Modules::run('template/layout1', $data);
    }
    public function oldurl_to_newurl()
    {
        if (@$this->uri->segment(1) == "car-and-bike-transportation.php") {
            redirect("car-transportation-service", 'location', 301);
        } else if (@$this->uri->segment(1) == "domestic-and-international-shifting.php") {
            redirect("international-shifting", 'location', 301);
        } else if (@$this->uri->segment(1) == "gallery.php") {
            redirect("photo-gallery", 'location', 301);
        } else if (@$this->uri->segment(1) == "avoid-froud-packers-and-movers.php") {
            redirect("avoid-fraud-packers-and-movers", 'location', 301);
        } else if (@$this->uri->segment(1) == "locations.php") {
            redirect("branch-address", 'location', 301);
        } else if (@$this->uri->segment(1) == "contact.php") {
            redirect("contacts", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-indore.php") {
            redirect("indore-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bengaluru.php") {
            redirect("bangalore-packers-movers-karnataka", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bhopal.php") {
            redirect("bhopal-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bhubaneswar.php") {
            redirect("bhubaneswar-packers-movers-odisha", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chandigarh.php") {
            redirect("chandigarh-packers-movers-chandigarh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-shahdol.php") {
            redirect("shahdol-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chennai.php") {
            redirect("chennai-packers-movers-tamil-nadu", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-gwalior.php") {
            redirect("gwalior-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-hyderabad.php") {
            redirect("hyderabad-packers-movers-telangana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jabalpur.php") {
            redirect("jabalpur-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jaipur.php") {
            redirect("jaipur-packers-movers-rajasthan", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-katni.php") {
            redirect("katni-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-kolkata.php") {
            redirect("kolkata-packers-movers-west-bengal", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-lucknow.php") {
            redirect("lucknow-packers-movers-uttar-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-mumbai.php") {
            redirect("mumbai-packers-movers-maharashtra", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-nagpur.php") {
            redirect("nagpur-packers-movers-maharashtra", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-patna.php") {
            redirect("patna-packers-movers-bihar", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-raipur.php") {
            redirect("raipur-packers-movers-chhattisgarh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sirsa.php") {
            redirect("sirsa-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bhiwani.php") {
            redirect("bhiwani-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-thiruvanathpuram.php") {
            redirect("thiruvananthapuram-packers-movers-kerala", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-kohima.php") {
            redirect("kohima-packers-movers-nagaland", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jhansi.php") {
            redirect("jhansi-packers-movers-uttar-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sagar.php") {
            redirect("sagar-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bina.php") {
            redirect("bina-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-deori.php") {
            redirect("deori-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-damoh.php") {
            redirect("damoh-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-vidisha.php") {
            redirect("vidisha-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chhatarpur.php") {
            redirect("chhatarpur-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-tikamgarh.php") {
            redirect("tikamgarh-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-panna.php") {
            redirect("panna-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-satna.php") {
            redirect("satna-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rewa.php") {
            redirect("rewa-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-narsinghpur.php") {
            redirect("narsinghpur-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rajiv-chowk.php") {
            redirect("rajiv-chowk-packers-movers-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-dwarka.php") {
            redirect("dwarka-packers-movers-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rohini.php") {
            redirect("rohini-packers-movers-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chhatarpur-delhi.php") {
            redirect("chhatarpur-packers-movers-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-mayur-vihar.php") {
            redirect("mayur-vihar-packers-movers-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bahadurgarh.php") {
            redirect("bahadurgarh-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-manesar-haryana.php") {
            redirect("manesar-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-hisar-haryana.php") {
            redirect("hisar-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rewari-haryana.php") {
            redirect("rewari-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-panipat.php") {
            redirect("panipat-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-ashok-vihar-phase-2.php") {
            redirect("ashok-vihar-phase-2-packers-movers-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sector-49-gurgaon.php") {
            redirect("sector-49-gurgaon-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sector-15-gurgaon.php") {
            redirect("sector-15-gurgaon-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sohna.php") {
            redirect("sohna-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-dlf-phase-1.php") {
            redirect("dlf-phase-1-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-dharuhera.php") {
            redirect("dharuhera-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-manesar.php") {
            redirect("manesar-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-palwal.php") {
            redirect("palwal-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rohtak.php") {
            redirect("rohtak-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jhajjar.php") {
            redirect("jhajjar-packers-movers-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "jharkhand-packers-and-movers.php") {
            redirect("jharkhand", 'location', 301);
        } else if (@$this->uri->segment(1) == "nagaland-packers-and-movers.php") {
            redirect("nagaland", 'location', 301);
        } else if (@$this->uri->segment(1) == "sagar-packers-movers-indore") {
            redirect("sagar-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "damoh-packers-movers-sagar") {
            redirect("damoh-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "bina-packers-movers-sagar" || @$this->uri->segment(1) == "bina-packers-movers-indore") {
            redirect("bina-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "katni-packers-movers-sagar") {
            redirect("katni-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "chhatarpur-packers-movers-indore") {
            redirect("chhatarpur-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "jabalpur-packers-movers-sagar") {
            redirect("jabalpur-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "vidisha-packers-movers-sagar" || @$this->uri->segment(1) == "vidisha-packers-movers-indore") {
            redirect("vidisha-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "agar-packers-movers-indore") {
            redirect("agar-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "ashta-packers-movers-indore") {
            redirect("ashta-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "badnawar-packers-movers-indore") {
            redirect("badnawar-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "barwani-packers-movers-indore") {
            redirect("barwani-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "betma-packers-movers-indore") {
            redirect("betma-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "betul-packers-movers-indore") {
            redirect("betul-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "dewas-packers-movers-indore") {
            redirect("dewas-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "ujjain-packers-movers-indore") {
            redirect("ujjain-packers-movers-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "pune-packers-movers-pune") {
            redirect("pune-packers-movers-maharashtra", 'location', 301);
        } else if (@$this->uri->segment(1) == "vijay-nagar-packers-movers-jabalpur") {
            redirect("vijay-nagar-packers-movers-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "sindhi-colony-packers-movers-ujjain") {
            redirect("sindhi-colony-packers-movers-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "khurai-packers-movers-sagar") {
            redirect("khurai-packers-movers-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "ram-nagar-packers-movers-dewas") {
            redirect("ram-nagar-packers-movers-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "shivaji-nagar-packers-movers-pune") {
            redirect("shivaji-nagar-packers-movers-indore", 'location', 301);
        } else {

            $old = @$this->uri->segment(1);

            $redirects = array(

                // Household & Office
                "household-shifting.php" => "household-shifting",
                "office-shifting.php" => "office-shifting",
                "about.php" => "about",
                "refund-policy.html" => "refund-policy",
                "loading-and-unloading.php" => "loading-and-unloading",
                "local-shifting.php" => "local-shifting",
                "warehouse-and-storage-services.php" => "warehouse-and-storage-services",
                "telangana-packers-and-movers.php" => "telangana",
                "delhi-packers-and-movers.php" => "delhi",
                "madhya-pradesh-packers-and-movers.php" => "madhya-pradesh",
                "packers-and-movers-in-ranchi.php" => "ranchi-packers-movers-jharkhand",
                "all-india-packers-and-movers.php" => "our-location",


            );

            if (array_key_exists($old, $redirects)) {
                redirect($redirects[$old], 'location', 301);
            }
        }
    }

}
