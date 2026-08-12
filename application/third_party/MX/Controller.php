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

        $this->comp['phone'] = '9905147891';
        $this->comp['phonehtml'] = 'tel:+91 9905147891';
        // $this->comp['supportmail'] = 'info@vpmaxpackersandmovers.com';
        // $this->comp['replyToMail'] = 'info@vpmaxpackersandmovers.com';
        // $this->comp['mail'] = 'info@vpmaxpackersandmovers.com';
        // $this->comp['mailhtml'] = "mailto:info@vpmaxpackersandmovers.com";
        $this->comp['company3'] = 'Shivam Packers and Movers';
        $this->comp['companydomain'] = 'shivammoverspackers.com';

        // $this->comp['facebookhtml'] = "https://www.facebook.com/VPMAX.Packers.Movers.Madhya.Pradesh";
        // $this->comp['youtubehtml'] = "https://youtube.com/@vpmaxpackersandmovers?si=w87nAct1AzxpiPWo";
        // $this->comp['instagramhtml'] = "https://www.instagram.com/vpmaxpackersandmovers?igsh=MWg2dzcxd3BoZjc1eg==";
        // $this->comp['twitterhtml'] = "https://x.com/vpmaxpackers?t=opooyR-BeqDQCXw8251aTA&s=09";
        // $this->comp['linkedinhtml'] = "";
        $this->comp['whatsapphtml'] = "https://wa.me/9905147891";

        $this->comp['address'] = "Mirjanhat Sarmaspur Near Khoraget, Goradi road, Bhagalpur, Bihar 812005";
        // $this->comp['address1'] = "RH 517, Pink City";
        // $this->comp['address2'] = "Scheme No.78 Phase No.1 Indore ";
        $this->comp['addressRegion'] = "Sagar";
        $this->comp['postalCode'] = "812005";
        $this->comp['companystate'] = "Bihar";
        $this->comp['themeColor'] = "#e21b22";

        // $this->comp['sku'] = "VPMP2789";
        // $this->comp['mpn'] = "VPMP7864";
        // Review
        $this->comp['ratingValue'] = "4.8";
        $this->comp['ratingCount'] = "247426";
        $this->comp['datePublished'] = "15 july, 2025";
        $this->comp['reviewBody'] = "Shivam Packers provided excellent service with their IBA-approved goods insurance. My items were securely moved, affordable, and stress-free.";
        $this->comp['reviewperson'] = "Mohamad Ali";

        /* autoload module items */
        $this->load->_autoloader($this->autoload);
    }

    public function __get($class)
    {
        return CI::$APP->$class;
    }
}
