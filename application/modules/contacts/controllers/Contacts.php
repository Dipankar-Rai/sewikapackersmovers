<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Contacts extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    function index()
    {
        $data['title'] = "Contact Us | VP Max Packers and Movers - Get a Free Quote Today";
        $data['description'] = "Have questions or need a moving quote? Contact VP Max Packers and Movers for fast, reliable support. We're here to help with home, office, or vehicle shifting across India.";
        $data['module'] = "contacts";
        $data['view_file'] = "contacts";
        echo Modules::run('template/layout2', $data);
    }

    public function tracking()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('trackingNumber', 'Tracking ID', 'required|trim');

        if ($this->form_validation->run() == true) {
            $this->load->model('contacts_mdl');
            $data = $this->contacts_mdl->tracking();

            if ($data) {
                $response = [
                    'status' => 'success',
                    'main' => [
                        'tracking_id' => $data[0]['tracking_id'],
                        'c_name' => $data[0]['c_name'],
                        'ship_from' => $data[0]['ship_from'],
                        'ship_to' => $data[0]['ship_to'],
                        'ship_type' => $data[0]['ship_type'],
                        'ex_del_date' => $data[0]['ex_del_date']
                    ],
                    'timeline' => []
                ];
                foreach ($data as $row) {
                    $response['timeline'][] = [
                        'type' => $row['type'],
                        'date' => $row['date'],
                        'time' => $row['time'],
                        'place' => $row['place'],
                        'remarks' => $row['remarks']
                    ];
                }
                echo json_encode($response);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Tracking number not found']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
        }
    }

    function booking()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('phone', 'Mobile', 'required|trim|numeric|exact_length[10]');
        // $this->form_validation->set_rules('email', "Email", 'trim|valid_email');
        $this->form_validation->set_rules('mfrom', "Moving From", 'trim');
        $this->form_validation->set_rules('mto', "Moving To", 'trim');
        $this->form_validation->set_rules('message', 'Message', 'trim');
        if ($this->form_validation->run() == true) {
            $this->load->model('contacts_mdl');
            $check = $this->contacts_mdl->bookings();
            if ($check == true) {
                echo "1";
            } else {
                echo "0";
            }
        } else {
            echo "<div class='alert alert-danger'>" . validation_errors() . "</div>";
        }
    }
    function faq()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('phone', 'Mobile', 'required|trim|numeric|exact_length[10]');
        if ($this->form_validation->run() == true) {
            $this->load->model('contacts_mdl');
            $check = $this->contacts_mdl->faq();
            if ($check == true) {
                echo "1";
            }
        } else {
            echo "<div class='alert alert-danger'>" . validation_errors() . "</div>";
        }
    }
    function contact()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('phone', 'Mobile', 'required|trim|numeric|exact_length[10]');
        if ($this->form_validation->run() == true) {
            $this->load->model('contacts_mdl');
            $check = $this->contacts_mdl->contact();
            if ($check == true) {
                echo "1";
            }
        } else {
            echo "<div class='alert alert-danger'>" . validation_errors() . "</div>";
        }
    }

    function newsletter()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('email', 'email', 'required|trim');
        if ($this->form_validation->run() == true) {
            $this->load->model('contacts_mdl');
            $check = $this->contacts_mdl->newsletter();
            if ($check == true) {
                echo "1";
            }
        } else {
            echo "<div style='background:red !important;'>" . validation_errors() . "</div>";
        }
    }
}
