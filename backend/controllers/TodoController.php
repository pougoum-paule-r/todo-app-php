<?php
// controllers/TodoController.php

require_once 'backend/config/database.php';
require_once 'backend/models/todo.php';

class TodoController {
    private $todoModel;
    
    public function __construct() {
        $this->todoModel = new Todo();
    }
    
    public function handleRequest() {
        // Gestion des actions POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }
        
        // Récupérer les données pour la vue
        $data = [
            'taches' => $this->todoModel->getAll(),
            'stats' => $this->todoModel->getStats()
        ];
        
        return $data;
    }
    
    private function handlePost() {
        $action = $_POST['action'] ?? '';
        $id = $_POST['id'] ?? 0;
        $title = $_POST['title'] ?? '';
        
        switch ($action) {
            case 'new':
                if (!empty($title)) {
                    $this->todoModel->add($title);
                }
                break;
                
            case 'delete':
                $this->todoModel->delete($id);
                break;
                
            case 'toggle':
                $this->todoModel->toggle($id);
                break;
        }
        
        // Redirection pour éviter re-POST
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}