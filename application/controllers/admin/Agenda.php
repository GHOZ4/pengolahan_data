<?php

class Agenda extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login'))
        {
            redirect('auth');
        }

        $this->load->model('Agenda_model');
    }

    public function index()
    {
        $data = [
            'title'          => 'Agenda',
            'agenda'         => $this->Agenda_model->get_all(),
            'jenis'          => $this->Agenda_model->get_jenis(),
            'metode'         => $this->Agenda_model->get_metode(),
            'penyelenggara'  => $this->Agenda_model->get_penyelenggara(),
        ];

        $this->view('admin/agenda', $data);
    }

    public function tambah()
    {
        $form_data = $this->form_data();
        
        // Validate required fields
        if (empty($form_data['nama_kegiatan'])) {
            $this->session->set_flashdata('error', 'Nama kegiatan harus diisi');
            redirect('admin/agenda');
            return;
        }

        if ($this->Agenda_model->insert($form_data)) {
            $this->session->set_flashdata('success', 'Agenda berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan agenda');
        }

        redirect('admin/agenda');
    }

    public function update()
    {
        $id = $this->input->post('id');
        
        if (empty($id)) {
            $this->session->set_flashdata('error', 'ID agenda tidak valid');
            redirect('admin/agenda');
            return;
        }

        $form_data = $this->form_data();

        if ($this->Agenda_model->update($id, $form_data)) {
            $this->session->set_flashdata('success', 'Agenda berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui agenda');
        }

        redirect('admin/agenda');
    }

    public function delete($id)
    {
        if ($this->Agenda_model->delete($id)) {
            $this->session->set_flashdata('success', 'Agenda berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus agenda');
        }

        redirect('admin/agenda');
    }

    public function pilih_peserta($id)
    {
        $data = [
            'title'            => 'Pilih Peserta',
            'id_pembelajaran'  => $id,

            'peserta'  =>
                $this->Agenda_model
                    ->get_peserta_agenda($id),

            'unit'     =>
                $this->Agenda_model
                    ->get_filter('unit'),

            'jabatan'  =>
                $this->Agenda_model
                    ->get_filter('jabatan'),

            'eselon1'  =>
                $this->Agenda_model
                    ->get_filter('eselon1'),

            'eselon2'  =>
                $this->Agenda_model
                    ->get_filter('eselon2'),

            'status'   =>
                $this->Agenda_model
                    ->get_filter('status'),
        ];

        $this->view('admin/pilih_peserta', $data);
    }

    public function update_peserta()
    {
        $id_pembelajaran =
            $this->input->post('id_pembelajaran');

        $peserta =
            $this->input->post('peserta');

        if (empty($id_pembelajaran) || empty($peserta)) {
            $this->session->set_flashdata('error', 'Data tidak lengkap');
            redirect('admin/agenda');
            return;
        }

        if ($this->Agenda_model->update_peserta(
            $id_pembelajaran,
            $peserta
        )) {
            $this->session->set_flashdata('success', 'Peserta agenda berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui peserta agenda');
        }

        redirect('admin/agenda');
    }

    private function form_data()
    {
        return [
            'id_jenis_pembelajaran' =>
                $this->input->post('jenis', true),

            'id_metode_pelaksanaan' =>
                $this->input->post('metode', true),

            'nama_kegiatan' =>
                $this->input->post('nama', true),

            'tanggal_mulai' =>
                $this->input->post('tgl_mulai', true),

            'tanggal_selesai' =>
                $this->input->post('tgl_selesai', true),

            'jp' =>
                $this->input->post('jp', true),

            'kuartal' =>
                $this->input->post('kuartal', true),

            'klaster' =>
                $this->input->post('klaster', true),

            'penyelenggara' =>
                $this->input->post('penyelenggara', true),
        ];
    }

    private function view($view, $data = [])
    {
        $this->load->view(
            'templates/admin/header',
            $data
        );

        $this->load->view(
            'templates/admin/sidebar'
        );

        $this->load->view(
            $view,
            $data
        );

        $this->load->view(
            'templates/admin/footer'
        );
    }
}