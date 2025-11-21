<?php

class DashboardController extends Controller {
    
    public function index() {
        AuthHelper::requireAuth();
        
        $role = AuthHelper::role();
        $data = [
            'user' => AuthHelper::user(),
            'role' => $role
        ];
        
        if ($role === 'admin' || $role === 'sekretaris') {
            $wargaModel = new WargaModel();
            $suratModel = new SuratModel();
            $data['warga_stats'] = $wargaModel->getStatistics();
            $data['surat_stats'] = $suratModel->getStatistics();
        }
        
        $pengumumanModel = new PengumumanModel();
        $data['pengumuman'] = $pengumumanModel->getActive();
        
        if ($role === 'warga') {
            $suratModel = new SuratModel();
            $data['my_surat'] = $suratModel->findByPemohon(AuthHelper::id());
        }
        
        $this->view('dashboard/index', $data);
    }
}