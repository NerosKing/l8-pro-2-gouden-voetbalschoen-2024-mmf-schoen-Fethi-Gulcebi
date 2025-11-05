<?php
/**
 * Signup Controller
 * Handles signup-related operations
 */

require_once __DIR__ . '/../models/Signup.php';
require_once __DIR__ . '/../models/Task.php';

class SignupController {
    private $signupModel;
    private $taskModel;

    public function __construct() {
        $this->signupModel = new Signup();
        $this->taskModel = new Task();
    }

    /**
     * Sign up for a task
     */
    public function signUp($taskId, $userId, $notes = null) {
        $errors = [];

        // Check if task exists
        $task = $this->taskModel->findById($taskId);

        if (!$task) {
            return ['success' => false, 'errors' => ['Taak niet gevonden']];
        }

        // Check if task date is in the future
        if (strtotime($task['date']) < strtotime(date('Y-m-d'))) {
            return ['success' => false, 'errors' => ['Deze taak is al verstreken']];
        }

        // Check if user is already signed up
        if ($this->signupModel->isUserSignedUp($taskId, $userId)) {
            return ['success' => false, 'errors' => ['Je bent al ingeschreven voor deze taak']];
        }

        // Create signup
        $signupId = $this->signupModel->create($taskId, $userId, $notes);

        if ($signupId) {
            return ['success' => true, 'signup_id' => $signupId, 'message' => 'Je bent succesvol ingeschreven voor deze taak'];
        } else {
            return ['success' => false, 'errors' => ['Er is een fout opgetreden bij het inschrijven']];
        }
    }

    /**
     * Unsubscribe from a task
     */
    public function unsubscribe($taskId, $userId) {
        // Check if user is signed up
        if (!$this->signupModel->isUserSignedUp($taskId, $userId)) {
            return ['success' => false, 'errors' => ['Je bent niet ingeschreven voor deze taak']];
        }

        // Unsubscribe
        if ($this->signupModel->unsubscribe($taskId, $userId)) {
            return ['success' => true, 'message' => 'Je bent succesvol uitgeschreven voor deze taak'];
        } else {
            return ['success' => false, 'errors' => ['Er is een fout opgetreden bij het uitschrijven']];
        }
    }

    /**
     * Get all signups for a task
     */
    public function getSignupsByTask($taskId) {
        return $this->signupModel->getByTask($taskId);
    }

    /**
     * Get all signups for a user
     */
    public function getSignupsByUser($userId) {
        return $this->signupModel->getByUser($userId);
    }

    /**
     * Get active signups for a user
     */
    public function getActiveSignupsByUser($userId) {
        return $this->signupModel->getActiveByUser($userId);
    }

    /**
     * Check if user is signed up for a task
     */
    public function isUserSignedUp($taskId, $userId) {
        return $this->signupModel->isUserSignedUp($taskId, $userId);
    }

    /**
     * Count signups for a task
     */
    public function countSignupsByTask($taskId) {
        return $this->signupModel->countByTask($taskId);
    }
}

