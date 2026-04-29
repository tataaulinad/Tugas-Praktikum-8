<?php
class Post_model extends CI_Model {

    public function get_all(){
        return $this->db->get('laporan')->result();
    }

    public function insert($data){
        return $this->db->insert('laporan',$data);
    }

    public function delete($id){
        return $this->db->delete('laporan',['id'=>$id]);
    }

    public function get_by_id($id){
        return $this->db->get_where('laporan',['id'=>$id])->row();
    }

    public function update($id,$data){
        return $this->db->update('laporan',$data,['id'=>$id]);
    }
}