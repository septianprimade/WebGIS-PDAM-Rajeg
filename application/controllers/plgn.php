<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
class plgn extends CI_Controller { 
    public function __construct()
    {
        parent::__construct();
        //Load Dependencies
        $this->load->model('Mplgn');// model yang diload
    }
    public function index() 
    { 
        $data= array( 
            'judul' => 'WebGIS Trainning', 
            'plgn'=> $this->Mplgn->tampil_data(),
            'content' => 'plgn/data' 
        ); 
        $this->load->view('layout/viewunion', $data, FALSE); 
    }
    function load_upt($id){

		$dataproc = $this->mmap->get_upt($id);

		echo json_encode($dataproc);

	}
    //Add a new item
    public function add()
    {   
    $this->form_validation->set_rules('idpel', 'ID Pelanggan', 'required', array(
            'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('nama', 'Nama Pelanggan', 'required', array(
        'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('status', 'Status', 'required', array(
        'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('jenis', 'Jenis', 'required', array(
        'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('perumahan', 'Nama Perumahan', 'required', array(
        'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('warna', 'Warna', 'required', array(
        'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('geojson', 'GeoJSON', 'required', array(
        'required' => '%s Harus Diisi !!!'
    ));
    if ($this->form_validation->run() == TRUE) {
        $config['upload_path']          = './assets/gambar/';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        $config['max_size']             = 4000;
        $this->upload->initialize($config);
        if (!$this->upload->do_upload('gambar')) {
            $data = array(
                'judul' => 'Add Data',
                'error_upload' => $this->upload->display_errors(),
                'content'   => 'plgn/add'
            );
             $this->load->view('layout/viewunion', $data, FALSE); 
        } else {
            $upload_data = array('uploads' => $this->upload->data());
            $config['image_library'] = 'gd2';
            $config['source_image'] = './assets/gambar/' . $upload_data['uploads']['file_name'];
            $this->load->library('image_lib', $config);
            $data = array(
                'id_plgn'  => $this->input->post('id_plgn'),
                'idpel'  => $this->input->post('idpel'),
                'nama'  => $this->input->post('nama'),
                'status'  => $this->input->post('status'),
                'jenis'  => $this->input->post('jenis'),
                'perumahan'  => $this->input->post('perumahan'),
                // 'warna' => $this->input->post('warna'),      
                'geojson' => $this->input->post('geojson'),
                'gambar' => $upload_data['uploads']['file_name'],
            );
            $this->Mplgn->add($data);
            $this->session->set_flashdata('pesan', 'Data Berhasil Disimpan !!!');
            redirect('plgn');
        }
    }
    $data = array(
        'judul' => 'Add Data',
        'content'   => 'plgn/add'
    );
     $this->load->view('layout/viewunion', $data, FALSE); 
    }
    // Edit a new item
    public function edit($id_plgn= null)
    {   
            $this->form_validation->set_rules('idpel', 'ID Pelanggan', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('nama', 'Nama Pelanggan', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('status', 'Status', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('jenis', 'jenis', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('perumahan', 'Nama Perumahan', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            // $this->form_validation->set_rules('warna', 'Warna', 'required', array(
            //     'required' => '%s Harus Diisi !!!'
            // ));
            // $this->form_validation->set_rules('geojson', 'GeoJSON', 'required', array(
            //     'required' => '%s Harus Diisi !!!'
            // ));
        // $this->form_validation->set_rules('nama', 'Nama Pelanggan', 'required', array(
        //     'required' => '%s Harus Diisi !!!'
        // ));
        // $this->form_validation->set_rules('longitude', 'Longitude', 'required', array(
        //     'required' => '%s Harus Diisi !!!'
        // ));
        // $this->form_validation->set_rules('latitude', 'latitude', 'required', array(
        //     'required' => '%s Harus Diisi !!!'
        // ));
        // $this->form_validation->set_rules('marker', 'Marker', 'required', array(
        //     'required' => '%s Harus Diisi !!!'
        // ));
        if ($this->form_validation->run() == TRUE) {
            $config['upload_path']          = './assets/gambar/';
            $config['allowed_types']        = 'gif|jpg|png|jpeg'; 
            $config['max_size']             = 4000; 
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('gambar')) {
                $data = array(
                    'judul' => 'edit Data',
                    'error_upload' => $this->upload->display_errors(),
                    'plgn' => $this->Mplgn->detail($id_plgn),
                    'content'   => 'plgn/edit'
                );
                 $this->load->view('layout/viewunion', $data, FALSE); 
            } else {
                $upload_data = array('uploads' => $this->upload->data());
                $config['image_library'] = 'gd2';
                $config['source_image'] = './assets/gambar/' . $upload_data['uploads']['file_name'];
                $this->load->library('image_lib', $config);
                $data = array(
                    'id_plgn'=>$id_plgn,
                    'idpel'  => $this->input->post('idpel'),
                    'nama'  => $this->input->post('nama'),
                    'status'  => $this->input->post('status'),
                    'jenis'  => $this->input->post('jenis'),
                    'perumahan'  => $this->input->post('perumahan'),
                    // 'warna' => $this->input->post('warna'),       
                    'geojson' => $this->input->post('geojson'),
                    'gambar' => $upload_data['uploads']['file_name'],
                );
                $this->Mplgn->edit($data);
            $this->session->set_flashdata('pesan', 'Data Berhasil diperbarui !!!');
            redirect('plgn');
        }

                $data = array(
                    'id_plgn'=>$id_plgn,
                    'idpel'  => $this->input->post('idpel'),
                    'nama'  => $this->input->post('nama'),
                    'status'  => $this->input->post('status'),
                    'jenis'  => $this->input->post('jenis'),
                    'perumahan'  => $this->input->post('perumahan'),
                    // 'warna' => $this->input->post('warna'),       
                    'geojson' => $this->input->post('geojson'),         
                );
                $this->Mplgn->edit($data);
                $this->session->set_flashdata('pesan', 'Data Berhasil diperbarui !!!');
                redirect('plgn');
            }
            $data = array(
                'judul' => 'edit Data',     
                'plgn' => $this->Mplgn->detail($id_plgn),
                'content'   => 'plgn/edit'
            );
            $this->load->view('layout/viewunion', $data, FALSE); 
            }
            //Delete one item
        public function delete($id_plgn)
        {   
            $data = array('id_plgn' => $id_plgn);
            $this->Mplgn->delete($data);
            $this->session->set_flashdata('sukses', 'Data Berhasil Dihapus !!!');
            redirect('plgn');
        }  
} 
/* End of file plgn.php */ 