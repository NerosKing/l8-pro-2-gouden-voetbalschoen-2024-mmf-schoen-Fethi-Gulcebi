<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../controllers/SignupController.php';

requireLogin();

$taskController = new TaskController();
$signupController = new SignupController();
$currentUser = getCurrentUser();

$errors = [];
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'signup') {
        $taskId = (int)$_POST['task_id'];
        $result = $signupController->signUp($taskId, $currentUser['id']);

        if ($result['success']) {
            $success = $result['message'];
        } else {
            $errors = $result['errors'];
        }
    } elseif ($action === 'unsubscribe') {
        $taskId = (int)$_POST['task_id'];
        $result = $signupController->unsubscribe($taskId, $currentUser['id']);

        if ($result['success']) {
            $success = $result['message'];
        } else {
            $errors = $result['errors'];
        }
    }
}

// Get available tasks
$tasks = $taskController->getAvailableTasks();

$pageTitle = 'Beschikbare Taken';
include __DIR__ . '/../includes/header.php';
?>

<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Beschikbare Taken</h1>
        <p class="text-gray-600 mt-2">Schrijf in op taken waar je aan wilt bijdragen</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            <?php echo e($success); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($tasks)): ?>
        <div class="card">
            <div class="p-8 text-center">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-600">Er zijn momenteel geen beschikbare taken.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($tasks as $task): ?>
                <?php
                    $isSignedUp = $signupController->isUserSignedUp($task['id'], $currentUser['id']);
                ?>
                <div class="card hover:shadow-lg transition-shadow duration-200">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-lg font-semibold text-gray-900"><?php echo e($task['title']); ?></h3>
                            <?php if ($isSignedUp): ?>
                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">✓ Ingeschreven</span>
                            <?php endif; ?>
                        </div>

                        <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?php echo nl2br(e($task['description'])); ?></p>

                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <?php echo formatDate($task['date']); ?>
                            </div>

                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <?php echo e($task['location']); ?>
                            </div>

                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <?php echo $task['current_volunteers']; ?> ingeschreven
                            </div>
                        </div>

                        <?php if ($isSignedUp): ?>
                            <form method="POST" action="tasks.php">
                                <input type="hidden" name="action" value="unsubscribe">
                                <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors duration-200"
                                        onclick="return confirm('Weet je zeker dat je wilt uitschrijven?')">
                                    Uitschrijven
                                </button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="tasks.php">
                                <input type="hidden" name="action" value="signup">
                                <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                    Inschrijven
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

