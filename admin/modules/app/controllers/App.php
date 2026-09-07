<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class App extends MX_Controller
{
    function index()
    {
        if ($this->session->userdata('username'))
        {
            $this->load->view('header');
            $this->load->view('navigation');
            $this->load->view('body');
            $this->load->view('footer');
        }
        else redirect('login');
    }

    function login_layout($data)
    {
        $this->load->view('header',$data);
        $this->load->view('body');
        $this->load->view('footer');
    }

    function app_main()
    {

        if ($this->session->userdata('username'))
        {
            /* This action is loaded through <script src>, but CodeIgniter
               defaults every response to text/html. Combined with the
               "X-Content-Type-Options: nosniff" header set in .htaccess, the
               browser refuses to execute it:

                 Refused to execute script from '.../app/app_main' because its
                 MIME type ('text/html') is not executable.

               That leaves angular.module('groveusCms') undefined, so the app
               fails to bootstrap with $injector:nomod and every screen renders
               as an empty <div ui-view>. */
            $this->output->set_content_type('application/javascript');

            //app
            $this->load->view('main/main.js');
            //controllers

            $this->load->view('login/ctrl_login.js');
            $this->load->view('dashboard/ctrl_dashboard.js');
            $this->load->view('reviews/ctrl_reviews.js');
            $this->load->view('contact/ctrl_contact.js');
            $this->load->view('contact/ctrl_booking.js');
            $this->load->view('newsletter/ctrl_newsletter.js');
            $this->load->view('blog/ctrl_blog.js');
            $this->load->view('logs/ctrl_logs.js');
            $this->load->view('city/ctrl_city.js');
            $this->load->view('offers/ctrl_offers.js');
            $this->load->view('gallery/ctrl_gallery.js');
            $this->load->view('album/ctrl_album.js');
            $this->load->view('branches/ctrl_branches.js');
        }
        else redirect('login');
    }

    function pagination()
    {
        $this->load->view('dirPagination.tpl.html');
    }
    function help()
    {
        $this->load->view('help/help');
    }

}