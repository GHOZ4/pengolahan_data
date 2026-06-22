<?php
class Penyelenggara_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('
            u.id_user,
            u.penyelenggara,
            u.username,
            COUNT(m.id_pembelajaran) as jumlah_kegiatan
        ');

        $this->db->from('user u');

        $this->db->where('u.role', 2);

        $this->db->join(
            'db_ms_pembelajaran m',
            'm.penyelenggara = u.id_user',
            'left'
        );

        $this->db->group_by('u.id_user');

        $this->db->order_by(
            'u.penyelenggara',
            'ASC'
        );

        return $this->db->get()->result();
    }
}