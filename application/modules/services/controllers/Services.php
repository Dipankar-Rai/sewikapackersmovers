<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
class Services extends MX_Controller
{

function office()
{
    $data['title'] = "Office Shifting Services | Sewika Packers and Movers";
    $data['description'] = "Reliable office relocation services by Sewika Packers and Movers. We handle packing, transport, and setup of workstations with minimal business disruption.";
    $data['module'] = "services";
    $data['view_file'] = "office";
    echo Modules::run('template/layout2', $data);
}

function car()
{
    $data['title'] = "Car Transportation Services | Sewika Packers and Movers";
    $data['description'] = "Sewika Packers and Movers offers secure, door-to-door car transportation services across India. Safe vehicle shifting by experts with insurance and timely delivery.";
    $data['module'] = "services";
    $data['view_file'] = "car";
    echo Modules::run('template/layout2', $data);
}

function loading()
{
    $data['title'] = "Loading and Unloading Services | Sewika Packers and Movers";
    $data['description'] = "Get safe and professional loading and unloading services by Sewika Packers and Movers for home, office, and commercial shifting across India.";
    $data['module'] = "services";
    $data['view_file'] = "loading";
    echo Modules::run('template/layout2', $data);
}

function household()
{
    $data['title'] = "Household Shifting Services | Sewika Packers and Movers";
    $data['description'] = "Sewika Packers and Movers offers fast, safe, and affordable household shifting services across India. Professional packing, loading, and transport for worry-free relocation.";
    $data['module'] = "services";
    $data['view_file'] = "household";
    echo Modules::run('template/layout2', $data);
}

function domestic()
{
    $data['title'] = "Domestic Shifting Services | Sewika Packers and Movers";
    $data['description'] = "Sewika Packers and Movers offers fast, safe, and affordable domestic shifting services across India. Trusted relocation for homes and offices—door-to-door service.";
    $data['module'] = "services";
    $data['view_file'] = "domestic";
    echo Modules::run('template/layout2', $data);
}
function localshifting()
{
    $data['title'] = "Local Shifting Services | Sewika Packers and Movers";
    $data['description'] = "Quick and affordable local shifting by Sewika Packers and Movers. Safe home and office relocation within your city with packing, loading, and fast delivery.";
    $data['module'] = "services";
    $data['view_file'] = "localshifting";
    echo Modules::run('template/layout2', $data);
}
function warehouse()
{
    $data['title'] = "Storage & Warehousing Services | Sewika Packers and Movers";
    $data['description'] = "Secure short- and long-term storage services by Sewika Packers and Movers. 24/7 CCTV, fire safety, and inventory tracking. Flexible plans for homes and businesses.";
    $data['module'] = "services";
    $data['view_file'] = "warehouse";
    echo Modules::run('template/layout2', $data);
}
function bike()
{
    $data['title'] = "bike Transportation Services | Sewika Packers and Movers";
    $data['description'] = "Sewika Packers and Movers offers safe and reliable bike transportation across India. Door-to-door vehicle shipping with trained staff and transit insurance. Get a free quote!";
    $data['module'] = "services";
    $data['view_file'] = "bike";
    echo Modules::run('template/layout2', $data);
}
function international()
{
    $data['title'] = "International Shifting Services | Sewika Packers and Movers";
    $data['description'] = "Sewika Packers and Movers offers secure and efficient international shifting services. Global relocation made easy with expert packing, customs clearance & delivery.";
    $data['module'] = "services";
    $data['view_file'] = "international";
    echo Modules::run('template/layout2', $data);
}
function packers_indore()
{
    $this->load->database();

    /* Indore branch contact, from the directory in MX/Controller.php. */
    $branch    = $this->branch_contact('indore');
    $phone     = $branch['phone'];
    $company   = $this->comp['company3'];

    $data['title'] = "Packers and Movers in Indore | Call $phone | $company";
    $data['description'] = "$company offers reliable packers and movers services in Indore. Call $phone for expert packing, safe transport and timely delivery.";
    $data['phone'] = $phone;
    $data['phonehtml'] = $branch['phonehtml'];
    $data['address'] = $branch['address'];
    $data['branchperson'] = $branch['person'];
    $data['module'] = "services";
    $data['view_file'] = "packers_indore";
    echo Modules::run('template/layout2', $data);
    

}
}