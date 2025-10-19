<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        //load Dependencies
        // $this->load->model('AuthModel');
        // if(!$this->AuthModel->is_login()){
        //     redirect('auth/login');
        // }
        $this->load->model('Mgeotag');// model yang diload
        $this->load->model('Mplgn');// model yang diload
        $this->load->model('login');// model yang diload
    }
    public function index()
    {
        $data= array(
            'judul' => 'WebGIS Trainning',
            'content' => 'peta_leaflet',
            'geotag'=> $this->Mgeotag->tampil_data(),
            'plgn'=> $this->Mplgn->tampil_data(),
            'login'=> $this->login->is_login()
        );
        $this->load->view('layout/viewunion', $data, FALSE);
        

    }
}
/* End of file Home.php */ 