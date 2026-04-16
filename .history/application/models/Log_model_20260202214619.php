<?php
class Log_model extends CI_Model
{

  public function insert($data)
  {
    $this->db->insert('log_aktivitas', [
      'level'      => $data['level'],
      'module'     => $data['module'],
      'action'     => $data['action'],
      'message'    => $data['message'],
      'ref_id'     => $data['ref_id'] ?? null,
      'user_id'    => $this->session->userdata('user_id') ?? null,
      'ip_address' => $this->input->ip_address(),
      'created_at' => date('Y-m-d H:i:s')
    ]);

    // 🔥 DEBUG ERROR DB
    $error = $this->db->error();
    if ($error['code'] != 0) {
      echo '<pre>';
      print_r($error);
      echo '</pre>';
      exit;
    }

    return true;
  }


  public function get_logs($filter = [])
  {
    if (!empty($filter['module'])) {
      $this->db->where('module', $filter['module']);
    }

    if (!empty($filter['level'])) {
      $this->db->where('level', $filter['level']);
    }

    return $this->db
      ->order_by('created_at', 'DESC')
      ->get('log_aktivitas')
      ->result();
  }
}
