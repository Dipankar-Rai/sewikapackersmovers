<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Contacts_mdl extends CI_Model
{
    private $config;
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        // Credentials live in deploy-config.php alongside the database ones, so
        // there is a single file to fill in on the server and no password is
        // duplicated across the codebase.
        //
        // Enquiries are written to the database before mail is attempted, so a
        // failing SMTP account delays the notification but never loses a lead.
        $this->config = array(
            'protocol'  => 'smtp',
            'smtp_host' => SEWIKA_SMTP_HOST,
            'smtp_port' => SEWIKA_SMTP_PORT,
            'smtp_user' => SEWIKA_SMTP_USER,
            'smtp_pass' => SEWIKA_SMTP_PASS,
            'smtp_crypto' => 'tls',
            // Shared hosting is oversubscribed; without a timeout a stalled SMTP
            // handshake holds the visitor's page load open until PHP gives up.
            'smtp_timeout' => 10,
            'mailtype'  => 'html',
            'charset'   => 'utf-8'
        );

    }


    public function bookings()
    {
        $this->load->library('email', $this->config);
        $this->email->set_newline("\r\n");
        $this->email->set_crlf("\r\n");


        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $mfrom = $this->input->post('mf1city');
        $mfstate = $this->input->post('mf1state');
        $mfaddress = $this->input->post('mf1_address');
        $mto = $this->input->post('mt1city');
        $mtstate = $this->input->post('mt1state');
        $mtaddress = $this->input->post('mt1_address');
        $msg = $this->input->post('message');

        // print_r($mfrom);
        // print_r($_POST);die();

        // Insert booking data into the database
        $inserted_id = $this->db->insert('bookings', array(
            "name" => $name,
            "email" => $email,
            "phone" => $phone,
            "mfcity" => $mfrom,
            "mtcity" => $mto,
            "msg" => $msg
        ));

        // Bookings are stored in our own `bookings` table above — that is the
        // single record of an enquiry. The previous version also POSTed every
        // booking to an external CRM belonging to the former owner of this
        // codebase; that call has been removed.

        // Admin notification email
        $msgd = "Services Needed";
        $adminMessage = "<div style='padding:30px;background:#e6e6e6;font-size: 18px !important;'>Client's Query: <b><q>$msgd</q></b><br><br>Client's Name:  <b>$name</b><br><br>From: <b>$mfrom</b><br><br>To: <b>$mto</b><br><br>Phone Number: <b><a href='tel:$phone'>$phone</a></b><br><br>Email: <b> $email</b><br><br>Client Msg: <b>$msg</b></div>";

        $this->email->to(MX_Controller::company('enquirymail'));
        $this->email->from(MX_Controller::company('mailfrom'), MX_Controller::company('company3'));
        if (@$email) {
            $this->email->reply_to(@$email);
        }
        $this->email->subject('New booking enquiry - ' . MX_Controller::company('company3'));
        $this->email->message($adminMessage);
        $this->email->send();



        return $inserted_id ? true : false;
    }
    public function newsletter()
    {
        $email = $this->input->post('email');
        $this->db->insert('newsletter', array("email" => $email));
        return true;
    }
    public function faq()
    {
        $name = $this->input->post('name');
        $phone = $this->input->post('phone');
        $question = $this->input->post('question');
        $this->db->insert('faq', array("phone" => $phone, "name" => $name, "question" => $question));
        return true;
    }
    public function contact()
    {
        $this->load->library('email', $this->config);
        $this->email->set_newline("\r\n");
        $this->email->set_crlf("\r\n");
        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $qry = $this->input->post('message');
        $this->db->insert('contacts', array("name" => $name, "phone" => $phone, "message" => $qry, "email" => $email));
        $message = "<div style='padding:30px;background:#e6e6e6;font-size: 18px !important;'>Client's Query: <b><q>$qry</q></b><br><br>Client's Name:  <b>$name</b><br><br>Phone Number: <b><a href='tel:$phone'>$phone</a></b><br><br>Email: <b> $email</b></div>";
        $this->email->to(MX_Controller::company('enquirymail'));
        $this->email->from(MX_Controller::company('mailfrom'), MX_Controller::company('company3'));
        if (@$email)
            $this->email->reply_to(@$email);
        $this->email->subject('New contact enquiry - ' . MX_Controller::company('company3'));
        $this->email->message($message);
        $this->email->send();
        return true;
    }

}
