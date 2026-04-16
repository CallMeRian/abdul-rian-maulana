<?php
defined('BASEPATH') or exit('No direct script access allowed');

function activity_log($level, $module, $action, $message, $ref_id = null)
{
  $CI = &get_instance();
  $CI->load->model('Log_model');

  $CI->Log_model->insert([
    'level'   => $level,
    'module'  => $module,
    'action'  => $action,
    'message' => $message,
    'ref_id'  => $ref_id
  ]);
}
