<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class login extends CI_Model {
   public function is_login()
   {
    $is_login = $this->session->userdata('login');
    if (!empty($is_login))
    {
        return true;
    }else {
        return false;
    }
   }
   public function do_login()
   {
    $post = $this->input->post();
    if (!empty($post))
    {
        $username = @$post['username'];
        $password = @$post ['password'];
        $user = $this->db->select('*');
                $this->db->from('users');
                $this->db->where('username = ?', $username)->row_array();
        // $this->db->query ('SELECT * FROM users WHERE username = ?', $username)->row_array();
        if (!empty($user))
        {
            if ($user['password']==$password){
              redirect(base_url());  
            }else{
                return 'maaf user dan sandi tidak sesuai';
            }
        }else{
            return 'maaf user'.$username.'tidak terdaftar';
        }
    }
   }
}