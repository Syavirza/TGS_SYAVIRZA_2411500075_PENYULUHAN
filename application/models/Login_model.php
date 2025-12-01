<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function check_login($email, $password) {
        // Query untuk mencari user berdasarkan email
        $this->db->where('email', $email);
        $query = $this->db->get('user');
        
        if($query->num_rows() == 1) {
            $user = $query->row();
            
            // Verifikasi password (asumsi password disimpan tanpa hash)
            // Jika menggunakan password_hash(), gunakan password_verify()
            if($user->password === $password) {
                return $user;
            }
        }
        
        return false;
    }
}