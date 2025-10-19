<?php
defined('BASEPATH') OR exit('no direct script access allowed');

class Dashboard extends CI_Controller{
 
 public function index()
 {
  $this->load->library('session');
  if(!$this->session->userdata('USERID')) //jika belum login
  {
   $this->load->helper('url');
   redirect('/login'); //redirect ke controller login
  }
  else echo "Ini dashboard"; //jika sudah login
 }
}
?>
