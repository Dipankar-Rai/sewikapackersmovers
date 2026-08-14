<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
class Gallery extends MX_Controller
{


    function photo_gallery()
    {
        $data['title'] = "Gallery | Sewika Packers and Movers – Our Work in Action";
        $data['description'] = "Explore the Sewika Packers and Movers Gallery. View real photos of our packing, loading, transport, and delivery services across India. Trusted by thousands.";
        $data['module'] = "gallery";
        $data['view_file'] = "photo-gallery";
        $this->load->database();
        $data['query'] = $this->db->get_where('gallery', ['album_name' => 'gallery']);
        echo Modules::run('template/layout2', $data);
    }
}
