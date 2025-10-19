<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mgeotag extends CI_Model {  // nama class harus sesuai dengan nama file

    public function tampil_data()
    {
        $this->db->select('*');
        $this->db->from('geotag');// Tabel yang digunakan        
        $this->db->order_by('id_geotag', 'desc');// Id yang di tabel
        return $this->db->get()->result();
    }
    public function load($data)
    {
        $jenis = $_GET['jenis'];
        $data = $this->db->get_where('geotag', ['jenis'=>$jenis])-> result();
    }    
    public function add($data)
    {
        $this->db->insert('geotag', $data);
    }
    public function detail($id_geotag)
    {
        $this->db->select('*');
        $this->db->from('geotag');
        $this->db->where('id_geotag', $id_geotag);
        return $this->db->get()->row();
    }

    public function edit($data)
    {
        $this->db->where('id_geotag', $data['id_geotag']);
        $this->db->update('geotag', $data);
    } 
    public function delete($data)
    {
        $this->db->where('id_geotag', $data['id_geotag']);
        $this->db->delete('geotag', $data);
    }
}

/* End of file model geotag.php */ 