<?php
class Peserta_model extends CI_Model
{

    public function get_all()
    {
        $peserta = $this->db

            ->select("
                *,

                CASE 
                    WHEN SUBSTRING(nip,13,2) = '21'
                    THEN 'PPPK'

                    ELSE 'PNS'
                END as status_pegawai
            ")

            ->get('db_ms_aparatur')

            ->result();

        foreach ($peserta as $p) {

            $p->pelatihan = $this->db

                ->select('
                    m.nama_kegiatan,
                    m.jp,
                    pp.nilai_akhir
                ')

                ->from('db_peserta_pembelajaran pp')

                ->join(
                    'db_ms_pembelajaran m',
                    'm.id_pembelajaran = pp.id_pembelajaran'
                )

                ->where('pp.nip', $p->nip)

                ->get()

                ->result();
        }

        return $peserta;
    }

    public function get_by_user($id_user)
    {
        $peserta = $this->db

            ->select("
                a.*,

                CASE 
                    WHEN SUBSTRING(a.nip,13,2) = '21'
                    THEN 'PPPK'

                    ELSE 'PNS'
                END as status_pegawai
            ")

            ->from('db_ms_aparatur a')

            ->join(
                'db_peserta_pembelajaran pp',
                'pp.nip = a.nip'
            )

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            )

            ->where('m.penyelenggara', $id_user)

            ->group_by('a.nip')

            ->get()

            ->result();

        foreach ($peserta as $p) {

            $p->pelatihan = $this->db

                ->select('
                    m.nama_kegiatan,
                    m.jp,
                    pp.nilai_akhir
                ')

                ->from('db_peserta_pembelajaran pp')

                ->join(
                    'db_ms_pembelajaran m',
                    'm.id_pembelajaran = pp.id_pembelajaran'
                )

                ->where('pp.nip', $p->nip)

                ->where('m.penyelenggara', $id_user)

                ->get()

                ->result();
        }

        return $peserta;
    }
}