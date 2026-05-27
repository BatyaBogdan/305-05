<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_course extends CI_Model {
	public function select_courses()
	{
		$sql = "SELECT * from courses";
        $result = $this->db->query($sql);
        return $result->result_array();
	}
}
