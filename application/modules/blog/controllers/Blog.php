<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Blog extends MX_Controller {
	function __construct(){
		parent::__construct();
		$this->load->database();
	}
	function index()
	{
		redirect('blog/view');
	}
	function view()
{
    $this->load->library('pagination');
    $this->load->helper('text');

    $config['base_url'] = site_url('blog/view');
    $config['total_rows'] = $this->db->count_all('blog');
    $config['per_page'] = 6; // SHOW 6 BLOGS
    $config['uri_segment'] = 3;

    // Pagination HTML
    $config['full_tag_open'] = '<ul class="styled-pagination clearfix text-center">';
    $config['full_tag_close'] = '</ul>';
    $config['prev_link'] = '&laquo;';
    $config['prev_tag_open'] = '<li>';
    $config['prev_tag_close'] = '</li>';
    $config['next_link'] = '&raquo;';
    $config['next_tag_open'] = '<li>';
    $config['next_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="active"><a href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li>';
    $config['num_tag_close'] = '</li>';

    $this->pagination->initialize($config);

    $offset = $this->uri->segment(3, 0);

    // ✅ LATEST BLOG FIRST
    $this->db->order_by('b_id', 'DESC');
    $data['query'] = $this->db->get('blog', $config['per_page'], $offset);

    $data['pagination'] = $this->pagination->create_links();

    $data['title'] = "Official Blog of VP Max Packers and Movers India";
    $data['description'] = "Latest blog of VP Max Packers and Movers";
    $data['module'] = "blog";
    $data['view_file'] = "blog";

    echo Modules::run('template/layout2', $data);
}
	
	function read($title='',$bid){
		$this->load->helper('text');
		$blg=$this->db->where('b_id',$bid)->get('blog');
		$b=$blg->result();
		$data['query']=$b;
		// 	    print_r($blg->result());
		if ($blg->num_rows()>0){
			$blg=$blg->result();
			$data['title']=ucfirst($blg[0]->title);
			$data['description']=word_limiter(strip_tags($blg[0]->description),200);
			$data['img']=base_url('assets/uploads/blog/'.$blg[0]->image);
			$data['module']="blog";
			$data['view_file']="view";
			echo Modules::run('template/layout2',$data);
		}else{
			echo "Invalid blog url";
		}
	}
	
}