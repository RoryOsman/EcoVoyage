<?php

class AdminController
{
    private $usersModel;
    private $adminModel;
    private $auditModel;
    private $toursModel;
    private $bookingsModel;
    private $vaultModel;
    private $platformSettingsModel;

    public function __construct()
    {
        $this->usersModel = ModelFactory::get(Users::class);
        $this->adminModel = ModelFactory::get(SuperAdmins::class);
        $this->auditModel = ModelFactory::get(AuditLogs::class);
        $this->toursModel = ModelFactory::get(Tours::class);
        $this->bookingsModel = ModelFactory::get(Bookings::class);
        $this->vaultModel = ModelFactory::get(Vault::class);
        $this->platformSettingsModel = ModelFactory::get(PlatformSettings::class);

        if (!$this->usersModel->hasRole('super_admin')) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
    }

    public function dashboard()
    {
        $totalTours = $this->toursModel->countActive();
        $totalUsers = $this->usersModel->countByRole('traveler') + $this->usersModel->countByRole('guide') + $this->usersModel->countByRole('regional_auditor');
        $totalCo2 = $this->adminModel->getTotalCo2Offset();
        $localJobs = $this->adminModel->getLocalJobsSupported();
        $totalAuditLogs = $this->auditModel->countAll();
        $recentBookings = $this->bookingsModel->getUpcomingBookingsByTraveler(0, 5);

        $stmt = $this->bookingsModel->getById(1);
        $allBookingsStmt = $this->db_query("SELECT COUNT(*) FROM bookings");
        $totalBookings = (int) $allBookingsStmt->fetchColumn();

        $allTours = $this->toursModel->getActiveTours();

        $stmt2 = $this->db_query("SELECT COUNT(*) FROM bookings WHERE force_majeure = 1");
        $forceMajeureCount = (int) $stmt2->fetchColumn();

        $data = [
            'title' => 'Admin Dashboard - EcoVoyage',
            'totalTours' => $totalTours,
            'totalUsers' => $totalUsers,
            'totalCo2' => $totalCo2,
            'localJobs' => $localJobs,
            'totalAuditLogs' => $totalAuditLogs,
            'totalBookings' => $totalBookings,
            'forceMajeureCount' => $forceMajeureCount,
            'recentTours' => array_slice($allTours, 0, 5),
            'recentAuditLogs' => $this->auditModel->getRecent(5),
        ];

        View::load('admin/dashboard', $data);
    }

    private function db_query($sql)
    {
        $conn = Database::getInstance()->getConnection();
        return $conn->query($sql);
    }

    public function refunds()
    {
        $bookings = $this->adminModel->getRefundableBookings();
        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingId = $_POST['booking_id'] ?? null;
            $action = $_POST['action'] ?? '';

            if ($bookingId && $action === 'force_majeure') {
                $this->adminModel->triggerForceMajeure($bookingId);
                $this->auditModel->log(
                    'booking',
                    $bookingId,
                    'force_majeure',
                    'force_majeure',
                    '0',
                    '1',
                    $_SESSION['user_id']
                );
                $success = 'Force majeure triggered. Booking cancelled with full refund.';
            }

            if ($bookingId && $action === 'process_refund') {
                $this->adminModel->processRefund($bookingId);
                $this->auditModel->log(
                    'booking',
                    $bookingId,
                    'refund',
                    'status',
                    'active',
                    'refunded',
                    $_SESSION['user_id']
                );
                $success = 'Refund processed successfully.';
            }

            $bookings = $this->adminModel->getRefundableBookings();
        }

        $data = [
            'title' => 'Emergency Refunds - EcoVoyage',
            'bookings' => $bookings,
            'errors' => $errors,
            'success' => $success,
        ];

