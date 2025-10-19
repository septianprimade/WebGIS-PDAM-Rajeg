<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
class geotag extends CI_Controller { 
    public function __construct()
    {
        parent::__construct();
        //Load Dependencies
        $this->load->model('Mgeotag');// model yang diload
    }
    public function index() 
    { 
        $data= array( 
            'judul' => 'WebGIS Trainning', 
            'geotag'=> $this->Mgeotag->tampil_data(),
            'content' => 'geotag/data' 
        ); 
        $this->load->view('layout/viewunion', $data, FALSE); 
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
    $this->form_validation->set_rules('longitude', 'Longitude', 'required', array( 
        'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('latitude', 'latitude', 'required', array(
        'required' => '%s Harus Diisi !!!'
    ));
    $this->form_validation->set_rules('marker', 'Marker', 'required', array(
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
                'content'   => 'geotag/add'
            );
             $this->load->view('layout/viewunion', $data, FALSE); 
        } else {
            $upload_data = array('uploads' => $this->upload->data());
            $config['image_library'] = 'gd2';
            $config['source_image'] = './assets/gambar/' . $upload_data['uploads']['file_name'];
            $this->load->library('image_lib', $config);
            $data = array(
                'id_geotag'  => $this->input->post('id_geotag'),
                'idpel'  => $this->input->post('idpel'),
                'nama'  => $this->input->post('nama'),
                'status'  => $this->input->post('status'),
                'jenis'  => $this->input->post('jenis'),
                'perumahan'  => $this->input->post('perumahan'),      
                'latitude' => $this->input->post('latitude'),
                'longitude' => $this->input->post('longitude'),
                'marker' => $this->input->post('marker'),
                'gambar' => $upload_data['uploads']['file_name'],
            );
            $this->Mgeotag->add($data);
            $this->session->set_flashdata('pesan', 'Data Berhasil Disimpan !!!');
            redirect('geotag');
        }
    }
    $data = array(
        'judul' => 'Add Data',
        'content'   => 'geotag/add'
    );
     $this->load->view('layout/viewunion', $data, FALSE); 
    }
    // Edit a new item
    public function edit($id_geotag= null)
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
            $this->form_validation->set_rules('Jenis', 'Jenis', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('perumahan', 'Nama Perumahan', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('longitude', 'Longitude', 'required', array( 
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('latitude', 'latitude', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
            $this->form_validation->set_rules('marker', 'Marker', 'required', array(
                'required' => '%s Harus Diisi !!!'
            ));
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
                    'geotag' => $this->Mgeotag->detail($id_geotag),
                    'content'   => 'geotag/edit'
                );
                 $this->load->view('layout/viewunion', $data, FALSE); 
            } else {
                $upload_data = array('uploads' => $this->upload->data());
                $config['image_library'] = 'gd2';
                $config['source_image'] = './assets/gambar/' . $upload_data['uploads']['file_name'];
                $this->load->library('image_lib', $config);
                $data = array(
                    'id_geotag'=>$id_geotag,
                    'idpel'  => $this->input->post('idpel'),
                    'nama'  => $this->input->post('nama'),
                    'status'  => $this->input->post('status'),
                    'jenis'  => $this->input->post('jenis'),
                    'perumahan'  => $this->input->post('perumahan'),       
                    'latitude' => $this->input->post('latitude'),
                    'longitude' => $this->input->post('longitude'),
                    'marker' => $this->input->post('marker'),
                    'gambar' => $upload_data['uploads']['file_name'],
                );
                $this->Mgeotag->edit($data);
            $this->session->set_flashdata('pesan', 'Data Berhasil diperbarui !!!');
            redirect('geotag');
        }

                $data = array(
                    'id_geotag'=>$id_geotag,
                    'idpel'  => $this->input->post('idpel'),
                    'nama'  => $this->input->post('nama'),
                    'status'  => $this->input->post('status'),
                    'jenis'  => $this->input->post('jenis'),
                    'perumahan'  => $this->input->post('perumahan'),       
                    'latitude' => $this->input->post('latitude'),
                    'longitude' => $this->input->post('longitude'),
                    'marker' => $this->input->post('marker'),           
                );
                $this->Mgeotag->edit($data);
                $this->session->set_flashdata('pesan', 'Data Berhasil diperbarui !!!');
                redirect('geotag');
            }
            $data = array(
                'judul' => 'edit Data',     
                'geotag' => $this->Mgeotag->detail($id_geotag),
                'content'   => 'geotag/edit'
            );
            $this->load->view('layout/viewunion', $data, FALSE); 
            }
            //Delete one item
        public function delete($id_geotag)
        {   
            $data = array('id_geotag' => $id_geotag);
            $this->Mgeotag->delete($data);
            $this->session->set_flashdata('sukses', 'Data Berhasil Dihapus !!!');
            redirect('geotag');
        }  
} 
/* End of file geotag.php */ 