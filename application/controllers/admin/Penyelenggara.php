<?php
class Penyelenggara extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Penyelenggara_model');
    }

    public function index()
    {
        $data['title'] = 'Data Penyelenggara';
        $data['penyelenggara'] =
            $this->Penyelenggara_model->get_all();

        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar');
        $this->load->view('admin/penyelenggara', $data);
        $this->load->view('templates/admin/footer');
    }

    public function tambah()
    {
        $data = [
            'penyelenggara' =>
                $this->input->post('penyelenggara'),

            'username' =>
                $this->input->post('username'),

            'password' =>
                    $this->input->post('password'),

            'role' => 2
        ];

        $this->db->insert('user', $data);

        redirect('admin/Penyelenggara');
    }

    public function update()
    {
        $id = $this->input->post('id_user');

        $data = [
            'penyelenggara' =>
                $this->input->post('penyelenggara'),

            'username' =>
                $this->input->post('username'),
        ];

        // kalau password diisi
        if ($this->input->post('password')) {

            $data['password'] = $this->input->post('password');
        }

        $this->db->where('id_user', $id);
        $this->db->update('user', $data);

        redirect('admin/Penyelenggara');
    }

    public function delete($id)
    {
        $this->db
            ->where('id_user', $id)
            ->delete('user');

        redirect('admin/Penyelenggara');
    }

    public function lihat_peserta()
    {
        $data['title'] = 'Peserta Penyelenggara';

        $id_user =
            $this->input->get('id_user');

        if (!$id_user) {

            $data['peserta'] = [];

        } else {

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
                    'm.penyelenggara',
                    $id_user
                )

                ->group_by('a.nip')

                ->get()

                ->result();
        }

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

        $this->load->view('templates/admin/header',$data);
        $this->load->view('templates/admin/sidebar');
        $this->load->view('admin/lihat_peserta',$data);
        $this->load->view('templates/admin/footer');

    }
}