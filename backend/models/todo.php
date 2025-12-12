<?php
// models/Todo.php

class Todo {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Récupérer toutes les tâches triées par date
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM todo ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    // Ajouter une nouvelle tâche
    public function add($title) {
        $stmt = $this->db->prepare("INSERT INTO todo (title) VALUES (?)");
        return $stmt->execute([trim($title)]);
    }
    
    // Supprimer une tâche
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM todo WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Basculer l'état done
    public function toggle($id) {
        $stmt = $this->db->prepare("UPDATE todo SET done = 1 - done WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Statistiques
    public function getStats() {
        $total = $this->db->query("SELECT COUNT(*) as total FROM todo")->fetch()['total'];
        $done = $this->db->query("SELECT COUNT(*) as done FROM todo WHERE done = 1")->fetch()['done'];
        
        return [
            'total' => $total,
            'done' => $done,
            'percentage' => $total > 0 ? round(($done / $total) * 100) : 0
        ];
    }
}