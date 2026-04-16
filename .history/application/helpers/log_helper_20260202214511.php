<?php
function activity_log($level, $module, $action, $message, $ref_id = null)
{
  $CI = &get_instance();
  $CI->load->model('Log_model');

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

}
