<?php

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function login() {
        if (AuthHelper::check()) {
            $this->redirect('dashboard');
        }
        
        $this->view('auth/login');
    }
    
    public function doLogin() {
        CSRFHelper::verify();
        
        $validator = new Validation($_POST);
        $validator->required('username', 'Username wajib diisi')
                  ->required('password', 'Password wajib diisi');
        
        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }
        
        $user = $this->userModel->findByUsername($_POST['username']);
        
        if (!$user || !password_verify($_POST['password'], $user['password'])) {
            FlashHelper::set('error', 'Username atau password salah', 'danger');
            $this->redirect('auth/login');
        }
        
        AuthHelper::login($user);
        FlashHelper::set('success', 'Selamat datang, ' . $user['nama'], 'success');
        $this->redirect('dashboard');
    }
    
    public function logout() {
        AuthHelper::logout();
        FlashHelper::set('success', 'Berhasil logout', 'success');
        $this->redirect('auth/login');
    }
    
    public function register() {
        $this->view('auth/register');
    }

    public function fixpassword() {
        $userModel = new UserModel();
        $accounts = [
            'admin' => 'admin123',
            'sekretaris' => 'sekretaris123',
            'warga' => 'warga123'
        ];
        
        $results = [];

        foreach ($accounts as $username => $password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $user = $userModel->findByUsername($username);
            
            if ($user) {
                if ($userModel->update($user['id'], ['password' => $hash])) {
                    $results[] = "Password untuk '$username' berhasil di-update.";
                } else {
                    $results[] = "Gagal update '$username'.";
                }
            } else {
                $results[] = "User '$username' tidak ditemukan.";
            }
        }
        
        echo "<strong>Hasil Perbaikan Password:</strong><br>";
        echo implode("<br>", $results);
        echo "<br><br>Silakan <a href='index.php?url=auth/login'>login di sini</a>.";
    }
}