<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_request extends CI_Model {
	public function create_request($id_user, $request_date, $id_course, $start_date, $type_pay)
	{
		$sql = "INSERT INTO requests (id_user, request_date, id_course, start_date, type_pay) VALUES (?, ?, ?, ?, ?)";
        $result = $this->db->query($sql, array($id_user, $request_date, $id_course, $start_date, $type_pay));
        return $result;
	}
    public function select_request($id_user)
	{
		$sql = "SELECT requests.*, courses.* from requests, courses where courses.id_course = requests.id_course and requests.id_user = ?";
        $result = $this->db->query($sql, array($id_user));
        return $result->result_array();
	}
    public function select_requests($filter, $k, $n)
	{
		$sql = "SELECT requests.*, courses.*, users.* from requests, courses, users where courses.id_course = requests.id_course and users.id_user = requests.id_user ".$filter." LIMIT ? OFFSET ?";
        $result = $this->db->query($sql, array($k, $n));
        return $result->result_array();
	}
    public function select_count(){
        $sql = "SELECT count(*) as col from requests";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    public function accept_request($id_request)
	{
		$sql = "UPDATE requests SET status = 'Идет обучение' where id_request = ?";
        $result = $this->db->query($sql, array($id_request));
        return $result;
	}
    public function end_request($id_request)
	{
		$sql = "UPDATE requests SET status = 'Обучение завершено' where id_request = ?";
        $result = $this->db->query($sql, array($id_request));
        return $result;
	}
    public function review_request($review, $id_request)
	{
		$sql = "UPDATE requests SET review = ? where id_request = ?";
        $result = $this->db->query($sql, array($review, $id_request));
        return $result;
	}
}
