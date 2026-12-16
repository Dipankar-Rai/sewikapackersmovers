<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'home';
$route['404_override'] = 'home/error';
$route['sitemap\.xml'] = 'template/sitemap';   // built live from the page, location and city lists
$route['search'] = 'home/search';
$route["photo-gallery"]="gallery/photo_gallery";
$route["video-gallery"]="gallery/video_gallery";
$route["(:any).htm"]="home/error";
$route["infrastructure"]="about/infrastructure";
$route["why-choose-us"]="about/choose";
$route["mission-and-vision"]="about/mission";
$route["faqs"]="about/faq";
$route["privacy-and-policy"]="about/privacy";
$route["terms-and-conditions"]="about/terms";
$route["disclaimer"]="about/disclaimer";
$route["refund-policy"]="about/refund";
$route["certificates"]="about/certificate";
$route["payment-mode"]="about/payment";

$route["branch-address"]="about/branch";
$route["iba-approved-packers"]="about/iba";
$route["avoid-fraud-packers-and-movers"]="about/fraud";
$route["home-relocation"]="services/homeRelocation";
$route["courier-and-cargo"]="services/courier";
$route["luggage-delivery"]="services/luggage";
$route["goods-insurance"]="services/insurance";
$route["office-shifting"]="services/office";
$route["car-transportation-service"]="services/car";
$route["bike-transportation-service"]="services/bike";
$route["domestic-shifting"]="services/domestic";
$route["international-shifting"]="services/international";
$route["household-shifting"]="services/household";
$route["loading-and-unloading"]="services/loading";
$route["local-shifting"]="services/localshifting";
$route["warehouse-and-storage-services"]="services/warehouse";
$route["our-location"]="packers_movers/state";
$route["packers-movers-(:any)-india"]="packers_movers/state_services/$1";
$route["packers-and-movers-indore"]="services/packers_indore";

/* City page. Canonical address: packers-and-movers-in-{city}-{state}. The
   two slugs have no separator between them, and several states are
   themselves two words ("madhya-pradesh", "west-bengal", ...), so the split
   can't be done by the router with a second wildcard — it's resolved in
   Packers_movers::city_by_slug() against the known state list instead.
   [a-z0-9-]+ (rather than :any) also keeps this route from swallowing the
   legacy "packers-and-movers-in-*.php" URLs that Home::oldurl_to_newurl()
   still handles — those contain a literal "." that this pattern excludes. */
$route["packers-and-movers-in-([a-z0-9-]+)"] = "packers_movers/city_by_slug/$1";

// Old city address. Kept working as a permanent redirect to the one above —
// see Packers_movers::city_old().
// $route["(:any)-packers-movers-(:any)"]="packers_movers/city/$2/$1";
$route["(:any)-packers-movers-(:any)"]="packers_movers/city_old/$1/$2";
$route["bihar"]="packers_movers/state_services/bihar";
$route["gurugram"]="packers_movers/state_services/gurugram";
$route["madhya-pradesh"]="packers_movers/state_services/madhya-pradesh";
$route["haryana"]="packers_movers/state_services/haryana";
$route["telangana"]="packers_movers/state_services/telangana";
$route["uttar-pradesh"]="packers_movers/state_services/uttar-pradesh";
$route["nagaland"]="packers_movers/state_services/nagaland";
$route["delhi"]="packers_movers/state_services/delhi";
$route["jharkhand"]="packers_movers/state_services/jharkhand";
$route["maharashtra"] = "packers_movers/state_services/maharashtra";
$route["kerala"] = "packers_movers/state_services/kerala";
$route["tamil-nadu"] = "packers_movers/state_services/tamil-nadu";
$route["west-bengal"] = "packers_movers/state_services/west-bengal";
$route["karnataka"] = "packers_movers/state_services/karnataka";
$route["odisha"] = "packers_movers/state_services/odisha";
$route["rajasthan"] = "packers_movers/state_services/rajasthan";
$route["chandigarh"] = "packers_movers/state_services/chandigarh";
$route["bihar"] = "packers_movers/state_services/bihar";
$route["chhattisgarh"] = "packers_movers/state_services/chhattisgarh";
$route["indore"] = "packers_movers/state_services/indore";
$route["ujjain"] = "packers_movers/state_services/ujjain";
$route["dewas"] = "packers_movers/state_services/dewas";
$route["sagar"] = "packers_movers/state_services/sagar";
$route["jabalpur"] = "packers_movers/state_services/jabalpur";
$route["pune"] = "packers_movers/state_services/pune";
$route["nagpur"] = "packers_movers/state_services/nagpur";
$route["wardha"] = "packers_movers/state_services/wardha";
$route["mumbai"] = "packers_movers/state_services/mumbai";
$route["bhopal"] = "packers_movers/state_services/bhopal";
$route["ghaziabad"] = "packers_movers/state_services/ghaziabad";
$route["gujarat"] = "packers_movers/state_services/gujarat";

$route["packers-movers-from-(:any)-to-(:any)"] = "packers_movers/from_to/$1/$2";
$route['translate_uri_dashes'] = TRUE;
$route["international-service-in-(:any)"]="slimcity/international/$1";
$route["car-transportation-in-(:any)"]="slimcity/carshifting/$1";
$route["bike-relocation-service-in-(:any)"]="slimcity/bikeshifting/$1";
$route["pet-transport-service-in-(:any)"]="slimcity/pet/$1";
$route["domestic-shifting-service-in-(:any)"]="slimcity/domestic/$1";
$route["single-item-transport-service-in-(:any)"]="slimcity/single/$1";
$route["local-packers-and-movers-in-(:any)"]="slimcity/local/$1";
$route["home-shifting-in-(:any)"]="slimcity/home/$1";
$route["office-shifting-in-(:any)"]="slimcity/office/$1";
$route["iba-approved-packers-in-(:any)"] = "slimcity/iba/$1";
?>