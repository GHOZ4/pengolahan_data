<?php
class Peserta extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Peserta_model');
    }

    public function index()
    {

        $this->load->model('Peserta_model');
        $data['title'] = 'Peserta';

        $id_user = $this->session->userdata('id_user');
        $data['peserta'] = $this->Peserta_model->get_by_user($id_user);

        $data['unit'] = $this->db->select('unit')
            ->distinct()
            ->where('unit !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['jabatan'] = $this->db->select('jabatan')
            ->distinct()
            ->where('jabatan !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['eselon1'] = $this->db->select('eselon1')
            ->distinct()
            ->where('eselon1 !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['eselon2'] = $this->db->select('eselon2')
            ->distinct()
            ->where('eselon2 !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $data['status'] = $this->db->select('status')
            ->distinct()
            ->where('status !=', '')
            ->get('db_ms_aparatur')
            ->result();

        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/sidebar');
        $this->load->view('user/peserta', $data);
        $this->load->view('templates/user/footer');
    }

    public function tambah()
    {
        $data = [
            'nip' => $this->input->post('nip'),
            'nama_peserta' => $this->input->post('nama'),
            'jabatan' => $this->input->post('jabatan'),
            'eselon1' => $this->input->post('eselon1'),
            'eselon2' => $this->input->post('eselon2'),
            'unit' => $this->input->post('unit'),
            'email' => $this->input->post('email'),
            'telepon' => $this->input->post('telepon'),
            'status' => $this->input->post('status'),
        ];

        $this->db->insert('db_ms_aparatur', $data);

        redirect('user/Peserta');
    }

    public function update()
    {
        $nip_lama = $this->input->post('nip_lama');

        $data = [
            'nip' => $this->input->post('nip'),
            'nama_peserta' => $this->input->post('nama'),
            'jabatan' => $this->input->post('jabatan'),
            'eselon1' => $this->input->post('eselon1'),
            'eselon2' => $this->input->post('eselon2'),
            'unit' => $this->input->post('unit'),
            'email' => $this->input->post('email'),
            'telepon' => $this->input->post('telepon'),
            'status' => $this->input->post('status'),
        ];

        $this->db->where('nip', $nip_lama);
        $this->db->update('db_ms_aparatur', $data);

        redirect('user/Peserta');
    }

    public function delete($nip)
    {
        $this->db->where('nip', $nip);
        $this->db->delete('db_ms_aparatur');

        redirect('user/Peserta');
    }

    public function export_excel()
    {
        $unit     = $this->input->get('unit');
        $jabatan  = $this->input->get('jabatan');
        $eselon1  = $this->input->get('eselon1');
        $eselon2  = $this->input->get('eselon2');
        $status = $this->input->get('status');
        $keyword  = $this->input->get('keyword');

        $this->db->select("
            *,
            CASE
                WHEN SUBSTRING(nip,13,2) = '21'
                THEN 'PPPK'
                ELSE 'PNS'
            END as status_pegawai
        ");

        $this->db->from('db_ms_aparatur');

        if ($unit != '') {
            $this->db->like('unit', $unit);
        }

        if ($jabatan != '') {
            $this->db->like('jabatan', $jabatan);
        }

        if ($eselon1 != '') {
            $this->db->like('eselon1', $eselon1);
        }

        if ($eselon2 != '') {
            $this->db->like('eselon2', $eselon2);
        }

        if ($status != '') {

            if ($status == 'pppk') {
                $this->db->where("SUBSTRING(nip,13,2) = '21'", null, false);
            } else if ($status == 'pns') {
                $this->db->where("SUBSTRING(nip,13,2) != '21'", null, false);
            }
        }

        if ($keyword != '') {
            $this->db->group_start();
            $this->db->like('nip', $keyword);
            $this->db->or_like('nama_peserta', $keyword);
            $this->db->group_end();
        }

        $peserta = $this->db->get()->result();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=data_peserta.xls");

        echo "<table border='1'>";
        echo "<tr>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Eselon 1</th>
            <th>Eselon 2</th>
            <th>Unit</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Status</th>
          </tr>";

        foreach ($peserta as $p) {

            echo "<tr>
                <td>{$p->nip}</td>
                <td>{$p->nama_peserta}</td>
                <td>{$p->jabatan}</td>
                <td>{$p->eselon1}</td>
                <td>{$p->eselon2}</td>
                <td>{$p->unit}</td>
                <td>{$p->email}</td>
                <td>{$p->telepon}</td>
                <td>{$p->status_pegawai}</td>
              </tr>";
        }

        echo "</table>";
    }
}