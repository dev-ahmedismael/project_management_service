<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\Vision\VisionController;
use App\Http\Controllers\V1\Goal\GoalController;
use App\Http\Controllers\V1\Management\ManagementController;
use App\Http\Controllers\V1\Department\DepartmentController;
use App\Http\Controllers\V1\Branch\BranchController;
use App\Http\Controllers\V1\Project\ProjectController;
use App\Http\Controllers\V1\Status\StatusController;
use App\Http\Controllers\V1\Sprint\SprintController;
use App\Http\Controllers\V1\Task\TaskController;
use App\Http\Controllers\V1\WorkLog\WorkLogController;
use App\Http\Controllers\V1\Comment\CommentController;
use App\Http\Controllers\V1\Review\ReviewController;
use App\Http\Controllers\V1\ActivityLog\ActivityLogController;




// Custom route for batch deletion using the same destroy method visions
Route::delete('visions', [VisionController::class, 'destroy']);

// Standard API resource routes visions
Route::apiResource('visions', VisionController::class);

// Custom routes for goals
Route::get('goals-and-projects', [GoalController::class, 'getAllGoalsAndProjects']);
Route::get('goals/with-projects/{id}', [GoalController::class, 'getGoalWithProjects']);

// Custom route for batch deletion using the same destroy method for goals
Route::delete('goals', [GoalController::class, 'destroy']);

// Standard API resource routes for goals
Route::apiResource('goals', GoalController::class);

// Custom route for batch deletion using the same destroy method for managements
Route::delete('managements', [ManagementController::class, 'destroy']);

// Custom route for managements with relationships
Route::get('managements-with-relations', [ManagementController::class, 'withRelations']);
Route::get('managements-with-relations/{id}', [ManagementController::class, 'showWithRelations']);

// Custom route for managements with only departments
Route::get('managements-with-departments', [ManagementController::class, 'withDepartments']);
Route::get('managements-with-departments/{id}', [ManagementController::class, 'showWithDepartments']);

// Custom route for managements with only direct projects
Route::get('managements-with-projects', [ManagementController::class, 'withProjects']);
Route::get('managements-with-projects/{id}', [ManagementController::class, 'showWithProjects']);

// Standard API resource routes for managements
Route::apiResource('managements', ManagementController::class);

// Custom route for batch deletion using the same destroy method for departments
Route::delete('departments', [DepartmentController::class, 'destroy']);

// Custom routes for departments with projects
Route::get('departments-with-projects', [DepartmentController::class, 'withProjects']);
Route::get('departments-with-projects/{id}', [DepartmentController::class, 'showWithProjects']);

// Standard API resource routes for departments
Route::apiResource('departments', DepartmentController::class);

// Custom route for active branches
Route::get('active-branches', [BranchController::class, 'activeBranch']);

// Custom routes for branches with projects
Route::get('branches-with-projects', [BranchController::class, 'withProjects']);
Route::get('branches-with-projects/{id}', [BranchController::class, 'showWithProjects']);

// Custom route for batch deletion using the same destroy method for branches
Route::delete('branches', [BranchController::class, 'destroy']);

// Standard API resource routes for branches
Route::apiResource('branches', BranchController::class);

// Custom routes for projects with sprints and tasks
Route::get('projects-with-sprints-tasks', [ProjectController::class, 'withSprintsAndTasks']);
Route::get('projects-with-sprints-tasks/{id}', [ProjectController::class, 'showWithSprintsAndTasks']);

// Custom routes for projects with sprints only
Route::get('projects-with-sprints', [ProjectController::class, 'withSprints']);
Route::get('projects-with-sprints/{id}', [ProjectController::class, 'showWithSprints']);

// Custom routes for sprints with tasks
Route::get('sprints-with-tasks', [SprintController::class, 'withTasks']);
Route::get('sprints-with-tasks/{id}', [SprintController::class, 'showWithTasks']);

// Custom routes for projects
Route::get('projects/with-goals', [ProjectController::class, 'getAllProjectsWithGoals']);
Route::get('projects/by-goal/{goalId}', [ProjectController::class, 'getByGoalId']);

// Custom route for batch deletion using the same destroy method for projects
Route::delete('projects', [ProjectController::class, 'destroy']);

// Standard API resource routes for projects
Route::apiResource('projects', ProjectController::class);

// Custom route for batch deletion using the same destroy method for statuses
Route::delete('statuses', [StatusController::class, 'destroy']);

// Standard API resource routes for statuses
Route::apiResource('statuses', StatusController::class);

// Custom route for active sprints
Route::get('active-sprints', [SprintController::class, 'activeSprints']);

// Custom route for batch deletion using the same destroy method for sprints
Route::delete('sprints', [SprintController::class, 'destroy']);

// Standard API resource routes for sprints
Route::apiResource('sprints', SprintController::class);

// Custom routes for tasks
Route::get('tasks/by-type', [TaskController::class, 'getByType']);
Route::get('tasks/by-priority', [TaskController::class, 'getByPriority']);
Route::get('tasks/by-sprint', [TaskController::class, 'getBySprintId']);
Route::get('tasks/by-assignee', [TaskController::class, 'getByAssigneeId']);

// Custom route for batch deletion using the same destroy method for tasks
Route::delete('tasks', [TaskController::class, 'destroy']);

// Standard API resource routes for tasks
Route::apiResource('tasks', TaskController::class);

// Custom routes for work logs
Route::get('work-logs/by-task', [WorkLogController::class, 'getByTaskId']);
Route::get('work-logs/by-user', [WorkLogController::class, 'getByUserId']);
Route::get('work-logs/task-time', [WorkLogController::class, 'getTotalTimeByTaskId']);
Route::get('work-logs/user-time', [WorkLogController::class, 'getTotalTimeByUserId']);

// Custom route for batch deletion using the same destroy method for work logs
Route::delete('work-logs', [WorkLogController::class, 'destroy']);

// Standard API resource routes for work logs
Route::apiResource('work-logs', WorkLogController::class);

// Custom routes for comments
Route::get('comments/by-model', [CommentController::class, 'getByModel']);
Route::get('comments/by-user', [CommentController::class, 'getByUser']);

// Custom route for batch deletion using the same destroy method for comments
Route::delete('comments', [CommentController::class, 'destroy']);

// Standard API resource routes for comments
Route::apiResource('comments', CommentController::class);

// Custom routes for reviews
Route::get('reviews/by-model', [ReviewController::class, 'getByModel']);
Route::get('reviews/by-user', [ReviewController::class, 'getByUser']);
Route::get('reviews/average-rating', [ReviewController::class, 'getAverageRating']);

// Custom route for batch deletion using the same destroy method for reviews
Route::delete('reviews', [ReviewController::class, 'destroy']);

// Standard API resource routes for reviews
Route::apiResource('reviews', ReviewController::class);

// Custom routes for activity logs
Route::get('activity-logs/by-model', [ActivityLogController::class, 'getByModel']);
Route::get('activity-logs/by-user', [ActivityLogController::class, 'getByUser']);
Route::get('activity-logs/by-action', [ActivityLogController::class, 'getByAction']);
Route::post('activity-logs/log', [ActivityLogController::class, 'logActivity']);

// Custom route for batch deletion using the same destroy method for activity logs
Route::delete('activity-logs', [ActivityLogController::class, 'destroy']);

// Standard API resource routes for activity logs
Route::apiResource('activity-logs', ActivityLogController::class);