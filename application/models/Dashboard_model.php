<?php
class Dashboard_model extends CI_Model
{

    public function count_peserta($id_user = null)
    {
        $this->db

            ->select('COUNT(DISTINCT pp.nip) as total')

            ->from('db_peserta_pembelajaran pp')

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            );

        if ($id_user != null) {

            $this->db->where(
                'm.penyelenggara',
                $id_user
            );
        }

        return $this->db
            ->get()
            ->row()
            ->total;
    }

    public function count_kegiatan($id_user = null)
    {
        if ($id_user != null) {

            $this->db->where(
                'penyelenggara',
                $id_user
            );
        }

        return $this->db
            ->count_all_results('db_ms_pembelajaran');
    }

    public function get_status_pegawai($id_user = null)
    {
        $this->db

            ->select("
            CASE 
                WHEN SUBSTRING(a.nip, 13, 2) = '21'
                THEN 'PPPK'
                ELSE 'PNS'
            END AS status_pegawai,

            COUNT(DISTINCT a.nip) as total
        ")

            ->from('db_peserta_pembelajaran pp')

            ->join(
                'db_ms_aparatur a',
                'a.nip = pp.nip'
            )

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            );

        if ($id_user != null) {

            $this->db->where(
                'm.penyelenggara',
                $id_user
            );
        }

        return $this->db

            ->group_by('status_pegawai')

            ->get()

            ->result();
    }

    public function get_asal($id_user = null)
    {
        $this->db

            ->select("
                CASE 
                    WHEN TRIM(LOWER(a.unit)) = 'kementerian perdagangan'
                    THEN 'Kemendag'
                    ELSE 'Lainnya'
                END as asal,

                COUNT(*) as total
            ")

            ->from('db_peserta_pembelajaran pp')

            ->join(
                'db_ms_aparatur a',
                'a.nip = pp.nip'
            )

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            );

        if ($id_user != null) {

            $this->db->where(
                'm.penyelenggara',
                $id_user
            );
        }

        return $this->db
            ->group_by('asal')
            ->get()
            ->result();
    }

    public function get_jk($id_user = null)
    {
        $this->db

            ->select("
                CASE 
                    WHEN SUBSTRING(a.nip,15,1) = '1'
                    THEN 'Laki-laki'

                    WHEN SUBSTRING(a.nip,15,1) = '2'
                    THEN 'Perempuan'

                    ELSE 'Lainnya'
                END as jenis_kelamin,

                COUNT(*) as total
            ")

            ->from('db_peserta_pembelajaran pp')

            ->join(
                'db_ms_aparatur a',
                'a.nip = pp.nip'
            )

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            );

        if ($id_user != null) {

            $this->db->where(
                'm.penyelenggara',
                $id_user
            );
        }

        return $this->db
            ->group_by('jenis_kelamin')
            ->get()
            ->result();
    }

    public function grafik_tahun($id_user = null)
    {
        $this->db
            ->select("
            YEAR(m.tanggal_mulai) as tahun,
            COUNT(DISTINCT pp.nip) as total
        ")
            ->from('db_peserta_pembelajaran pp')

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            );

        if ($id_user != null) {

            $this->db->where(
                'm.penyelenggara',
                $id_user
            );
        }

        return $this->db
            ->group_by('YEAR(m.tanggal_mulai)')
            ->order_by('tahun', 'ASC')
            ->get()
            ->result();
    }

    public function grafik_jenis($id_user = null)
    {
        $this->db
            ->select("
            jp.jenis_pembelajaran,
            COUNT(DISTINCT pp.nip) as total
        ")

            ->from('db_peserta_pembelajaran pp')

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            )

            ->join(
                'db_ms_jenis_pembelajaran jp',
                'jp.id_jenis_pembelajaran = m.id_jenis_pembelajaran'
            );

        if ($id_user != null) {

            $this->db->where(
                'm.penyelenggara',
                $id_user
            );
        }

        return $this->db
            ->group_by('jp.jenis_pembelajaran')
            ->get()
            ->result();
    }
}
