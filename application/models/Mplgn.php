<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mplgn extends CI_Model {  // nama class harus sesuai dengan nama file

    public function tampil_data()
    // {
    //     $query = $this->db->query('SELECT * FROM plgn');
    //     $rows = $query->result_array();
    // }
    
    {
        $this->db->select('*');
        $this->db->from('plgn');// Tabel yang digunakan        
        $this->db->order_by('id_plgn', 'desc');// Id yang di tabel
        $this->db->limit(2000, 0);
        return $this->db->get()->result();
    }
    // public function load($data)
    // {
    //     $jenis = $_GET['jenis'];
    //     $data = $this->db->get_where('plgn', ['jenis'=>$jenis])-> result();
    // }    
    public function add($data)
    {
        $this->db->insert('plgn', $data);
    }
    public function detail($id_plgn)
    {
        $this->db->select('*');
        $this->db->from('plgn');
        $this->db->where('id_plgn', $id_plgn);
        return $this->db->get()->row();
    }

    public function edit($data)
    {
        $this->db->where('id_plgn', $data['id_plgn']);
        $this->db->update('plgn', $data);
    } 
    public function delete($data)
    {
        $this->db->where('id_plgn', $data['id_plgn']);
        $this->db->delete('plgn', $data);
    }
    public function jml_plgn()
    {
        $this->db->select('*');
        $this->db->from('plgn');
        return $this->db->get()->num_rows();
    }
    public function jml_plgn_co()
    {
        $this->db->select('*');
        $this->db->from('plgn');
        $this->db->where('jenis','nonkomersial');

        return $this->db->get()->num_rows();
    }
    public function jml_plgn_to()
    {
        $this->db->select('*');
        $this->db->from('plgn');
        $this->db->where('jenis','komersial');

        return $this->db->get()->num_rows();
    }
    function get_upt($id){
        if($id == 6){
          $sql = "select *, upt".$id."_remark.nama_das as name, st_asgeojson(geom) as geomnya from upt".$id."_remark";
        }else{
          $sql = "select *, upt".$id.".namobj as name, st_asgeojson(geom) as geomnya from upt".$id;
        }
}
}
/* End of file model plgn.php */ 