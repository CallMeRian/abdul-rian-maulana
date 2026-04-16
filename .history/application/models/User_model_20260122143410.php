<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
  public function getByUsername($username)
  {
    return $this->db
      ->where('username', $username)
      ->get('users')
      ->row();
  }
}
