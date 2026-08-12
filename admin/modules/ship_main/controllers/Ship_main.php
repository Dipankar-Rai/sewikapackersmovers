<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Ship_main extends MX_Controller
{
    //wGtRkO8VoEyUjS
    function __construct()
    {
        parent::__construct();
        $this->load->model('mdl_ship_main');
        $this->load->model('ship_tracking/mdl_ship_tracking');
    }

    function index()
    {
        $this->load->view('form');
    }

    function save_data()
    {
        //         print_r($_FILES); die();
        //         echo "swdsds";die();
        $this->load->library('form_validation');
        $this->form_validation->set_rules("lr_no", "L.R. No.", "required|trim");
        $this->form_validation->set_rules("c_name", "Customer Name", "trim");
        $this->form_validation->set_rules("ship_from", "Shipment From", "trim");
        $this->form_validation->set_rules("ship_to", "Shipment To", "trim");
        $this->form_validation->set_rules("ship_type", "Shipment Type", "trim");
        $this->form_validation->set_rules("date", "Date", "trim");
        $this->form_validation->set_rules("ex_del_date", "Expected Delivery Date", "trim");

        if ($this->form_validation->run() == TRUE) {
            $data['lr_no'] = ucfirst($_POST['lr_no']);
            $data['c_name'] = $_POST['c_name'];
            $data['ship_from'] = $_POST['ship_from'];
            $data['ship_to'] = $_POST['ship_to'];
            $data['ship_type'] = $_POST['ship_type'];
            $data['date'] = Ucfirst($_POST['date']);
            $data['ex_del_date'] = Ucfirst($_POST['ex_del_date']);
            // print_r($data);die();




            if (isset($_POST['id']) && $_POST['id']) //update
            {
                $where['id'] = $_POST['id'];
                echo $this->mdl_ship_main->update_data($where, $data);
            } else //add
            {
                $data['tracking_id'] = "VPM" . date("Ymd_His");
                $id = $this->mdl_ship_main->add_data($data);
                if ($id) {
                    $data1['sh_id'] = $id;
                    $data1['type'] = 1;
                    $data1['date'] = $_POST['date'];
                    $data1['time'] = date('H:i');
                    echo $this->mdl_ship_tracking->add_data($data1);
                } else {
                    echo 0;
                }
            }
        } else {
            echo validation_errors();
        }
    }

    function view_data()
    {
        $where = null;
        if (isset($_GET['id']))
            $where['id'] = $_GET['id'];

        if (isset($_GET['data']))
            $select = $_GET['data'];
        else
            $select = "*";

        $return = $this->mdl_ship_main->view_data($where, $select);
        $this->output->set_content_type('application/json')->set_output(json_encode($return->result_array()));
    }

    function delete_data()
    {
        if (isset($_GET['id']) && $_GET['id']) {
            $where['sh_id'] = $_GET['id'];
            $id = $this->mdl_ship_main->delete_tracking($where);

            $where1['id'] = $_GET['id'];
            echo $this->mdl_ship_main->delete_data($where1);
        } else
            echo "Not Deleted";
    }
}
