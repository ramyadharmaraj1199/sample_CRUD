<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function create($data) {
        $this->db->insert($this->table, $data);
        if ($this->db->affected_rows() > 0) return $this->db->insert_id();
        return false;
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_by_email($email) {
        return $this->db->where('email',$email)->get($this->table)->row();
    }

    public function get_all() {
        return $this->db->order_by('id','desc')->get($this->table)->result();
    }

    public function update($id,$data) {
        $this->db->where('id',$id)->update($this->table,$data);
        return $this->db->affected_rows() >= 0;
    }   

}
