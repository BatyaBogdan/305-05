<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_user extends CI_Model {
	public function check_login($login)
	{
		$sql = "SELECT * from users where login = ?";
        $result = $this->db->query($sql, array($login));
        return $result;
	}
	public function create_user($fio, $phone, $email, $login, $password)
	{
		$sql = "INSERT INTO users (fio, phone, email, login, password) VALUES (?, ?, ?, ?, ?)";
        $result = $this->db->query($sql, array($fio, $phone, $email, $login, $password));
        return $result;
	}
	public function check_user($login, $password)
	{
		$sql = "SELECT * from users where login = ? and password = ?";
        $result = $this->db->query($sql, array($login, $password));
        return $result->row_array();
	}
	public function select_users()
	{
		$sql = "SELECT * from users";
        $result = $this->db->query($sql);
        return $result->result_array();
	}
}
