<?php
session_start();

require_once 'config/db.php';
require_once 'middleware/Auth.php';

// Controllers
require_once 'controllers/AuthController.php';
require_once 'controllers/LapanganController.php';
require_once 'controllers/BookingController.php';
require_once 'controllers/AdminController.php';

// Models
require_once 'models/User.php';
require_once 'models/Lapangan.php';
require_once 'models/Booking.php';

$action = $_GET['action'] ?? 'home';

switch ($action) {

    // ─── Public ───────────────────────────────────────────────
    case 'home':
        $lapanganModel = new Lapangan($pdo);
        $data['lapangan'] = $lapanganModel->getAll();
        require 'views/pages/home.php';
        break;

    // ─── Auth ─────────────────────────────────────────────────
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::login($pdo);
        } else {
            require 'views/pages/auth/login.php';
        }
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthController::register($pdo);
        } else {
            require 'views/pages/auth/register.php';
        }
        break;

    case 'logout':
        AuthController::logout();
        break;

    // ─── Lapangan (Customer) ──────────────────────────────────
    case 'lapangan':
        $lapanganModel = new Lapangan($pdo);
        $data['lapangan'] = $lapanganModel->getAll();
        require 'views/pages/lapangan/index.php';
        break;

    // ─── Booking (Customer) ───────────────────────────────────
    case 'booking':
        requireLogin();
        BookingController::index($pdo);
        break;

    case 'booking_create':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            BookingController::store($pdo);
        } else {
            BookingController::create($pdo);
        }
        break;

    case 'booking_upload':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            BookingController::uploadBukti($pdo);
        }
        break;

    case 'booking_history':
        requireLogin();
        BookingController::history($pdo);
        break;

    // ─── Admin ────────────────────────────────────────────────
    case 'admin_dashboard':
        requireAdmin();
        AdminController::dashboard($pdo);
        break;

    case 'admin_lapangan':
        requireAdmin();
        AdminController::lapangan($pdo);
        break;

    case 'admin_lapangan_create':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AdminController::storeLapangan($pdo);
        } else {
            require 'views/pages/admin/lapangan_form.php';
        }
        break;

    case 'admin_lapangan_edit':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AdminController::updateLapangan($pdo);
        } else {
            AdminController::editLapangan($pdo);
        }
        break;

    case 'admin_lapangan_delete':
        requireAdmin();
        AdminController::deleteLapangan($pdo);
        break;

    case 'admin_bookings':
        requireAdmin();
        AdminController::bookings($pdo);
        break;

    case 'admin_booking_approve':
        requireAdmin();
        AdminController::approveBooking($pdo);
        break;

    case 'admin_booking_reject':
        requireAdmin();
        AdminController::rejectBooking($pdo);
        break;

    case 'admin_laporan':
        requireAdmin();
        AdminController::laporan($pdo);
        break;

    // ─── 404 ──────────────────────────────────────────────────
    default:
        http_response_code(404);
        require 'views/pages/404.php';
        break;
}
