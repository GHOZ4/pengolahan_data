<?php
class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['title'] = 'Dashboard';

        // ambil status pegawai
        $status = $this->Dashboard_model
            ->get_status_pegawai($id_user);

        $data['pns'] = 0;
        $data['pppk'] = 0;

        foreach ($status as $s) {

            if ($s->status_pegawai == 'PNS') {

                $data['pns'] = $s->total;
            } else {

                $data['pppk'] = $s->total;
            }
        }

        // card
        $data['total_peserta'] =
            $this->Dashboard_model->count_peserta($id_user);

        $data['kegiatan'] =
            $this->Dashboard_model->count_kegiatan($id_user);

        // chart
        $data['status_pegawai'] = $status;

        $data['asal'] =
            $this->Dashboard_model->get_asal($id_user);

        $data['jk'] =
            $this->Dashboard_model->get_jk($id_user);

        $data['grafik_tahun'] =
            $this->Dashboard_model->grafik_tahun($id_user);

        $data['grafik_jenis'] =
            $this->Dashboard_model->grafik_jenis($id_user);

        $this->load->view(
            'templates/user/header',
            $data
        );

        $this->load->view(
            'templates/user/sidebar'
        );

        $this->load->view(
            'user/dashboard',
            $data
        );

        $this->load->view(
            'templates/user/footer'
        );
    }
}