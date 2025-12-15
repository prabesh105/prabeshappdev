<?php

// index.php - Main Router

session_start();

// Include all necessary files
require_once 'config/Database.php';
require_once 'models/User.php';
require_once 'models/Job.php';
require_once 'models/Application.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/JobController.php';
require_once 'controllers/ApplicationController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : null;

$authController = new AuthController();
$jobController = new JobController();
$applicationController = new ApplicationController();

// Routing
switch($page) {
    case 'home':
        $jobController->index();
        break;
    
    case 'register':
        if($action == 'submit') {
            $authController->register();
        } else {
            $authController->showRegister();
        }
        break;
    
    case 'login':
        if($action == 'submit') {
            $authController->login();
        } else {
            $authController->showLogin();
        }
        break;
    
    case 'logout':
        $authController->logout();
        break;
    
    case 'jobs':
        $jobController->index();
        break;
    
    case 'job':
        $jobController->show();
        break;
    
    case 'create-job':
        if($action == 'submit') {
            $jobController->store();
        } else {
            $jobController->create();
        }
        break;
    
    case 'edit-job':
        if($action == 'submit') {
            $jobController->update();
        } else {
            $jobController->edit();
        }
        break;
    
    case 'delete-job':
        $jobController->delete();
        break;
    
    case 'dashboard':
        $jobController->dashboard();
        break;
    
    case 'apply':
        if($action == 'submit') {
            $applicationController->store();
        } else {
            $applicationController->create();
        }
        break;
    
    case 'update-application':
        $applicationController->updateStatus();
        break;
    
    default:
        $jobController->index();
        break;
}
?>