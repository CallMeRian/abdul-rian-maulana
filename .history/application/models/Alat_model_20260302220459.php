<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Alat_model extends CI_Model
{
  protected $table = 'alat';
  public function countAll()
  {
    return $this->db->count_all($this->table);
  }

  // alat kondisi baik
  public function countBaik()
  {
    return $this->db->where('kondisi', 'baik')->count_all_results('alat');
  }

  // alat kondisi rusak
  public function countRusak()
  {
    return $this->db->where('kondisi', 'rusakberat')->count_all_results('alat');
  }

  // stok kritis (misal stok <= 3)
  public function countStokKritis()
  {
    return $this->db->where('stok <=', 3)->count_all_results('alat');
  }



  public function get_all()
  {
    $this->db->select('alat.*, kategori.nama_kategori');
    $this->db->from('alat');
    $this->db->join('kategori', 'kategori.id = alat.kategori_id');
    return $this->db->get('alat')->result();
  }

  public function generate_kode_alat()
  {
    $this->db->select('kode_alat');
    $this->db->from('alat');
    $this->db->order_by('id', 'DESC');
    $this->db->limit(1);

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      $lastKode = $query->row()->kode_alat; // ALT-0007
      $angka = (int) substr($lastKode, 4);
      $angka++;
      return 'ALT-' . str_pad($angka, 4, '0', STR_PAD_LEFT);
    } else {
      return 'ALT-0001';
    }
  }

  public function get_by_id($id)
  {
    return $this->db->get_where('alat', ['id' => $id])->row();
  }

  public function insert($data)
  {
    return $this->db->insert('alat', $data);
  }

  public function update($id, $data)
  {
    return $this->db->where('id', $id)->update('alat', $data);
  }

  public function delete($id)
  {
    return $this->db->delete('alat', ['id' => $id]);
  }
}
