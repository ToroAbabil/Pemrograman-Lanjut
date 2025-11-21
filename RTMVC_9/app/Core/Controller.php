<?php

class Controller {
    
    protected function view($view, $data = []) {
        extract($data);
        
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View tidak ditemukan: $view");
        }
    }
    
    protected function redirect($path) {
        $path = ltrim($path, '/');
        
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        
        if ($scriptDir === '/' || $scriptDir === '\\') {
            $scriptDir = '';
        }
        
        $baseUrl = "http://" . $_SERVER['HTTP_HOST'] . $scriptDir;
        
        header("Location: " . $baseUrl . '/index.php?url=' . $path);
        exit;
    }
    
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function back() {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header("Location: $referer");
        exit;
    }
}