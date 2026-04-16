<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('User_model');
  }

  public function login()
  {
    $this->load->view('auth/login');
  }

  public function proses_login()
  {
    $input    = $this->input->post('username');
    $password = md5($this->input->post('password')); // ✅ MD5

    $user = $this->User_model->getUserLogin($input);

    if (!$user) {

      activity_log(
        'warning',
        'auth',
        'login_failed',
        'Login gagal: akun tidak ditemukan (' . $input . ')'

      );

      $this->session->set_flashdata('error', 'Akun tidak ditemukan');
      redirect('auth/login');
    }

    // ✅ BANDINGKAN MD5 DENGAN MD5
    if ($password !== $user->password) {


      activity_log(
        'warning',
        'auth',
        'login_failed',
        'Login gagal: password salah (' . $input . ')'
      );

      $this->session->set_flashdata('error', 'Password salah');
      redirect('auth/login');
    }

    // SESSION
    $this->session->set_userdata([
      'login'    => true,
      'user_id'  => $user->id,
      'nama'     => $user->nama,
      'username' => $user->username,
      'role'     => $user->role
    ]);

    activity_log(
      'info',
      'auth',
      'login_success',
      'User berhasil login'
    );

    // $this->session->set_userdata('show_guide', true);



    redirect('dashboard');
  }



  public function logout()
  {
    $this->session->sess_destroy();
    redirect('auth/login');
  }

  // public function test_md5()
  // {
  //   echo md5('123123');
  //   die;
  // }


}
