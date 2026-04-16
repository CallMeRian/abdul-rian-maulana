<?php
class Log_model extends CI_Model
{

  public function insert($data)
  {
    return $this->db->insert('log_aktivitas', [
      'level'      => $data['level'],
      'module'     => $data['module'],
      'action'     => $data['action'],
      'message'    => $data['message'],
      'ref_id'     => $data['ref_id'] ?? null,
      'user_id' => $this->session->userdata('user_id') ?? 0,
      'ip_address' => $this->input->ip_address(),
      'created_at' => date('Y-m-d H:i:s')
    ]);
  }

  public function get_logs($filter = [])
  {
    $this->db->select('
    l.*,
    u.nama AS nama_user,
    u.username
  ');
    $this->db->from('log_aktivitas l');
    $this->db->join('users u', 'u.id = l.user_id', 'left');

    if (!empty($filter['module'])) {
      $this->db->where('l.module', $filter['module']);
    }

    if (!empty($filter['level'])) {
      $this->db->where('l.level', $filter['level']);
    }

    return $this->db
      ->order_by('l.created_at', 'DESC')
      ->get()
      ->result();
  }

  public function markRead()
  {
    $data = json_decode(file_get_contents("php://input"), true);
    $ids = $data['ids'] ?? [];

    if (empty($ids)) {
      echo json_encode(['success' => false]);
      return;
    }

    $this->Log_model->mark_as_read($ids);
    echo json_encode(['success' => true]);
  }
}
