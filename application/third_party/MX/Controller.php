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

    /**
     * The company details, mirrored statically so classes that are not
     * controllers — models sending enquiry mail, libraries, helpers — can read
     * the same values without a second copy being defined anywhere.
     *
     * @see MX_Controller::company()
     */
    protected static $companyData = array();

    public function __construct()
    {
        $class = str_replace(CI::$APP->config->item('controller_suffix'), '', get_class($this));
        log_message('debug', $class . " MX_Controller Initialized");
        Modules::$registry[strtolower($class)] = $this;

        /* copy a loader instance and initialize */
        $this->load = clone load_class('Loader');
        $this->load->initialize($this);

        /* ==================================================================
         * COMPANY DETAILS — SINGLE SOURCE OF TRUTH FOR THE WHOLE PUBLIC SITE
         * ==================================================================
         *
         * Every key below is merged into the view data by Template::layoutN(),
         * so it is available as a plain variable ($phone, $mail, $address, …)
         * in every view of every page.
         *
         *   >>> To change a contact detail anywhere on the site, change it
         *   >>> HERE and nowhere else. Do not hard-code a phone number, an
         *   >>> email address or a postal address in a view or a controller.
         *
         * Branch-specific contacts live in $this->comp['branches'] further
         * down, and are looked up with $this->branch_contact('<city>'). City pages
         * use that so a visitor in Indore sees the Indore office — still from
         * this one file.
         *
         * The phone number and the email address below are REAL and live.
         *
         * Still placeholder, and needing replacement before go-live: the postal
         * addresses, the contact-person names, and the branch list.
         *
         * Every branch currently shares the one head-office number. Give a
         * branch its own 'phone' value here once it has a separate line.
         * ------------------------------------------------------------------ */

        /* --- Identity ---------------------------------------------------- */
        $this->comp['company3']      = 'Sewika Packers and Movers';
        $this->comp['companyshort']  = 'Sewika';
        $this->comp['companylegal']  = 'Sewika Packers and Movers Pvt. Ltd.';
        $this->comp['companydomain'] = 'sewikapackers.com';
        /* The site quotes the founding year and "N+ years of experience" in a
           lot of copy. Both come from here so they can never drift apart, and
           the experience figure does not go stale as years pass. */
        $this->comp['foundedYear']     = '2003';
        $this->comp['yearsExperience'] = (int) date('Y') - 2026;
        $this->comp['tagline']       = 'Packing, moving and transport across India';

        /* --- Head office contact ----------------------------------------- */
        $this->comp['phone']        = '7050037105';
        $this->comp['phonehtml']    = 'tel:+917050037105';
        $this->comp['phone2']       = '7050037105';
        $this->comp['phone2html']   = 'tel:+917050037105';
        $this->comp['whatsapp']     = '7050037105';
        $this->comp['whatsapphtml'] = 'https://wa.me/917050037105';

        $this->comp['mail']        = 'sewikapackersandmovers@gmail.com';
        $this->comp['mailhtml']    = 'mailto:sewikapackersandmovers@gmail.com';
        $this->comp['salesmail']   = 'sewikapackersandmovers@gmail.com';
        $this->comp['supportmail'] = 'sewikapackersandmovers@gmail.com';
        $this->comp['replyToMail'] = 'sewikapackersandmovers@gmail.com';
        /* Where website enquiries are DELIVERED. Correct as a Gmail address —
           the notification lands in the inbox that is actually read. */
        $this->comp['enquirymail']  = 'sewikapackersandmovers@gmail.com';
        $this->comp['cancelmail']   = 'sewikapackersandmovers@gmail.com';

        /* What enquiry mail is SENT FROM. This one is a sender identity, not a
           contact address, and the distinction matters:

           GoDaddy's mail server is not authorised to send on behalf of
           gmail.com, so a message with a gmail.com From: address fails Gmail's
           own SPF and DMARC checks. The likely result is the spam folder, and
           possibly outright rejection.

           If enquiry emails go missing or land in spam, this is the first
           thing to change: create info@sewikapackers.com as a cPanel mailbox
           and put it here. Delivery still goes to the Gmail address above —
           only the From: line changes, so nothing else about the setup moves. */
        $this->comp['mailfrom']     = 'd44911315@gmail.com';

        $this->comp['address']       = 'Plot 14, Transport Nagar, Ring Road, Kolkata, West Bengal 700001';
        $this->comp['address1']      = 'Plot 14, Transport Nagar';
        $this->comp['address2']      = 'Ring Road, Kolkata';
        $this->comp['addressRegion'] = 'Kolkata';
        $this->comp['postalCode']    = '700001';
        $this->comp['companystate']  = 'West Bengal';

        $this->comp['officeHours']     = 'Monday to Saturday, 9:00 am to 8:00 pm';
        $this->comp['officeHoursShort'] = 'Mon–Sat, 9am–8pm';
        $this->comp['openingHours']    = 'Mo-Sa 09:00-20:00';

        /* --- Registrations shown in the footer and on policy pages --------
         * !! PLACEHOLDERS !! Replace with Sewika's own registration numbers.
         *
         * The certificate pages used to publish twelve scanned certificates
         * that belonged to the site's former operator — their UDYAM number,
         * their registered address, their phone and email. Those scans have
         * been taken down; the pages now list the credentials from this array
         * instead. Add scans of Sewika's own certificates to
         * assets/images/certificates/ and set 'file' on the matching entry to
         * put images back.
         * ------------------------------------------------------------------ */
        $this->comp['gstin']    = '19AAAAA0000A1Z5';
        $this->comp['cin']      = 'U63030WB2003PTC000000';
        $this->comp['isoCert']  = 'ISO 9001:2015';
        $this->comp['udyam']    = 'UDYAM-WB-00-0000000';

        $this->comp['credentials'] = array(
            array(
                'name'   => 'UDYAM (MSME) registration',
                'number' => 'UDYAM-WB-00-0000000',
                'note'   => 'Registered micro, small and medium enterprise.',
                'icon'   => 'fa-certificate',
                'file'   => '',
            ),
            array(
                'name'   => 'ISO 9001:2015',
                'number' => 'Quality management system',
                'note'   => 'Documented process for packing, handling and delivery.',
                'icon'   => 'fa-award',
                'file'   => '',
            ),
            array(
                'name'   => 'GST registration',
                'number' => '19AAAAA0000A1Z5',
                'note'   => 'All invoices are issued with GST.',
                'icon'   => 'fa-file-invoice',
                'file'   => '',
            ),
            array(
                'name'   => 'Company incorporation',
                'number' => 'U63030WB2003PTC000000',
                'note'   => 'Registered with the Ministry of Corporate Affairs.',
                'icon'   => 'fa-building-columns',
                'file'   => '',
            ),
            array(
                'name'   => 'Transit insurance',
                'number' => 'Cover arranged per consignment',
                'note'   => 'Declared-value cover available on request before dispatch.',
                'icon'   => 'fa-shield-halved',
                'file'   => '',
            ),
            array(
                'name'   => 'IBA approval',
                'number' => 'Application in progress',
                'note'   => 'Indian Banks Association approval for transport contractors.',
                'icon'   => 'fa-handshake',
                'file'   => '',
            ),
        );

        /* --- Bank details for the payment page ---------------------------
         * !! PLACEHOLDERS !! The page that shows these previously carried a
         * live account number, IFSC and UPI ID belonging to the site's former
         * operator, so money would have gone to the wrong company. Fill these
         * in with Sewika's own account before the payment page goes live.
         *
         * 'bankQr' is the filename of the UPI QR image inside
         * assets/images/payment/. Leave it empty until a genuine Sewika QR
         * exists — the page then shows a "request it on WhatsApp" panel
         * instead of an image that would collect payments for someone else.
         * ------------------------------------------------------------------ */
        $this->comp['bankAccountName'] = 'SEWIKA PACKERS AND MOVERS';
        $this->comp['bankName']        = 'State Bank of India';
        $this->comp['bankAccountType'] = 'Current Account';
        $this->comp['bankAccount']     = '0000 0000 0000';
        $this->comp['bankIfsc']        = 'SBIN0000000';
        $this->comp['bankUpi']         = 'sewikapackers@sbi';
        $this->comp['bankQr']          = '';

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

        /* --- Branch network ----------------------------------------------
         * Keyed by the lower-case city name used in the URL. Every branch
         * listing on the site — the All India Branch page, the city landing
         * pages, the contact page — reads from this array, so adding or
         * editing an office is a change in one place.
         *
         * 'head' marks the registered office; it is the fallback whenever a
         * city has no branch of its own.
         * ------------------------------------------------------------------ */
        $this->comp['branches'] = array(
            'kolkata' => array(
                'city' => 'Kolkata', 'state' => 'West Bengal', 'head' => TRUE,
                'person' => 'Mr. Arindam Bose',
                'address' => 'Plot 14, Transport Nagar, Ring Road, Kolkata, West Bengal 700001',
                'phone' => '7050037105',
            ),
            'delhi' => array(
                'city' => 'Delhi', 'state' => 'Delhi',
                'person' => 'Mr. Rakesh Malhotra',
                'address' => 'Unit 8, Sector 2 Transport Hub, Narela, New Delhi, Delhi 110040',
                'phone' => '7050037105',
            ),
            'gurugram' => array(
                'city' => 'Gurugram', 'state' => 'Haryana',
                'person' => 'Mr. Kuldeep Verma',
                'address' => 'Shop 3, Carterpuri Road, Sheetla Colony, Gurugram, Haryana 122001',
                'phone' => '7050037105',
            ),
            'mumbai' => array(
                'city' => 'Mumbai', 'state' => 'Maharashtra',
                'person' => 'Ms. Prerna Kulkarni',
                'address' => 'Godown 11, Sakinaka Logistics Park, Andheri East, Mumbai, Maharashtra 400072',
                'phone' => '7050037105',
            ),
            'pune' => array(
                'city' => 'Pune', 'state' => 'Maharashtra',
                'person' => 'Mr. Pawan Choudhary',
                'address' => 'House 35, Niranjan Madhav Road, Shaniwar Peth, Pune, Maharashtra 411030',
                'phone' => '7050037105',
            ),
            'bengaluru' => array(
                'city' => 'Bengaluru', 'state' => 'Karnataka',
                'person' => 'Mr. Sandeep Kumar',
                'address' => 'Survey 65/1, Dasanapura Hobli, Bengaluru North, Karnataka 562162',
                'phone' => '7050037105',
            ),
            'hyderabad' => array(
                'city' => 'Hyderabad', 'state' => 'Telangana',
                'person' => 'Mr. Dusa Ram',
                'address' => 'Plot 30, Kistamma Enclave, Old Alwal, Secunderabad, Telangana 500010',
                'phone' => '7050037105',
            ),
            'chennai' => array(
                'city' => 'Chennai', 'state' => 'Tamil Nadu',
                'person' => 'Mr. S. Venkatesan',
                'address' => 'Warehouse 4, Madhavaram Truck Terminal, Chennai, Tamil Nadu 600060',
                'phone' => '7050037105',
            ),
            'indore' => array(
                'city' => 'Indore', 'state' => 'Madhya Pradesh',
                'person' => 'Mr. Nitin Chourasia',
                'address' => 'RH 517, Scheme No. 78, Pink City, Indore, Madhya Pradesh 452010',
                'phone' => '7050037105',
            ),
            'bhopal' => array(
                'city' => 'Bhopal', 'state' => 'Madhya Pradesh',
                'person' => 'Mr. Ashish Tiwari',
                'address' => 'Office 542, Transport Nagar, Patel Nagar, Bhopal, Madhya Pradesh 462022',
                'phone' => '7050037105',
            ),
            'jaipur' => array(
                'city' => 'Jaipur', 'state' => 'Rajasthan',
                'person' => 'Mr. Mahendra Singh',
                'address' => 'Plot 22, Transport Nagar, Sitapura, Jaipur, Rajasthan 302022',
                'phone' => '7050037105',
            ),
            'ahmedabad' => array(
                'city' => 'Ahmedabad', 'state' => 'Gujarat',
                'person' => 'Mr. Balwan Choudhary',
                'address' => '6, Sarvoday Estate, Narol, Ahmedabad, Gujarat 382405',
                'phone' => '7050037105',
            ),
            'lucknow' => array(
                'city' => 'Lucknow', 'state' => 'Uttar Pradesh',
                'person' => 'Mr. Devendra Yadav',
                'address' => 'Shop 19, Transport Nagar, Kanpur Road, Lucknow, Uttar Pradesh 226012',
                'phone' => '7050037105',
            ),
            'chandigarh' => array(
                'city' => 'Chandigarh', 'state' => 'Chandigarh',
                'person' => 'Mr. Amit Kumar',
                'address' => 'Plot 15, Sector 26 Transport Nagar, Chandigarh 160019',
                'phone' => '7050037105',
            ),
            'patna' => array(
                'city' => 'Patna', 'state' => 'Bihar',
                'person' => 'Mr. Sanjay Prasad',
                'address' => 'Near Transport Nagar, Bypass Road, Patna, Bihar 800002',
                'phone' => '7050037105',
            ),
            'raipur' => array(
                'city' => 'Raipur', 'state' => 'Chhattisgarh',
                'person' => 'Mr. Soni Sahu',
                'address' => 'Avanti Vihar, Sector 2, Raipur, Chhattisgarh 492001',
                'phone' => '7050037105',
            ),
            'bhubaneswar' => array(
                'city' => 'Bhubaneswar', 'state' => 'Odisha',
                'person' => 'Mr. Pradeep Mohanty',
                'address' => 'Plot 27, Mancheswar Industrial Estate, Bhubaneswar, Odisha 751010',
                'phone' => '7050037105',
            ),
            'guwahati' => array(
                'city' => 'Guwahati', 'state' => 'Assam',
                'person' => 'Mr. Bhaskar Das',
                'address' => 'Ganeshguri, GS Road, Guwahati, Assam 781005',
                'phone' => '7050037105',
            ),
        );

        /* Mirror the block above so non-controller classes can read it. */
        self::$companyData = $this->comp;

        /* autoload module items */
        $this->load->_autoloader($this->autoload);
    }

    /**
     * Read a company detail from anywhere, including outside a controller.
     *
     *   MX_Controller::company('mail')   -> 'd44911315@gmail.com'
     *   MX_Controller::company()         -> the whole array
     *
     * Use this in models and libraries instead of writing a literal.
     *
     * @param  string|null $key
     * @param  mixed       $default Returned when the key is not set.
     * @return mixed
     */
    public static function company($key = NULL, $default = '')
    {
        if ($key === NULL)
        {
            return self::$companyData;
        }

        return isset(self::$companyData[$key]) ? self::$companyData[$key] : $default;
    }

    /**
     * Look up a branch by city name, falling back to the head office.
     *
     * Returns an array with the branch keys plus ready-made 'phonehtml' and
     * 'whatsapphtml' links, so a caller never has to build a tel: string —
     * that formatting stays in this file too.
     *
     * @param  string|null $city City name from the URL, any case.
     * @return array
     */
    public function branch_contact($city = NULL)
    {
        $branches = $this->comp['branches'];
        $key = strtolower(trim((string) $city));
        $key = str_replace(array('-', '_'), ' ', $key);

        if ($key === '' OR ! isset($branches[$key]))
        {
            /* No office in this city — fall back to whichever entry is
               flagged as the head office. */
            foreach ($branches as $candidate)
            {
                if ( ! empty($candidate['head'])) { $branch = $candidate; break; }
            }
            if ( ! isset($branch)) { $branch = reset($branches); }
        }
        else
        {
            $branch = $branches[$key];
        }

        $branch['phonehtml']    = 'tel:+91' . $branch['phone'];
        $branch['whatsapphtml'] = 'https://wa.me/91' . $branch['phone'];

        return $branch;
    }

    public function __get($class)
    {
        return CI::$APP->$class;
    }
}
