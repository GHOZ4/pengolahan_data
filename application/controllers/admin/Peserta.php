<?php
class Peserta extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Peserta_model');
    }

    public function index()
    {

        $this->load->model('Peserta_model');
        $data['title'] = 'Peserta';
        $data['peserta'] = $this->Peserta_model->get_all();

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

        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar');
        $this->load->view('admin/peserta', $data);
        $this->load->view('templates/admin/footer');
    }

    public function tambah()
    {
        // Validate input
        $nip = $this->input->post('nip', true);
        if (empty($nip)) {
            $this->session->set_flashdata('error', 'NIP harus diisi');
            redirect('admin/peserta');
            return;
        }

        $data = [
            'nip' => $nip,
            'nama_peserta' => $this->input->post('nama', true),
            'jabatan' => $this->input->post('jabatan', true),
            'eselon1' => $this->input->post('eselon1', true),
            'eselon2' => $this->input->post('eselon2', true),
            'unit' => $this->input->post('unit', true),
            'email' => $this->input->post('email', true),
            'telepon' => $this->input->post('telepon', true),
            'status' => $this->input->post('status', true),
        ];

        if ($this->db->insert('db_ms_aparatur', $data)) {
            $this->session->set_flashdata('success', 'Data peserta berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan data peserta');
        }

        redirect('admin/peserta');
    }

    public function update()
    {
        $nip_lama = $this->input->post('nip_lama', true);
        
        // Validate input
        $nip = $this->input->post('nip', true);
        if (empty($nip)) {
            $this->session->set_flashdata('error', 'NIP harus diisi');
            redirect('admin/peserta');
            return;
        }

        $data = [
            'nip' => $nip,
            'nama_peserta' => $this->input->post('nama', true),
            'jabatan' => $this->input->post('jabatan', true),
            'eselon1' => $this->input->post('eselon1', true),
            'eselon2' => $this->input->post('eselon2', true),
            'unit' => $this->input->post('unit', true),
            'email' => $this->input->post('email', true),
            'telepon' => $this->input->post('telepon', true),
            'status' => $this->input->post('status', true),
        ];

        $this->db->where('nip', $nip_lama);
        if ($this->db->update('db_ms_aparatur', $data)) {
            $this->session->set_flashdata('success', 'Data peserta berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data peserta');
        }

        redirect('admin/peserta');
    }

    public function delete($nip)
    {
        $this->db->where('nip', $nip);
        if ($this->db->delete('db_ms_aparatur')) {
            $this->session->set_flashdata('success', 'Data peserta berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data peserta');
        }

        redirect('admin/peserta');
    }

    public function export_excel()
    {
        $unit     = $this->input->get('unit');
        $jabatan  = $this->input->get('jabatan');
        $eselon1  = $this->input->get('eselon1');
        $eselon2  = $this->input->get('eselon2');
        $status  = $this->input->get('status');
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
