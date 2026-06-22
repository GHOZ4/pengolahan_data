<?php
class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Laporan_model');
    }

    public function index()
    {
        $id_user =
            $this->session->userdata('id_user');

        $data['title'] = 'Laporan';

        $data['laporan'] =
            $this->Laporan_model
            ->get_by_user($id_user);

        $data['no'] = 1;

        $this->load->view(
            'templates/user/header',
            $data
        );

        $this->load->view(
            'templates/user/sidebar'
        );

        $this->load->view(
            'user/laporan',
            $data
        );

        $this->load->view(
            'templates/user/footer'
        );
    }

    public function export_pdf()
    {
        $id_user = $this->session->userdata('id_user');

        $kegiatan = $this->input->get('kegiatan', true);
        $status   = $this->input->get('status', true);
        $unit     = $this->input->get('unit', true);
        $keyword  = $this->input->get('keyword', true);

        $data['laporan'] = $this->Laporan_model->get_filtered_by_user(
            $id_user,
            $kegiatan,
            $status,
            $unit,
            $keyword
        );

        if (empty($data['laporan'])) {
            $this->session->set_flashdata('error', 'Tidak ada data untuk diekspor');
            redirect('user/laporan');
            return;
        }

        $autoload = APPPATH . '../vendor/autoload.php';

        if (!file_exists($autoload)) {
            $this->session->set_flashdata('error', 'Library PDF belum terpasang. Jalankan composer install dan pastikan dompdf tersedia.');
            redirect('user/laporan');
            return;
        }

        require_once $autoload;

        $html = $this->load->view('laporan_pdf', $data, true);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_pelatihan.pdf', ['Attachment' => true]);
    }
}
