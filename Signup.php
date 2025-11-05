<?php
/**
 * Signup Model
 * Handles all signup-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class Signup {
    private $db;
    private $table = 'task_signups';

    public $id;
    public $task_id;
    public $user_id;
    public $signed_up_at;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new signup
     */
    public function create($taskId, $userId, $notes = null) {
        $query = "INSERT INTO {$this->table} (task_id, user_id) 
                  VALUES (:task_id, :user_id)";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':task_id', $taskId);
        $stmt->bindParam(':user_id', $userId);

        try {
            if ($stmt->execute()) {
                return $this->db->lastInsertId();
            }
        } catch (PDOException $e) {
            // Duplicate entry - user already signed up
            return false;
        }

        return false;
    }

    /**
     * Check if user is already signed up for a task
     */
    public function isUserSignedUp($taskId, $userId) {
        $query = "SELECT id FROM {$this->table} 
                  WHERE task_id = :task_id AND user_id = :user_id
                  LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':task_id', $taskId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Unsubscribe from task (delete record)
     */
    public function unsubscribe($taskId, $userId) {
        $query = "DELETE FROM {$this->table} 
                  WHERE task_id = :task_id AND user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':task_id', $taskId);
        $stmt->bindParam(':user_id', $userId);

        return $stmt->execute();
    }

    /**
     * Get all signups for a task
     */
    public function getByTask($taskId) {
        $query = "SELECT s.*, u.username, u.email 
                  FROM {$this->table} s
                  INNER JOIN users u ON s.user_id = u.id
                  WHERE s.task_id = :task_id
                  ORDER BY s.signed_up_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':task_id', $taskId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get all signups for a user
     */
    public function getByUser($userId) {
        $query = "SELECT s.*, t.title, t.description, t.date, t.location
                  FROM {$this->table} s
                  INNER JOIN tasks t ON s.task_id = t.id
                  WHERE s.user_id = :user_id
                  ORDER BY t.date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get active signups for a user
     */
    public function getActiveByUser($userId) {
        $query = "SELECT s.*, t.title, t.description, t.date, t.location, t.id as task_id
                  FROM {$this->table} s
                  INNER JOIN tasks t ON s.task_id = t.id
                  WHERE s.user_id = :user_id
                  ORDER BY t.date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Delete signup
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Count signups for a task
     */
    public function countByTask($taskId) {
        $query = "SELECT COUNT(*) as count FROM {$this->table} 
                  WHERE task_id = :task_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':task_id', $taskId);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result['count'];
    }
}

