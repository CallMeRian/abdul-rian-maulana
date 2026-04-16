<?php
class Notification_model extends CI_Model
{
  public function insert($data)
  {
    return $this->db->insert('notifications', $data);
  }

  public function getByUser($user_id)
  {
    return $this->db
      ->select('notifications.*, users.nama, users.role, users.foto')
      ->from('notifications')
      ->join('users', 'users.id = notifications.sender_id')
      ->where('notifications.user_id', $user_id)
      ->order_by('notifications.created_at', 'DESC')
      ->get()
      ->result();
  }
  public function countUnread($user_id)
  {
    return $this->db
      ->where('user_id', $user_id)
      ->where('is_read', 0)
      ->count_all_results('notifications');
  }

  public function markAsRead($id)
  {
    $this->db
      ->where('id', $id)
      ->update('notifications', ['is_read' => 1]);
  }

  // public function getUnread()
  // {
  //   return $this->db
  //     ->where('is_read', 0)
  //     ->order_by('created_at', 'DESC')
  //     ->get('notifications')
  //     ->result();
  // }
  public function getUnreadByUser($user_id)
  {
    return $this->db
      ->where('user_id', $user_id)
      ->where('is_read', 0)
      ->order_by('created_at', 'DESC')
      ->get('notifications')
      ->result();
  }
}
