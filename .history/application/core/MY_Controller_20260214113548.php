<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    if ($this->session->userdata('login')) {

      $this->load->model('Notification_model');

      $user_id = $this->session->userdata('user_id');

      $this->global_data['notifications'] =
        $this->Notification_model->getUnreadByUser($user_id);

      $this->global_data['notif_count'] =
        $this->Notification_model->countUnread($user_id);
    }
  }

  protected function render($view, $data = [])
  {
    $data = array_merge($this->global_data ?? [], $data);
    $this->load->view($view, $data);
  }
}
