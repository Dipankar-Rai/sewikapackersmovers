<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class About extends MX_Controller
{

    function index()
    {
        $data['title'] = "About Sewika Packers and Movers | India's Trusted Relocation Experts";
        $data['description'] = "Learn about Sewika Packers and Movers—India's leading relocation company offering safe, affordable, and professional packing and moving services across major cities.

";
        $data['module'] = "about";
        $data['view_file'] = "about";
        echo Modules::run('template/layout2', $data);
    }

    function choose()
    {
        $data['title'] = "Why Choose Sewika Packers and Movers | Top Reasons to Trust Us for Your Move";
        $data['description'] = "Discover the top reasons to choose Sewika Packers and Movers for your relocation needs. We offer safe, affordable, and professional packing and moving services across major cities in India.";
        $data['module'] = "about";
        $data['view_file'] = "choose";
        echo Modules::run('template/layout2', $data);
    }

    function certificate()
    {
        $data['title'] = "Certifications and Govt. Verified Documents | Sewika Packers and Movers";
        $data['description'] = "View Sewika Packers and Movers company certificates, GST registration, transport documents, and verified business credentials. Trusted packers and movers with secure and professional relocation services across India.";
        $data['module'] = "about";
        $data['view_file'] = "certificate";
        echo Modules::run('template/layout2', $data);
    }
    /**
     * /branch-address — retired.
     *
     * This page was nothing but the All India branch directory, which has been
     * removed. The URL is kept and permanently redirected rather than deleted,
     * so anything already linking to or indexing it lands on the page that now
     * answers the same question — where we operate.
     */
    function branch()
    {
        redirect('our-location', 'location', 301);
    }
    function fraud()
    {
        $data['title'] = "Be Aware of Online Fraud | Sewika Packers and Movers";
        $data['description'] = "Protect yourself from online scams. Sewika Packers and Movers shares tips to identify fake movers, avoid fraud, and ensure secure relocation services. Stay safe—stay informed.";
        $data['module'] = "about";
        $data['view_file'] = "fraud";
        echo Modules::run('template/layout2', $data);
    }
    function mission()
    {
        $data['title'] = "Our Mission | Sewika Packers and Movers";
        $data['description'] = "Learn about the mission of Sewika Packers and Movers. We are committed to safe packing, timely delivery, transparent pricing, and reliable relocation services for homes and offices.";
        $data['module'] = "about";
        $data['view_file'] = "mission";
        echo Modules::run('template/layout2', $data);
    }

    function faq()
    {
        $data['title'] = "Frequently Asked Questions | Sewika Packers and Movers";
        $data['description'] = "Find answers to common questions about packing, moving charges, safety, insurance, house shifting, office relocation, and vehicle transport with Sewika Packers and Movers.";
        $data['module'] = "about";
        $data['view_file'] = "faq";
        echo Modules::run('template/layout2', $data);
    }
    function iba()
    {
        $data['title'] = "Frequently Asked Questions | Sewika Packers and Movers";
        $data['description'] = "Find answers to common questions about packing, moving charges, safety, insurance, house shifting, office relocation, and vehicle transport with Sewika Packers and Movers.";
        $data['module'] = "about";
        $data['view_file'] = "iba";
        echo Modules::run('template/layout2', $data);
    }

    function privacy()
    {
        $data['title'] = "Privacy Policy | Sewika Packers and Movers";
        $data['description'] = "Read how Sewika Packers and Movers collect, use, and protect your personal information.";
        $data['module'] = "about";
        $data['view_file'] = "privacy";
        echo Modules::run('template/layout2', $data);
    }

    function disclaimer()
    {
        $data['title'] = "Disclaimer | Sewika Packers and Movers";
        $data['description'] = "Understand the legal disclaimer and service limitations of Sewika Packers and Movers.";
        $data['module'] = "about";
        $data['view_file'] = "disclaimer";
        echo Modules::run('template/layout2', $data);
    }

    function terms()
    {
        $data['title'] = "Terms and Conditions | Sewika Packers and Movers";
        $data['description'] = "Review the terms and conditions governing services provided by Sewika Packers and Movers.";
        $data['module'] = "about";
        $data['view_file'] = "terms";
        echo Modules::run('template/layout2', $data);
    }

    function refund()
    {
        $data['title'] = "Refund Policy | Sewika Packers and Movers";
        $data['description'] = "Learn about refund eligibility, processing, and cancellation policies at Sewika Packers and Movers.";
        $data['module'] = "about";
        $data['view_file'] = "refund";
        echo Modules::run('template/layout2', $data);
    }


    function tracking()
    {
        $data['title'] = "Track Shipment | Sewika Packers and Movers – Real-Time Consignment Status";
        $data['description'] = "Sewika Packers and Movers provides professional packers and movers services including home relocation, office shifting, car and bike transportation, and safe logistics solutions across India.";
        $data['keywords'] = "";
        $data['module'] = "about";
        $data['view_file'] = "tracking";
        echo Modules::run('template/layout2', $data);
    }
    function payment()
    {
        $data['title'] = "Payment Methods | Sewika Packers and Movers – Safe and Secure Payment Options";
        $data['description'] = "Sewika Packers and Movers offers safe and secure payment options including bank transfer, UPI, and QR code payments. Pay after completion of your move with confidence.";
        $data['keywords'] = "";
        $data['module'] = "about";
        $data['view_file'] = "payment";
        echo Modules::run('template/layout2', $data);
    }
}
