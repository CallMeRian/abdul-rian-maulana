<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori_model extends CI_Model
{
  public function getAll()
  {
    return $this->db->get('kategori')->result();
  }

  public function insert($data)
  {
    return $this->db->insert('kategori', $data);
  }

  public function getById($id)
  {
    return $this->db->get_where('kategori', ['id' => $id])->row();
  }

  public function update($id, $data)
  {
    $this->db->where('id', $id);
    return $this->db->update('kategori', $data);
  }

  public function delete($id)
  {
    return $this->db->delete('kategori', ['id' => $id]);
  }
}
