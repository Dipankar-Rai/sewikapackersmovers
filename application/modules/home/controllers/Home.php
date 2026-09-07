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
            redirect("packers-and-movers-in-indore-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bengaluru.php") {
            redirect("packers-and-movers-in-bangalore-karnataka", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bhopal.php") {
            redirect("packers-and-movers-in-bhopal-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bhubaneswar.php") {
            redirect("packers-and-movers-in-bhubaneswar-odisha", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chandigarh.php") {
            redirect("packers-and-movers-in-chandigarh-chandigarh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-shahdol.php") {
            redirect("packers-and-movers-in-shahdol-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chennai.php") {
            redirect("packers-and-movers-in-chennai-tamil-nadu", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-gwalior.php") {
            redirect("packers-and-movers-in-gwalior-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-hyderabad.php") {
            redirect("packers-and-movers-in-hyderabad-telangana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jabalpur.php") {
            redirect("packers-and-movers-in-jabalpur-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jaipur.php") {
            redirect("packers-and-movers-in-jaipur-rajasthan", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-katni.php") {
            redirect("packers-and-movers-in-katni-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-kolkata.php") {
            redirect("packers-and-movers-in-kolkata-west-bengal", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-lucknow.php") {
            redirect("packers-and-movers-in-lucknow-uttar-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-mumbai.php") {
            redirect("packers-and-movers-in-mumbai-maharashtra", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-nagpur.php") {
            redirect("packers-and-movers-in-nagpur-maharashtra", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-patna.php") {
            redirect("packers-and-movers-in-patna-bihar", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-raipur.php") {
            redirect("packers-and-movers-in-raipur-chhattisgarh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sirsa.php") {
            redirect("packers-and-movers-in-sirsa-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bhiwani.php") {
            redirect("packers-and-movers-in-bhiwani-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-thiruvanathpuram.php") {
            redirect("packers-and-movers-in-thiruvananthapuram-kerala", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-kohima.php") {
            redirect("packers-and-movers-in-kohima-nagaland", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jhansi.php") {
            redirect("packers-and-movers-in-jhansi-uttar-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sagar.php") {
            redirect("packers-and-movers-in-sagar-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bina.php") {
            redirect("packers-and-movers-in-bina-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-deori.php") {
            redirect("packers-and-movers-in-deori-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-damoh.php") {
            redirect("packers-and-movers-in-damoh-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-vidisha.php") {
            redirect("packers-and-movers-in-vidisha-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chhatarpur.php") {
            redirect("packers-and-movers-in-chhatarpur-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-tikamgarh.php") {
            redirect("packers-and-movers-in-tikamgarh-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-panna.php") {
            redirect("packers-and-movers-in-panna-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-satna.php") {
            redirect("packers-and-movers-in-satna-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rewa.php") {
            redirect("packers-and-movers-in-rewa-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-narsinghpur.php") {
            redirect("packers-and-movers-in-narsinghpur-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rajiv-chowk.php") {
            redirect("packers-and-movers-in-rajiv-chowk-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-dwarka.php") {
            redirect("packers-and-movers-in-dwarka-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rohini.php") {
            redirect("packers-and-movers-in-rohini-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-chhatarpur-delhi.php") {
            redirect("packers-and-movers-in-chhatarpur-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-mayur-vihar.php") {
            redirect("packers-and-movers-in-mayur-vihar-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-bahadurgarh.php") {
            redirect("packers-and-movers-in-bahadurgarh-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-manesar-haryana.php") {
            redirect("packers-and-movers-in-manesar-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-hisar-haryana.php") {
            redirect("packers-and-movers-in-hisar-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rewari-haryana.php") {
            redirect("packers-and-movers-in-rewari-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-panipat.php") {
            redirect("packers-and-movers-in-panipat-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-ashok-vihar-phase-2.php") {
            redirect("packers-and-movers-in-ashok-vihar-phase-2-delhi", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sector-49-gurgaon.php") {
            redirect("packers-and-movers-in-sector-49-gurgaon-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sector-15-gurgaon.php") {
            redirect("packers-and-movers-in-sector-15-gurgaon-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-sohna.php") {
            redirect("packers-and-movers-in-sohna-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-dlf-phase-1.php") {
            redirect("packers-and-movers-in-dlf-phase-1-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-dharuhera.php") {
            redirect("packers-and-movers-in-dharuhera-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-manesar.php") {
            redirect("packers-and-movers-in-manesar-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-palwal.php") {
            redirect("packers-and-movers-in-palwal-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-rohtak.php") {
            redirect("packers-and-movers-in-rohtak-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "packers-and-movers-in-jhajjar.php") {
            redirect("packers-and-movers-in-jhajjar-haryana", 'location', 301);
        } else if (@$this->uri->segment(1) == "jharkhand-packers-and-movers.php") {
            redirect("jharkhand", 'location', 301);
        } else if (@$this->uri->segment(1) == "nagaland-packers-and-movers.php") {
            redirect("nagaland", 'location', 301);
        } else if (@$this->uri->segment(1) == "sagar-packers-movers-indore") {
            redirect("packers-and-movers-in-sagar-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "damoh-packers-movers-sagar") {
            redirect("packers-and-movers-in-damoh-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "bina-packers-movers-sagar" || @$this->uri->segment(1) == "bina-packers-movers-indore") {
            redirect("packers-and-movers-in-bina-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "katni-packers-movers-sagar") {
            redirect("packers-and-movers-in-katni-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "chhatarpur-packers-movers-indore") {
            redirect("packers-and-movers-in-chhatarpur-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "jabalpur-packers-movers-sagar") {
            redirect("packers-and-movers-in-jabalpur-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "vidisha-packers-movers-sagar" || @$this->uri->segment(1) == "vidisha-packers-movers-indore") {
            redirect("packers-and-movers-in-vidisha-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "agar-packers-movers-indore") {
            redirect("packers-and-movers-in-agar-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "ashta-packers-movers-indore") {
            redirect("packers-and-movers-in-ashta-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "badnawar-packers-movers-indore") {
            redirect("packers-and-movers-in-badnawar-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "barwani-packers-movers-indore") {
            redirect("packers-and-movers-in-barwani-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "betma-packers-movers-indore") {
            redirect("packers-and-movers-in-betma-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "betul-packers-movers-indore") {
            redirect("packers-and-movers-in-betul-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "dewas-packers-movers-indore") {
            redirect("packers-and-movers-in-dewas-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "ujjain-packers-movers-indore") {
            redirect("packers-and-movers-in-ujjain-madhya-pradesh", 'location', 301);
        } else if (@$this->uri->segment(1) == "pune-packers-movers-pune") {
            redirect("packers-and-movers-in-pune-maharashtra", 'location', 301);
        } else if (@$this->uri->segment(1) == "vijay-nagar-packers-movers-jabalpur") {
            redirect("packers-and-movers-in-vijay-nagar-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "sindhi-colony-packers-movers-ujjain") {
            redirect("packers-and-movers-in-sindhi-colony-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "khurai-packers-movers-sagar") {
            redirect("packers-and-movers-in-khurai-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "ram-nagar-packers-movers-dewas") {
            redirect("packers-and-movers-in-ram-nagar-indore", 'location', 301);
        } else if (@$this->uri->segment(1) == "shivaji-nagar-packers-movers-pune") {
            redirect("packers-and-movers-in-shivaji-nagar-indore", 'location', 301);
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
                "packers-and-movers-in-ranchi.php" => "packers-and-movers-in-ranchi-jharkhand",
                "all-india-packers-and-movers.php" => "our-location",


            );

            if (array_key_exists($old, $redirects)) {
                redirect($redirects[$old], 'location', 301);
            }
        }
    }

}
