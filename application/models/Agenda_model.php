<?php

class Agenda_model extends CI_Model
{
    private $table = 'db_ms_pembelajaran';

    public function get_all()
    {
        return $this->db

            ->select('
                m.id_pembelajaran,
                m.id_jenis_pembelajaran,
                m.id_metode_pelaksanaan,

                m.penyelenggara,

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

            ->from($this->table . ' m')

            ->join(
                'db_ms_jenis_pembelajaran j',
                'j.id_jenis_pembelajaran = m.id_jenis_pembelajaran',
                'left'
            )

            ->join(
                'db_ms_metode_pelaksanaan mp',
                'mp.id_metode_pelaksanaan = m.id_metode_pelaksanaan',
                'left'
            )

            ->join(
                'user u',
                'u.id_user = m.penyelenggara',
                'left'
            )

            ->order_by('m.id_pembelajaran', 'DESC')

            ->get()

            ->result();
    }

    public function get_by_user($id_user)
    {
        return $this->db

            ->select('
            m.id_pembelajaran,
            m.id_jenis_pembelajaran,
            m.id_metode_pelaksanaan,

            m.penyelenggara,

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

            ->from($this->table . ' m')

            ->join(
                'db_ms_jenis_pembelajaran j',
                'j.id_jenis_pembelajaran = m.id_jenis_pembelajaran',
                'left'
            )

            ->join(
                'db_ms_metode_pelaksanaan mp',
                'mp.id_metode_pelaksanaan = m.id_metode_pelaksanaan',
                'left'
            )

            ->join(
                'user u',
                'u.id_user = m.penyelenggara',
                'left'
            )

            ->where('m.penyelenggara', $id_user)

            ->order_by('m.id_pembelajaran', 'DESC')

            ->get()

            ->result();
    }

    public function get_jenis()
    {
        return $this->db
            ->get('db_ms_jenis_pembelajaran')
            ->result();
    }

    public function get_metode()
    {
        return $this->db
            ->get('db_ms_metode_pelaksanaan')
            ->result();
    }

    public function get_penyelenggara()
    {
        return $this->db
            ->where('role', 2)
            ->get('user')
            ->result();
    }

    public function insert($data)
    {
        return $this->db
            ->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db

            ->where('id_pembelajaran', $id)

            ->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->delete(
            'db_peserta_pembelajaran',
            ['id_pembelajaran' => $id]
        );

        return $this->db->delete(
            $this->table,
            ['id_pembelajaran' => $id]
        );
    }

    public function get_filter($field)
    {
        return $this->db

            ->distinct()

            ->select($field)

            ->where($field . ' !=', '')

            ->get('db_ms_aparatur')

            ->result();
    }

    public function get_peserta_agenda($id_pembelajaran)
    {
        $peserta = $this->db

            ->select("
                a.*,
                IF(pp.nip IS NOT NULL, 1, 0) as ikut
            ")

            ->from('db_ms_aparatur a')

            ->join(
                'db_peserta_pembelajaran pp',

                "pp.nip = a.nip
                AND pp.id_pembelajaran = " .
                    $this->db->escape($id_pembelajaran),

                'left'
            )

            ->get()

            ->result();

        // ambil semua pelatihan sekaligus
        $pelatihan = $this->db

            ->select('
                pp.nip,
                m.nama_kegiatan
            ')

            ->from('db_peserta_pembelajaran pp')

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            )

            ->get()

            ->result();

        // grouping
        $listPelatihan = [];

        foreach ($pelatihan as $p) {
            $listPelatihan[$p->nip][] =
                $p->nama_kegiatan;
        }

        // inject ke peserta
        foreach ($peserta as $p) {
            $p->pelatihan =
                $listPelatihan[$p->nip] ?? [];
        }

        return $peserta;
    }

    public function update_peserta(
        $id_pembelajaran,
        $peserta = []
    ) {
        $this->db->delete(
            'db_peserta_pembelajaran',
            ['id_pembelajaran' => $id_pembelajaran]
        );

        if (empty($peserta)) {
            return;
        }

        $insert = [];

        foreach ($peserta as $nip) {
            $insert[] = [
                'id_pembelajaran' => $id_pembelajaran,
                'nip' => $nip
            ];
        }

        $this->db->insert_batch(
            'db_peserta_pembelajaran',
            $insert
        );
    }
}
