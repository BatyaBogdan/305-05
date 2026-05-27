<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
	public function lk()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_user') == 1){
			$this->load->view('temp/navbar_user.php');
		}
		else if($this->session->userdata('id_user') == 2){
			redirect('main/index');
		}
		else {
			redirect('main/login');
		}
		$id_user = $this->session->userdata('id_user');
		$this->load->model('model_request');
		$data['requests'] = $this->model_request->select_request($id_user);
		$this->load->view('lk.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function request()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_user') == 1){
			$this->load->view('temp/navbar_user.php');
		}
		else if($this->session->userdata('id_user') == 2){
			redirect('main/index');
		}
		else {
			redirect('main/login');
		}
		$this->load->model('model_course');
		$data['courses'] = $this->model_course->select_courses();
		$this->load->view('request.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function add_request(){
		if(!empty($_POST)){
			$id_user = $this->session->userdata('id_user');
			$request_date = date('Y-m-d');
			$id_course = $_POST['id_course'];
			$start_date = $_POST['start_date'];
			$type_pay = $_POST['type_pay'];
			$this->load->model('model_request');
			$this->model_request->create_request($id_user, $request_date, $id_course, $start_date, $type_pay);
			redirect('user/lk');
		}
	}
	public function review()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_user') == 1){
			$this->load->view('temp/navbar_user.php');
		}
		else if($this->session->userdata('id_user') == 2){
			redirect('main/index');
		}
		else {
			redirect('main/login');
		}
		if(!empty($_GET)){
			$id_request = $_GET['id_request'];
		}
		$data = [
			'id_request' => $id_request
		];
		$this->load->view('review.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function review_request(){
		if(!empty($_POST)){
			$id_request = $_POST['id_request'];
			$review = $_POST['review'];
			$this->load->model('model_request');
			$this->model_request->review_request($review, $id_request);
			redirect('user/lk');
		}
	}
}
