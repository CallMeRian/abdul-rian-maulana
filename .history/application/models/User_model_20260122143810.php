<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
  public function getUserLogin($input)
  {
    $this->db->where('username', $input);
    $this->db->or_where('email', $input);
    return $this->db->get('users')->row();
  }
}
