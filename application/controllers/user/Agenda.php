<?php
class Agenda extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Agenda_model');
        $this->load->model('Penyelenggara_model');
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['title'] = 'Data Agenda';
        $data['agenda'] = $this->Agenda_model->get_by_user($id_user);

        $data['jenis'] = $this->db
            ->get('db_ms_jenis_pembelajaran')
            ->result();

        $data['metode'] = $this->db
            ->get('db_ms_metode_pelaksanaan')
            ->result();

        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/sidebar');
        $this->load->view('user/agenda', $data);
        $this->load->view('templates/user/footer');
    }

    public function lihat_peserta($id_pembelajaran)
    {
        $data['title'] = 'Peserta Penyelenggara';

        $id_user = $this->session->userdata('id_user');

        $data['peserta'] = $this->db

            ->select('a.*')

            ->from('db_ms_aparatur a')

            ->join(
                'db_peserta_pembelajaran pp',
                'pp.nip = a.nip'
            )

            ->join(
                'db_ms_pembelajaran m',
                'm.id_pembelajaran = pp.id_pembelajaran'
            )

            ->where(
                'pp.id_pembelajaran',
                $id_pembelajaran
            )

            ->group_by('a.nip')

            ->get()

            ->result();

        // FILTER
        $data['unit'] = $this->db
            ->distinct()
            ->select('unit')
            ->where('unit !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['jabatan'] = $this->db
            ->distinct()
            ->select('jabatan')
            ->where('jabatan !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['eselon1'] = $this->db
            ->distinct()
            ->select('eselon1')
            ->where('eselon1 !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['eselon2'] = $this->db
            ->distinct()
            ->select('eselon2')
            ->where('eselon2 !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['status'] = $this->db
            ->distinct()
            ->select('status')
            ->where('status !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/sidebar');
        $this->load->view('user/lihat_peserta', $data);
        $this->load->view('templates/user/footer');
    }

    public function tambah()
    {
        $data = [

            'id_jenis_pembelajaran' =>
            $this->input->post('jenis'),

            'id_metode_pelaksanaan' =>
            $this->input->post('metode'),

            'nama_kegiatan' =>
            $this->input->post('nama'),

            'tanggal_mulai' =>
            $this->input->post('tgl_mulai'),

            'tanggal_selesai' =>
            $this->input->post('tgl_selesai'),

            'jp' =>
            $this->input->post('jp'),

            'kuartal' =>
            $this->input->post('kuartal'),

            'klaster' =>
            $this->input->post('klaster'),

            'penyelenggara' =>
            $this->session->userdata('id_user')
        ];

        $this->db->insert(
            'db_ms_pembelajaran',
            $data
        );

        redirect('user/agenda');
    }
}