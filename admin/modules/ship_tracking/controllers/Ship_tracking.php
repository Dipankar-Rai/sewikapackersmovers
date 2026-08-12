<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Ship_tracking extends MX_Controller
{
    //wGtRkO8VoEyUjS
    function __construct()
    {
        parent::__construct();
        $this->load->model('mdl_ship_tracking');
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
        $this->form_validation->set_rules("sh_id", "Shipment ID", "required|trim");
        $this->form_validation->set_rules("type", "Shipment Type", "trim");
        $this->form_validation->set_rules("date", "Date", "trim");
        $this->form_validation->set_rules("time", "Time", "trim");
        $this->form_validation->set_rules("place", "Place", "trim");
        $this->form_validation->set_rules("remarks", "Remarks", "trim");

        if ($this->form_validation->run() == TRUE) {
            $data['sh_id'] = ucfirst($_POST['sh_id']);
            $data['type'] = $_POST['type'];
            $data['date'] = $_POST['date'];
            $data['time'] = $_POST['time'];
            $data['place'] = Ucfirst($_POST['place']);
            $data['remarks'] = $_POST['remarks'];
            // print_r($data);die();


            if (isset($_POST['id']) && $_POST['id'])//update
            {
                $where['id'] = $_POST['id'];
                echo $this->mdl_ship_tracking->update_data($where, $data);
            } else //add
            {
                echo $this->mdl_ship_tracking->add_data($data);
            }
        } else {
            echo validation_errors();
        }
    }

    public function view_data()
    {
        // Collect parameters safely
        $id = $this->input->get('id');
        $type = $this->input->get('type');

        // Build where array
        $where = [];
        if (!empty($id)) {
            $where['ship_tracking.sh_id'] = $id;
        }

        // Always join with ship_main
        $this->db->join("ship_main", "ship_main.id = ship_tracking.sh_id", "left");

        // Handle type filters dynamically
        if (!empty($type)) {
            switch ($type) {
                case 1:
                    $this->db->where_not_in('ship_tracking.type', [2, 3, 4]);
                    break;
                case 2:
                    $this->db->where_not_in('ship_tracking.type', [1, 3, 4]);
                    break;
                case 3:
                    $this->db->where_not_in('ship_tracking.type', [1, 2, 4]);
                    break;
                case 4:
                    $this->db->where_not_in('ship_tracking.type', [1, 2, 3]);
                    break;
            }
        }

        // Fetch data using your model
        $return = $this->mdl_ship_tracking->view_data(
            $where,
            "ship_tracking.*, c_name, ship_main.id as s_id, vendor_no, driver_no, lr_no, tracking_id"
        );

        // Send response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($return->result_array()));
    }


    function delete_data()
    {
        if (isset($_GET['id']) && $_GET['id']) {
            $this->db->where('id', $_GET['id']);
            $where['id'] = $_GET['id'];
            echo $this->mdl_ship_tracking->delete_data($where);
        } else
            echo "Not Deleted";
    }
}