<?php
class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Laporan_model'); // WAJIB
    }

    public function index()
    {

        $data['title'] = 'Laporan';
        $data['laporan'] = $this->Laporan_model->get_all(); // INI YANG KURANG
        $data['no'] = 1;

        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar');
        $this->load->view('admin/laporan', $data);
        $this->load->view('templates/admin/footer');
    }

    public function lihat_laporan($id_pembelajaran)
    {
        $data['title'] = 'Detail Laporan';

        $data['laporan'] =
            $this->Laporan_model
            ->get_detail_laporan($id_pembelajaran);

        if (empty($data['laporan'])) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan');
            redirect('admin/laporan');
            return;
        }

        $data['no'] = 1;

        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar');
        $this->load->view('admin/lihat_laporan', $data);
        $this->load->view('templates/admin/footer');
    }

    public function export_pdf()
    {
        $kegiatan = $this->input->get('kegiatan', true);
        $status   = $this->input->get('status', true);
        $unit     = $this->input->get('unit', true);
        $keyword  = $this->input->get('keyword', true);

        try {
            $data['laporan'] = $this->Laporan_model->get_all_filtered(
                $kegiatan,
                $status,
                $unit,
                $keyword
            );

            if (empty($data['laporan'])) {
                $this->session->set_flashdata('error', 'Tidak ada data untuk diekspor');
                redirect('admin/laporan');
                return;
            }

            $autoload = APPPATH . '../vendor/autoload.php';

            if (!file_exists($autoload)) {
                $this->session->set_flashdata('error', 'Library PDF belum terpasang. Jalankan composer install dan pastikan dompdf tersedia.');
                redirect('admin/laporan');
                return;
            }

            require_once $autoload;

            $html = $this->load->view(
                'laporan_pdf',
                $data,
                true
            );

            $dompdf = new \Dompdf\Dompdf();

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream(
                "laporan_pelatihan.pdf",
                ["Attachment" => true]
            );
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Gagal membuat laporan: ' . $e->getMessage());
            redirect('admin/laporan');
        }
    }
}