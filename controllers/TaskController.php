<?php
/**
 * Task Controller
 * Handles task-related operations
 */

require_once __DIR__ . '/../models/Task.php';

class TaskController {
    private $taskModel;

    public function __construct() {
        $this->taskModel = new Task();
    }

    /**
     * Get all tasks
     */
    public function getAllTasks($filters = []) {
        return $this->taskModel->getAll($filters);
    }

    /**
     * Get available tasks for volunteers
     */
    public function getAvailableTasks() {
        return $this->taskModel->getAvailableTasks();
    }

    /**
     * Get task by ID
     */
    public function getTaskById($id) {
        return $this->taskModel->findById($id);
    }

    /**
     * Create a new task
     */
    public function createTask($data) {
        $errors = [];

        // Validation
        if (empty($data['title'])) {
            $errors[] = "Titel is verplicht";
        }

        if (empty($data['description'])) {
            $errors[] = "Omschrijving is verplicht";
        }

        if (empty($data['date'])) {
            $errors[] = "Datum is verplicht";
        } elseif (strtotime($data['date']) < strtotime(date('Y-m-d'))) {
            $errors[] = "Datum moet in de toekomst liggen";
        }

        if (empty($data['location'])) {
            $errors[] = "Locatie is verplicht";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Create task
        $taskId = $this->taskModel->create($data);

        if ($taskId) {
            return ['success' => true, 'task_id' => $taskId, 'message' => 'Taak succesvol aangemaakt'];
        } else {
            return ['success' => false, 'errors' => ['Er is een fout opgetreden bij het aanmaken van de taak']];
        }
    }

    /**
     * Update task
     */
    public function updateTask($id, $data) {
        $errors = [];

        // Validation
        if (isset($data['title']) && empty($data['title'])) {
            $errors[] = "Titel mag niet leeg zijn";
        }

        if (isset($data['description']) && empty($data['description'])) {
            $errors[] = "Omschrijving mag niet leeg zijn";
        }

        if (isset($data['date']) && !empty($data['date'])) {
            if (strtotime($data['date']) < strtotime(date('Y-m-d'))) {
                $errors[] = "Datum moet in de toekomst liggen";
            }
        }

        if (isset($data['location']) && empty($data['location'])) {
            $errors[] = "Locatie mag niet leeg zijn";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Update task
        if ($this->taskModel->update($id, $data)) {
            return ['success' => true, 'message' => 'Taak succesvol bijgewerkt'];
        } else {
            return ['success' => false, 'errors' => ['Er is een fout opgetreden bij het bijwerken van de taak']];
        }
    }

    /**
     * Delete task
     */
    public function deleteTask($id) {
        if ($this->taskModel->delete($id)) {
            return ['success' => true, 'message' => 'Taak succesvol verwijderd'];
        } else {
            return ['success' => false, 'errors' => ['Er is een fout opgetreden bij het verwijderen van de taak']];
        }
    }

    /**
     * Get tasks by user
     */
    public function getTasksByUser($userId) {
        return $this->taskModel->getTasksByUser($userId);
    }
}

