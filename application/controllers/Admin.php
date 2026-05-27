<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
	public function requests()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_user') == 1){
			redirect('main/index');
		}
		else if($this->session->userdata('id_user') == 2){
			$this->load->view('temp/navbar_admin.php');
		}
		else {
			redirect('main/login');
		}
		$filter = '';
		$this->load->model('model_request');
		$this->load->model('model_course');
		$this->load->model('model_user');

		if(!empty($_POST)){
			if(!empty($_POST['id_course'])){
				$filter .= " AND requests.id_course = ".$_POST['id_course'];
			}
			if(!empty($_POST['id_user'])){
				$filter .= " AND requests.id_user = ".$_POST['id_user'];
			}
			if(!empty($_POST['status'])){
				$filter .= " AND requests.status = '".$_POST['status']."'";
			}
		}

        $col = $this->model_request->select_count();
        $k = 5;
        $n = $this->uri->segment(3,0);
        if (empty($n)){
            $n = 0;
        }
        else{
            $n = intval($n);
        }
        $this->load->library('pagination');
        $config['base_url'] = 'admin/requests';
        $config['total_rows'] = $col['col'];      
        $config['per_page'] = $k;     
        $config['full_tag_open']= '<ul  class="pagination">';
        $config['full_tag_close']= '</ul'>
        $config['first_link']= 'First';
        $config['last_link']= 'Last';
        $config['first_tag_open']=  '<li  class="page-item"><spann class="page-link">';
        $config['first_tag_close'] = '</span></li>';
        $config['prev_link']= '&laquo';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';

        $config['prev_tag_close'] = '</span></li>';
        $config['next_link']= '&raquo';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>'; 
        $this->pagination->initialize($config);

		$data = [
			'courses' => $this->model_course->select_courses(),
			'users' => $this->model_user->select_users(),
			'pagination' => $this->pagination->create_links(),
			'requests' => $this->model_request->select_requests($filter, $k, $n),
			'filter' => $filter
		];
		$this->load->view('requests.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function accept(){
		if(!empty($_POST)){
			$id_request = $_POST['id_request'];
			$this->load->model('model_request');
			$this->model_request->accept_request($id_request);
			redirect('admin/requests');
		}
	}
	public function end(){
		if(!empty($_POST)){
			$id_request = $_POST['id_request'];
			$this->load->model('model_request');
			$this->model_request->end_request($id_request);
			redirect('admin/requests');
		}
	}
}
