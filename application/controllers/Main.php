<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {
	public function index()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_user') == 1){
			$this->load->view('temp/navbar_user.php');
		}
		else if($this->session->userdata('id_user') == 2){
			$this->load->view('temp/navbar_admin.php');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->model('model_course');
		$data['courses'] = $this->model_course->select_courses();
		$this->load->view('index.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function reg()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_user') == 1){
			redirect('main/index');
		}
		else if($this->session->userdata('id_user') == 2){
			redirect('main/index');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('reg.php');
		$this->load->view('temp/footer.php');
	}
	public function login()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_user') == 1){
			redirect('main/index');
		}
		else if($this->session->userdata('id_user') == 2){
			redirect('main/index');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('login.php');
		$this->load->view('temp/footer.php');
	}
	public function add_user(){
		if(!empty($_POST)){
			$fio = $_POST['fio'];
			$phone = $_POST['phone'];
			$email = $_POST['email'];
			$login = $_POST['login'];
			$password = $_POST['password'];
			$this->load->model('model_user');
			$check = $this->model_user->check_login($login);
			if($check->num_rows() > 0){
				$this->session->set_flashdata('login', 'Такой логин уже существует!');
				redirect('main/reg');
			}
			else {
				$this->model_user->create_user($fio, $phone, $email, $login, $password);
				redirect('main/login');
			}
		}
	}
	public function auth(){
		if(!empty($_POST)){
			$login = $_POST['login'];
			$password = $_POST['password'];
			$this->load->model('model_user');
			$user = $this->model_user->check_user($login, $password);
			if($user){
				$user = array(
					'id_user' => $user['id_user'],
					'fio' => $user['fio'],
					'id_role' => $user['id_role']
				);
				$this->session->set_userdata($user);
				if($this->session->userdata('id_user') == 1){
					redirect('user/lk');
				}
				else if($this->session->userdata('id_user') == 2){
					redirect('admin/requests');
				}
				else {
					redirect('main/login');
				}
			}
			else {
				$this->session->set_flashdata('error', 'Неверный логин или пароль!');
				redirect('main/reg');
			}
		}
	}
	public function logout(){
		session_destroy();
		redirect('main/index');
	}
}