        View::load('admin/refunds', $data);
    }

    public function sustainability()
    {
        $totalCo2 = $this->adminModel->getTotalCo2Offset();
        $localJobs = $this->adminModel->getLocalJobsSupported();
        $byCountry = $this->adminModel->getSustainabilityByCountry();

        $stmt = $this->db_query("SELECT COALESCE(SUM(t.carbon_footprint), 0) AS total_footprint FROM tours t WHERE t.status = 'active'");
        $totalFootprint = (float) $stmt->fetchColumn();

        $stmt2 = $this->db_query("SELECT COUNT(*) FROM tours t WHERE t.local_hiring = 1 AND t.status = 'active'");
        $ecoTours = (int) $stmt2->fetchColumn();

        $stmt3 = $this->db_query("SELECT COUNT(DISTINCT g.guide_id) FROM guides g JOIN bookings b ON g.guide_id = b.guide_id WHERE b.status = 'completed'");
        $activeGuides = (int) $stmt3->fetchColumn();

        $data = [
            'title' => 'Global Sustainability Report - EcoVoyage',
            'totalCo2' => $totalCo2,
            'localJobs' => $localJobs,
            'totalFootprint' => $totalFootprint,
            'ecoTours' => $ecoTours,
            'activeGuides' => $activeGuides,
            'byCountry' => $byCountry,
        ];

        View::load('admin/sustainability', $data);
    }

    public function audit_trail()
    {
        $filter = $_GET['type'] ?? 'all';
        $search = $_GET['search'] ?? '';

        if ($filter !== 'all') {
            $logs = $this->auditModel->getByEntityType($filter);
        } else {
            $logs = $this->auditModel->getAll();
        }

        if ($search !== '') {
            $logs = array_filter($logs, function ($log) use ($search) {
                return stripos($log['entity_type'], $search) !== false
                    || stripos($log['action'], $search) !== false
                    || stripos($log['field_changed'], $search) !== false
                    || stripos($log['changed_by_name'], $search) !== false;
            });
            $logs = array_values($logs);
        }

        $data = [
            'title' => 'System Audit Trail - EcoVoyage',
            'logs' => $logs,
            'filter' => $filter,
            'search' => $search,
        ];

        View::load('admin/audit_trail', $data);
    }

    public function platformSettings()
    {
        $settings = $this->platformSettingsModel->getSettings();
        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oldSettings = $settings;

            $fee = $_POST['platform_fee_percent'] ?? null;
            $tax = $_POST['local_tax_percent'] ?? null;
            $currency = $_POST['currency'] ?? null;

            if (!Validator::numeric($fee) || $fee < 0 || $fee > 100) {
                $errors[] = 'Platform fee must be between 0 and 100.';
            }
            if (!Validator::numeric($tax) || $tax < 0 || $tax > 100) {
                $errors[] = 'Local tax must be between 0 and 100.';
            }
            if (!Validator::required($currency) || strlen($currency) !== 3) {
                $errors[] = 'Currency must be a 3‑letter code (e.g., USD).';
            }

            if (empty($errors)) {
                $this->platformSettingsModel->update([
                    'platform_fee_percent' => $fee,
                    'local_tax_percent' => $tax,
                    'currency' => strtoupper($currency),
                ]);

                $this->auditModel->log(
                    'platform_settings',
                    $settings['id'] ?? 1,
                    'update',
                    'settings',
                    json_encode($oldSettings),
                    json_encode($this->platformSettingsModel->getSettings()),
                    $_SESSION['user_id']
                );

                $success = 'Platform settings updated successfully.';
                $settings = $this->platformSettingsModel->getSettings();
            }
        }

        View::load('admin/platform_settings', [
            'title' => 'Platform Settings – EcoVoyage',
            'settings' => $settings,
            'errors' => $errors,
            'success' => $success,
        ]);
    }

    public function settings()
    {
        $adminId = $_SESSION['user_id'];
        $user = $this->usersModel->getById($adminId);
        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (!$name) {
                $errors[] = 'Name is required.';
            }
            if (!$phone) {
                $errors[] = 'Phone is required.';
            }
            if ($password && $password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }
            if ($password && strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }

            if (empty($errors)) {
                $updateData = ['name' => $name, 'phone' => $phone];
                if ($password) {
                    $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
                }
                $this->usersModel->update($adminId, $updateData);
                $this->auditModel->log(
                    'user',
                    $adminId,
                    'update',
                    'profile',
                    null,
                    null,
                    $_SESSION['user_id']
                );
                $user = $this->usersModel->getById($adminId);
                $success = 'Account updated successfully.';
            }
        }

        $data = [
            'title' => 'Admin Settings - EcoVoyage',
            'user' => $user,
            'errors' => $errors,
            'success' => $success,
        ];

        View::load('admin/settings', $data);
    }
}