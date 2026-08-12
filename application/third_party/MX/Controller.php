<?php (defined('BASEPATH')) or exit('No direct script access allowed');

/** load the CI class for Modular Extensions **/
require dirname(__FILE__) . '/Base.php';

/**
 * Modular Extensions - HMVC
 *
 * Adapted from the CodeIgniter Core Classes
 * @link    http://codeigniter.com
 *
 * Description:
 * This library replaces the CodeIgniter Controller class
 * and adds features allowing use of modules and the HMVC design pattern.
 *
 * Install this file as application/third_party/MX/Controller.php
 *
 * @copyright   Copyright (c) 2015 Wiredesignz
 * @version     5.5
 * 
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 * 
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 * 
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 **/
class MX_Controller
{
    public $autoload = array();
    public $comp;
    public $data;
    public function __construct()
    {
        $class = str_replace(CI::$APP->config->item('controller_suffix'), '', get_class($this));
        log_message('debug', $class . " MX_Controller Initialized");
        Modules::$registry[strtolower($class)] = $this;

        /* copy a loader instance and initialize */
        $this->load = clone load_class('Loader');
        $this->load->initialize($this);

        /* ------------------------------------------------------------------
         * COMPANY DETAILS — single source of truth for the whole public site.
         *
         * Every key below is merged into the view data by Template::layoutN(),
         * so it is available as a plain variable ($phone, $mail, …) in every
         * view. To change a company detail anywhere on the site, change it
         * HERE and nowhere else.
         *
         * !! PLACEHOLDER DATA !!  Everything below is dummy content for
         * development. Replace with the real Sewika details before go-live —
         * in particular the phone number, which is deliberately unusable.
         * ---------------------------------------------------------------- */

        $this->comp['company3']      = 'Sewika Packers and Movers';
        $this->comp['companydomain'] = 'sewikapackers.com';

        $this->comp['phone']       = '9000000000';
        $this->comp['phonehtml']   = 'tel:+919000000000';
        $this->comp['whatsapphtml'] = 'https://wa.me/919000000000';

        $this->comp['mail']        = 'info@sewikapackers.com';
        $this->comp['mailhtml']    = 'mailto:info@sewikapackers.com';
        $this->comp['supportmail'] = 'support@sewikapackers.com';
        $this->comp['replyToMail'] = 'info@sewikapackers.com';

        $this->comp['address']       = 'Plot 14, Transport Nagar, Ring Road, Kolkata, West Bengal 700001';
        $this->comp['address1']      = 'Plot 14, Transport Nagar';
        $this->comp['address2']      = 'Ring Road, Kolkata';
        $this->comp['addressRegion'] = 'Kolkata';
        $this->comp['postalCode']    = '700001';
        $this->comp['companystate']  = 'West Bengal';

        /* Brand colour, taken from the logo artwork. Used for the browser
           theme-color meta tag; the stylesheet reads it from sewika.css. */
        $this->comp['themeColor'] = '#001845';

        $this->comp['facebookhtml']  = '#';
        $this->comp['instagramhtml'] = '#';
        $this->comp['youtubehtml']   = '#';
        $this->comp['linkedinhtml']  = '#';
        $this->comp['twitterhtml']   = '#';

        $this->comp['sku'] = 'SEW-REL-001';
        $this->comp['mpn'] = 'SEW-REL-001';

        /* Aggregate rating used by the JSON-LD schema in template/views/header.php */
        $this->comp['ratingValue']   = '4.8';
        $this->comp['ratingCount']   = '1240';
        $this->comp['datePublished'] = '2026-07-15';
        $this->comp['reviewBody']    = 'The team packed everything carefully and delivered on the promised date. Clear pricing with no surprises at the end.';
        $this->comp['reviewperson']  = 'Ananya Sharma';

        /* autoload module items */
        $this->load->_autoloader($this->autoload);
    }

    public function __get($class)
    {
        return CI::$APP->$class;
    }
}
