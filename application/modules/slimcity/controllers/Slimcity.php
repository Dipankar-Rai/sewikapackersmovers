<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class Slimcity extends MX_Controller
{
	function home($city = '', $state = "Chandigarh")
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Home Shifting Packers service in $city";
		$data['description'] = "We offer quick, safe, and budget-friendly relocation services in $city. With a skilled team familiar with $city's specific moving needs, we ensure a hassle-free and efficient shifting process.";
		$data['keywords'] = "Home Relocation service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "home";
		echo Modules::run('template/layout2', $data);
	}
	function iba($city = '', $state = "")
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "IBA Approved Packers Movers in $city | Call +91 " . $this->comp['phone'];
		$data['description'] = "Indian Banks Association (IBA) certified Packers and Movers in $city by Sewika Packers and Movers - offering trusted, safe, and hassle-free relocation solutions tailored to your every shifting need.";
		$data['keywords'] = "IBA Approved Packers and Movers in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "iba";
		echo Modules::run('template/layout2', $data);
	}
	function office($city = '', $state = "")
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "$city Office Moving and Shifting service";
		$data['description'] = "Sewika Packers and Movers is the trusted relocators for office relocation in $city. We ensure timely delivery and safe handling for a smooth, hassle-free move.";
		$data['keywords'] = "Office Moving service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "office";
		echo Modules::run('template/layout2', $data);
	}
	function packingmoving($city = '', $state = "")
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Packing Moving service in $city";
		$data['description'] = "In $city, our dedicated professionals prioritize the safety of your belongings. We employ advanced packing techniques to safeguard your items during transit.";
		$data['keywords'] = "Packing Moving service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "packingmoving";
		echo Modules::run('template/layout2', $data);
	}
	function loadingunloading($city = '', $state = "")
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Loading and Unloading service in $city";
		$data['description'] = "Call us for any kinds of Loading and Unloading services in $city to all over India.";
		$data['keywords'] = "Loading and Unloading service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "loadingunloading";
		echo Modules::run('template/layout2', $data);
	}
	function bikeshifting($city = '', $state = ""): void
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Bike Shifting service in $city | Best Bike Transport $city";
		$data['description'] = "In $city, we provide expert bike shifting using modern equipment and safe handling methods to ensure secure, damage-free transport of your two-wheeler every time.";
		$data['keywords'] = "Bike Shifting service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "bikeshifting";
		echo Modules::run('template/layout2', $data);
	}
	function carshifting($city = '', $state = ""): void
	{
		if ($city == "coimbature") {
			redirect("car-transportation-in-coimbatore", 301);
		}
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Best Car Shifting in $city | Affordable Car Transport Services";
		$data['description'] = "$city residents trust us for affordable and secure car transport solutions. Whether you're relocating within $city or to another city, our expert team ensures hassle-free, on-time vehicle delivery.";
		$data['keywords'] = "Car Shifting service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "carshifting";
		echo Modules::run('template/layout2', $data);
	}
	function warehousing($city = '', $state = "")
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Warehousing service in $city";
		$data['description'] = "Call us for any kinds of Warehousing services in $city to all over India.";
		$data['keywords'] = "Warehousing service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "warehousing";
		echo Modules::run('template/layout2', $data);
	}
	function insurance($city = '', $state = "")
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Goods Insurance service in $city";
		$data['description'] = "Call us for any kinds of Insurance services in $city to all over India.";
		$data['keywords'] = "Insurance service in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "insurance";
		echo Modules::run('template/layout2', $data);
	}
	function Courier($city = '', $state = "Chandigarh"): void
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Courier service from $city to all Over India";
		$data['description'] = "Sewika Packers and Movers is the trusted company for courier services in $city. With affordable pricing and unmatched convenience, we are the top choice for reliable and efficient shipping in $city.";
		$data['keywords'] = "Courier services in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "courier";
		echo Modules::run('template/layout2', $data);
	}
	function international($city = '', $state = "Chandigarh"): void
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "International Packers and Movers from $city | IBA Approved | Sewika Packers";
		$data['description'] = "Looking for international packers and movers from $city? Sewika Packers offers IBA approved, safe & affordable relocation with door-to-door services globally, insurance & fast delivery. Get a free quote today!";
		$data['keywords'] = "International services in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "international";
		echo Modules::run('template/layout2', $data);
	}
	function pet($city = '', $state = "Chandigarh"): void
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Best Pet Relocation Services in $city | Safe & Reliable Relocation";
		$data['description'] = "Looking for safe and professional pet transportation in $city? SEWIKA offers secure, environmentally-friendly, and affordable pet relocation services across India. We ensure your pets travel with comfort, care, and expert supervision.";
		$data['keywords'] = "Pet Transportation services in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "pet";
		echo Modules::run('template/layout2', $data);
	}
	function domestic($city = '', $state = "Chandigarh"): void
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Best Domestic Relocation Services in $city | Safe & Affordable Moving";
		$data['description'] = "Looking for reliable domestic relocation services in $city? Sewika Packers and Movers offers safe, efficient, and affordable home shifting solutions across India. Our expert movers ensure smooth and hassle-free domestic moves with complete care.";
		$data['keywords'] = "domestic shifting services in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "domestic";
		echo Modules::run('template/layout2', $data);
	}
	function single($city = '', $state = "Chandigarh"): void
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Single Item Transport Service in $city | Quick & Affordable Delivery";
		$data['description'] = "Need to move a single item in $city? Sewika Packers and Movers provides quick, safe, and affordable single item transport services. Whether it’s furniture, appliances, or fragile goods, we ensure secure and timely delivery with utmost care.";
		$data['keywords'] = "Single item transport services in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "single";
		echo Modules::run('template/layout2', $data);
	}
	function local($city = '', $state = "Chandigarh"): void
	{
		$this->load->helper('text');
		$state = str_replace("_", " ", $state);
		$state = ucwords(str_replace("-", " ", $state));
		$city = str_replace("_", " ", $city);
		$city = ucwords(str_replace("-", " ", $city));

		$data['city'] = $city;
		$data['state'] = $state;
		//     	$data['img']=base_url('assets')."/img/umbrella.jpg";
		$data['title'] = "Local Packers and Movers in $city | Trusted & Affordable Shifting Service";
		$data['description'] = "Looking for reliable local packers and movers in $city? Sewika Packers and Movers offers fast, safe, and budget-friendly local shifting services. From household items to furniture and appliances, we ensure secure and hassle-free relocation within the city.";
		$data['keywords'] = "local packers and movers in $city";
		$data['module'] = "slimcity";
		$data['view_file'] = "local";
		echo Modules::run('template/layout2', $data);
	}
}
