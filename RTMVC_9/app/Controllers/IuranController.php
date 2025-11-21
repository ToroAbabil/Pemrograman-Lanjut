<?php

class IuranController extends Controller {
    private $iuranModel;
    private $wargaModel;

    public function __construct() {
        $this->iuranModel = new IuranModel();
        $this->wargaModel = new WargaModel();
    }

    public function index() {
        AuthHelper::requireAuth();
        $role = AuthHelper::role();
        $data = [];

        if ($role === 'warga') {
            $user = (new UserModel())->findById(AuthHelper::id());
            if ($user && isset($user['warga_id'])) {
                $data['iuran'] = $this->iuranModel->findByWargaId($user['warga_id']);
            } else {
                $data['iuran'] = [];
            }
        } else {
            $data['iuran'] = $this->iuranModel->getAllWithDetails();
        }

        $this->view('iuran/index', $data);
    }

    public function create() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        $data['warga'] = $this->wargaModel->findAll();
        $this->view('iuran/create', $data);
    }

    public function store() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        CSRFHelper::verify();

        $validator = new Validation($_POST);
        $validator->required('warga_id', 'Warga wajib dipilih')
                  ->required('jenis_iuran', 'Jenis iuran wajib diisi')
                  ->required('jumlah', 'Jumlah wajib diisi')
                  ->numeric('jumlah', 'Jumlah harus angka')
                  ->required('tanggal_iuran', 'Tanggal wajib diisi')
                  ->date('tanggal_iuran')
                  ->required('status', 'Status wajib diisi')
                  ->in('status', ['lunas', 'belum_lunas']);

        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }

        $data = [
            'warga_id' => $_POST['warga_id'],
            'jenis_iuran' => $_POST['jenis_iuran'],
            'jumlah' => $_POST['jumlah'],
            'status' => $_POST['status'],
            'tanggal_iuran' => $_POST['tanggal_iuran'],
            'dicatat_oleh' => AuthHelper::id(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->iuranModel->create($data)) {
            FlashHelper::set('success', 'Data iuran berhasil ditambahkan', 'success');
            $this->redirect('/iuran');
        } else {
            FlashHelper::set('error', 'Gagal menambah data iuran', 'danger');
            $this->back();
        }
    }

    public function updateStatus($id) {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        CSRFHelper::verify();

        $status = $_POST['status'] ?? 'belum_lunas';
        if (!in_array($status, ['lunas', 'belum_lunas'])) {
            $status = 'belum_lunas';
        }

        $data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->iuranModel->update($id, $data)) {
            FlashHelper::set('success', 'Status iuran berhasil diperbarui', 'success');
        } else {
            FlashHelper::set('error', 'Gagal memperbarui status', 'danger');
        }
        $this->redirect('/iuran');
    }

    public function delete($id) {
        AuthHelper::requireRole(['admin']);
        CSRFHelper::verify();

        if ($this->iuranModel->delete($id)) {
            FlashHelper::set('success', 'Data iuran berhasil dihapus', 'success');
        } else {
            FlashHelper::set('error', 'Gagal menghapus data iuran', 'danger');
        }
        $this->redirect('/iuran');
    }
}