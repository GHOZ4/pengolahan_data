<?php
class Laporan_model extends CI_Model
{
    public function get_all()
    {
        return $this->db

            ->select('
                m.id_pembelajaran,

                j.jenis_pembelajaran,
                mp.metode_pelaksanaan,

                m.nama_kegiatan,
                m.tanggal_mulai,
                m.tanggal_selesai,
                m.jp,
                m.kuartal,
                m.klaster,

                u.penyelenggara as nama_penyelenggara
            ')

            ->from('db_ms_pembelajaran m')

            ->join(
                'db_ms_jenis_pembelajaran j',
                'j.id_jenis_pembelajaran = m.id_jenis_pembelajaran',
                'left'
            )

            ->join(
                'user u',
                'u.id_user = m.penyelenggara',
                'left'
            )

            ->join(
                'db_ms_metode_pelaksanaan mp',
                'mp.id_metode_pelaksanaan = m.id_metode_pelaksanaan',
                'left'
            )

            ->order_by(
                'm.id_pembelajaran',
                'DESC'
            )

            ->get()

            ->result();
    }

    public function get_all_filtered($kegiatan = '', $status = '', $unit = '', $keyword = '')
    {
        $this->db->select('
            a.nip,
            a.nama_peserta,
            a.status,
            a.unit,

            m.nama_kegiatan,
            m.jp,

            p.nilai_akhir
        ');

        $this->db->from('db_peserta_pembelajaran p');

        $this->db->join(
            'db_ms_aparatur a',
            'a.nip = p.nip'
        );

        $this->db->join(
            'db_ms_pembelajaran m',
            'm.id_pembelajaran = p.id_pembelajaran'
        );

        if (!empty($kegiatan)) {
            $this->db->like('m.nama_kegiatan', $kegiatan);
        }

        if (!empty($status)) {
            $this->db->like('a.status', $status);
        }

        if (!empty($unit)) {
            $this->db->like('a.unit', $unit);
        }

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('a.nama_peserta', $keyword);
            $this->db->or_like('a.nip', $keyword);
            $this->db->group_end();
        }

        return $this->db->get()->result();
    }

    public function get_filtered_by_user($id_user, $kegiatan = '', $status = '', $unit = '', $keyword = '')
    {
        $this->db->select('
            a.nip,
            a.nama_peserta,
            a.status,
            a.unit,

            m.nama_kegiatan,
            m.jp,

            p.nilai_akhir
        ');

        $this->db->from('db_peserta_pembelajaran p');

        $this->db->join(
            'db_ms_aparatur a',
            'a.nip = p.nip'
        );

        $this->db->join(
            'db_ms_pembelajaran m',
            'm.id_pembelajaran = p.id_pembelajaran'
        );

        $this->db->where('m.penyelenggara', $id_user);

        if (!empty($kegiatan)) {
            $this->db->like('m.nama_kegiatan', $kegiatan);
        }

        if (!empty($status)) {
            $this->db->like('a.status', $status);
        }

        if (!empty($unit)) {
            $this->db->like('a.unit', $unit);
        }

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('a.nama_peserta', $keyword);
            $this->db->or_like('a.nip', $keyword);
            $this->db->group_end();
        }

        return $this->db->get()->result();
    }

    public function get_by_user($id_user)
    {
        return $this->db

            ->select('
                a.nip,
                a.nama_peserta,
                a.status,
                a.unit,

                m.nama_kegiatan,
                m.jp,

                p.nilai_akhir
            ')

            ->from('db_peserta_pembelajaran p')

            ->join(
                'db_ms_aparatur a',
                'a.nip = p.nip'
            )

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = p.id_pembelajaran'
            )

            ->where(
                'm.penyelenggara',
                $id_user
            )

            ->get()

            ->result();
    }

    public function get_detail_laporan($id_pembelajaran)
    {
        $this->db->select('
            a.nip,
            a.nama_peserta,
            a.status,
            a.unit,

            m.nama_kegiatan,
            m.jp,

            p.nilai_akhir
        ');

        $this->db->from('db_peserta_pembelajaran p');

        $this->db->join(
            'db_ms_aparatur a',
            'a.nip = p.nip'
        );

        $this->db->join(
            'db_ms_pembelajaran m',
            'm.id_pembelajaran = p.id_pembelajaran'
        );

        $this->db->where(
            'p.id_pembelajaran',
            $id_pembelajaran
        );

        return $this->db->get()->result();
    }
}
