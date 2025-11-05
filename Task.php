<?php
/**
 * Task Model
 * Handles all task-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class Task {
    private $db;
    private $table = 'tasks';

    public $id;
    public $title;
    public $description;
    public $location;
    public $date;
    public $created_by;
    public $created_at;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new task
     */
    public function create($data) {
        $query = "INSERT INTO {$this->table} 
                  (title, description, location, date, created_by) 
                  VALUES (:title, :description, :location, :date, :created_by)";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':location', $data['location']);
        $stmt->bindParam(':date', $data['date']);
        $stmt->bindParam(':created_by', $data['created_by']);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }

        return false;
    }

    /**
     * Get all tasks
     */
    public function getAll($filters = []) {
        $query = "SELECT t.*, u.username as creator_name,
                  (SELECT COUNT(*) FROM task_signups WHERE task_id = t.id) as current_volunteers
                  FROM {$this->table} t
                  LEFT JOIN users u ON t.created_by = u.id";

        $where = [];
        $params = [];

        if (isset($filters['date_from'])) {
            $where[] = "t.date >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }

        if (isset($filters['date_to'])) {
            $where[] = "t.date <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        if (!empty($where)) {
            $query .= " WHERE " . implode(" AND ", $where);
        }

        $query .= " ORDER BY t.date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Get available tasks for volunteers (future tasks)
     */
    public function getAvailableTasks() {
        $query = "SELECT t.*, u.username as creator_name,
                  (SELECT COUNT(*) FROM task_signups WHERE task_id = t.id) as current_volunteers
                  FROM {$this->table} t
                  LEFT JOIN users u ON t.created_by = u.id
                  WHERE t.date >= NOW()
                  ORDER BY t.date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Find task by ID
     */
    public function findById($id) {
        $query = "SELECT t.*, u.username as creator_name,
                  (SELECT COUNT(*) FROM task_signups WHERE task_id = t.id) as current_volunteers
                  FROM {$this->table} t
                  LEFT JOIN users u ON t.created_by = u.id
                  WHERE t.id = :id LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Update task
     */
    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];

        $allowedFields = ['title', 'description', 'location', 'date'];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "{$field} = :{$field}";
                $params[":{$field}"] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $query = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($query);

        return $stmt->execute($params);
    }

    /**
     * Delete task
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Get tasks by user (tasks user signed up for)
     */
    public function getTasksByUser($userId) {
        $query = "SELECT t.*, u.username as creator_name, s.signed_up_at,
                  (SELECT COUNT(*) FROM task_signups WHERE task_id = t.id) as current_volunteers
                  FROM {$this->table} t
                  LEFT JOIN users u ON t.created_by = u.id
                  INNER JOIN task_signups s ON t.id = s.task_id
                  WHERE s.user_id = :user_id
                  ORDER BY t.date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}

