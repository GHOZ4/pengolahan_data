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
        $data['title'] = 'Dashboard';

        // ambil status pegawai
        $status = $this->Dashboard_model
            ->get_status_pegawai();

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
            $this->Dashboard_model->count_peserta();

        $data['kegiatan'] =
            $this->Dashboard_model->count_kegiatan();

        // chart
        $data['status_pegawai'] = $status;

        $data['asal'] =
            $this->Dashboard_model->get_asal();

        $data['jk'] =
            $this->Dashboard_model->get_jk();

        $data['grafik_tahun'] =
            $this->Dashboard_model->grafik_tahun();

        $data['grafik_jenis'] =
            $this->Dashboard_model->grafik_jenis();

        $this->load->view(
            'templates/admin/header',
            $data
        );

        $this->load->view(
            'templates/admin/sidebar'
        );

        $this->load->view(
            'admin/dashboard',
            $data
        );

        $this->load->view(
            'templates/admin/footer'
        );
    }
}
