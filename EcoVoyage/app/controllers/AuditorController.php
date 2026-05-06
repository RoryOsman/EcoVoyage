<?php

class AuditorController
{
    private $usersModel;
    private $toursModel;
    private $guidesModel;
    private $locationsModel;
    private $documentsModel;
    private $guideLanguagesModel;
    private $bookingsModel;
    private $auditorModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->usersModel = ModelFactory::get(Users::class);
        $this->toursModel = ModelFactory::get(Tours::class);
        $this->guidesModel = ModelFactory::get(Guides::class);
        $this->locationsModel = ModelFactory::get(Locations::class);
        $this->documentsModel = ModelFactory::get(Documents::class);
        $this->guideLanguagesModel = ModelFactory::get(GuideLanguages::class);
        $this->bookingsModel = ModelFactory::get(Bookings::class);
        $this->auditorModel = ModelFactory::get(RegionalAuditors::class);
        $this->auditLogModel = ModelFactory::get(AuditLogs::class);

        if (!$this->usersModel->hasRole('regional_auditor')) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
    }

    private function getAuditorCountry()
    {
        $auditorId = $_SESSION['user_id'];
        $auditor = $this->auditorModel->getById($auditorId);
        return $auditor ? $auditor['assigned_region'] : null;
    }

    public function dashboard()
    {
        $country = $this->getAuditorCountry();

        $toursCount = $this->toursModel->countByCountry($country);
        $pendingTours = $this->toursModel->countByCountryAndStatus($country, 'pending');
        $guidesCount = $this->guidesModel->countByCountry($country);
        $pendingGuides = $this->guidesModel->countByCountryAndStatus($country, 'pending');
        $locationsCount = $this->locationsModel->countByCountry($country);
        $pendingDocs = $this->documentsModel->countPendingByCountry($country);

        $recentTours = $this->toursModel->getByCountry($country);
        $recentGuides = $this->guidesModel->getByCountry($country);

        $data = [
            'title' => 'Auditor Dashboard - EcoVoyage',
            'country' => $country,
            'toursCount' => $toursCount,
            'pendingTours' => $pendingTours,
            'guidesCount' => $guidesCount,
            'pendingGuides' => $pendingGuides,
            'locationsCount' => $locationsCount,
            'pendingDocs' => $pendingDocs,
            'recentTours' => $recentTours,
            'recentGuides' => $recentGuides,
        ];

        View::load('auditor/dashboard', $data);
    }

    public function tours()
    {
        $country = $this->getAuditorCountry();
        $filter = $_GET['status'] ?? 'all';

        $tours = $this->toursModel->getByCountry($country);
        $bookingsCounts = [];
        foreach ($tours as $tour) {
            $bookingsCounts[$tour['tour_id']] = $this->bookingsModel->countSuccessByTour($tour['tour_id']);
        }

        if ($filter !== 'all') {
            $tours = array_filter($tours, function ($t) use ($filter) {
                return $t['status'] === $filter;
            });
            $tours = array_values($tours);
        }

        $data = [
            'title' => 'Tours Management - EcoVoyage',
            'tours' => $tours,
            'bookingsCounts' => $bookingsCounts,
            'filter' => $filter,
            'country' => $country,
        ];

        View::load('auditor/tours', $data);
    }

    public function tour($tourId)
    {
        $country = $this->getAuditorCountry();
        $tour = $this->toursModel->getById($tourId);

        if (!$tour || $tour['country'] !== $country) {
            header('Location: ' . BASE_URL . 'auditor/tours');
            exit;
        }

        $versions = $this->toursModel->getTourVersions($tourId);
        $consentDoc = null;
        if (!empty($tour['consent_doc_id'])) {
            $consentDoc = $this->documentsModel->getById($tour['consent_doc_id']);
        }
        $bookingsCount = $this->bookingsModel->countSuccessByTour($tourId);

        $data = [
            'title' => 'Tour Details - ' . $tour['tour_name'] . ' - EcoVoyage',
            'tour' => $tour,
            'versions' => $versions,
            'consentDoc' => $consentDoc,
            'bookingsCount' => $bookingsCount,
        ];

        View::load('auditor/tour_details', $data);
    }

    public function approveTour($tourId)
    {
        $country = $this->getAuditorCountry();
        $tour = $this->toursModel->getById($tourId);

        if ($tour && $tour['country'] === $country) {
            $oldStatus = $tour['status'];
            $this->toursModel->updateStatus($tourId, 'active');
            $this->auditLogModel->log(
                'tour',
                $tourId,
                'update',
                'status',
                $oldStatus,
                'active',
                $_SESSION['user_id']
            );
        }

        header('Location: ' . BASE_URL . 'auditor/tour/' . $tourId);
        exit;
    }

    public function rejectTour($tourId)
    {
        $country = $this->getAuditorCountry();
        $tour = $this->toursModel->getById($tourId);

        if ($tour && $tour['country'] === $country) {
            $oldStatus = $tour['status'];
            $this->toursModel->updateStatus($tourId, 'rejected');
            $this->auditLogModel->log(
                'tour',
                $tourId,
                'update',
                'status',
                $oldStatus,
                'rejected',
                $_SESSION['user_id']
            );
        }

        header('Location: ' . BASE_URL . 'auditor/tour/' . $tourId);
        exit;
    }

    public function approveConsent($tourId)
    {
        $country = $this->getAuditorCountry();
        $tour = $this->toursModel->getById($tourId);
        if ($tour && $tour['country'] === $country && !empty($tour['consent_doc_id'])) {
            $oldStatus = $this->documentsModel->getById($tour['consent_doc_id'])['status'] ?? 'pending';
            $this->documentsModel->updateStatus($tour['consent_doc_id'], 'approved');
            $this->toursModel->updateConsent($tourId, $tour['consent_doc_id'], 1);

            $this->auditLogModel->log(
                'document',
                $tour['consent_doc_id'],
                'update',
                'status',
                $oldStatus,
                'approved',
                $_SESSION['user_id']
            );
        }
        header('Location: ' . BASE_URL . 'auditor/tour/' . $tourId);
        exit;
    }

    public function rejectConsent($tourId)
    {
        $country = $this->getAuditorCountry();
        $tour = $this->toursModel->getById($tourId);
        if ($tour && $tour['country'] === $country && !empty($tour['consent_doc_id'])) {
            $oldStatus = $this->documentsModel->getById($tour['consent_doc_id'])['status'] ?? 'pending';
            $this->documentsModel->updateStatus($tour['consent_doc_id'], 'rejected');

            $this->auditLogModel->log(
                'document',
                $tour['consent_doc_id'],
                'update',
                'status',
                $oldStatus,
                'rejected',
                $_SESSION['user_id']
            );
        }
        header('Location: ' . BASE_URL . 'auditor/tour/' . $tourId);
        exit;
    }

    public function guides()
    {
        $country = $this->getAuditorCountry();
        $filter = $_GET['status'] ?? 'all';

        $guides = $this->guidesModel->getByCountry($country);

        if ($filter !== 'all') {
            $guides = array_filter($guides, function ($g) use ($filter) {
                return $g['status'] === $filter;
            });
            $guides = array_values($guides);
        }

        $data = [
            'title' => 'Guides Management - EcoVoyage',
            'guides' => $guides,
            'filter' => $filter,
            'country' => $country,
        ];

        View::load('auditor/guides', $data);
    }

    public function guide($guideId)
    {
        $country = $this->getAuditorCountry();
        $guide = $this->guidesModel->getById($guideId);

        if (!$guide || $guide['country_of_residence'] !== $country) {
            header('Location: ' . BASE_URL . 'auditor/guides');
            exit;
        }

        $user = $this->usersModel->getById($guideId);
        $toursCount = $this->toursModel->countByGuideAndStatus($guideId, 'active');

        $data = [
            'title' => 'Guide Details - ' . $guide['name'] . ' - EcoVoyage',
            'guide' => $guide,
            'user' => $user,
            'toursCount' => $toursCount,
        ];

        View::load('auditor/guide_details', $data);
    }

    public function approveGuide($guideId)
    {
        $country = $this->getAuditorCountry();
        $guide = $this->guidesModel->getById($guideId);

        if ($guide && $guide['country_of_residence'] === $country) {
            $oldStatus = $guide['status'];
            $this->guidesModel->updateStatus($guideId, 'active');
            $this->auditLogModel->log(
                'guide',
                $guideId,
                'update',
                'status',
                $oldStatus,
                'active',
                $_SESSION['user_id']
            );
        }

        header('Location: ' . BASE_URL . 'auditor/guide/' . $guideId);
        exit;
    }

    public function rejectGuide($guideId)
    {
        $country = $this->getAuditorCountry();
        $guide = $this->guidesModel->getById($guideId);

        if ($guide && $guide['country_of_residence'] === $country) {
            $oldStatus = $guide['status'];
            $this->guidesModel->updateStatus($guideId, 'rejected');
            $this->auditLogModel->log(
                'guide',
                $guideId,
                'update',
                'status',
                $oldStatus,
                'rejected',
                $_SESSION['user_id']
            );
        }

        header('Location: ' . BASE_URL . 'auditor/guide/' . $guideId);
        exit;
    }

    public function guideLanguages($guideId)
    {
        $country = $this->getAuditorCountry();
        $guide = $this->guidesModel->getById($guideId);

        if (!$guide || $guide['country_of_residence'] !== $country) {
            header('Location: ' . BASE_URL . 'auditor/guides');
            exit;
        }

        $languages = $this->guideLanguagesModel->getByGuide($guideId);
        foreach ($languages as &$lang) {
            $lang['documents'] = $this->documentsModel->getByLanguageId($lang['id']);
        }
        unset($lang);

        $data = [
            'title' => 'Guide Languages - ' . $guide['name'] . ' - EcoVoyage',
            'guide' => $guide,
            'languages' => $languages,
        ];

        View::load('auditor/guide_languages', $data);
    }

    public function guideCertificates($guideId)
    {
        $country = $this->getAuditorCountry();
        $guide = $this->guidesModel->getById($guideId);

        if (!$guide || $guide['country_of_residence'] !== $country) {
            header('Location: ' . BASE_URL . 'auditor/guides');
            exit;
        }

        $certs = $this->documentsModel->getCertsByGuide($guideId);

        $data = [
            'title' => 'Guide Certificates - ' . $guide['name'] . ' - EcoVoyage',
            'guide' => $guide,
            'certs' => $certs,
        ];

        View::load('auditor/guide_certificates', $data);
    }

    public function approveCertificate($docId)
    {
        $doc = $this->documentsModel->getById($docId);
        if ($doc) {
            $oldStatus = $doc['status'];
            $this->documentsModel->updateStatus($docId, 'approved');
            $this->auditLogModel->log(
                'document',
                $docId,
                'update',
                'status',
                $oldStatus,
                'approved',
                $_SESSION['user_id']
            );

            if ($doc['entity_type'] === 'guide_language') {
                $this->guideLanguagesModel->updateStatus($doc['entity_id'], 'verified');
                $this->auditLogModel->log(
                    'guide_language',
                    $doc['entity_id'],
                    'update',
                    'status',
                    null,
                    'verified',
                    $_SESSION['user_id']
                );
            }
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_URL . 'auditor/dashboard'));
        exit;
    }

    public function rejectCertificate($docId)
    {
        $doc = $this->documentsModel->getById($docId);
        if ($doc) {
            $oldStatus = $doc['status'];
            $this->documentsModel->updateStatus($docId, 'rejected');
            $this->auditLogModel->log(
                'document',
                $docId,
                'update',
                'status',
                $oldStatus,
                'rejected',
                $_SESSION['user_id']
            );

            if ($doc['entity_type'] === 'guide_language') {
                $this->guideLanguagesModel->updateStatus($doc['entity_id'], 'rejected');
                $this->auditLogModel->log(
                    'guide_language',
                    $doc['entity_id'],
                    'update',
                    'status',
                    null,
                    'rejected',
                    $_SESSION['user_id']
                );
            }
        }

        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_URL . 'auditor/dashboard'));
        exit;
    }

    public function locations()
    {
        $country = $this->getAuditorCountry();
        $locations = $this->locationsModel->getByCountry($country);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $locationName = trim($_POST['location_name'] ?? '');
            $region = trim($_POST['region'] ?? '');

            if ($locationName && $region) {
                $this->locationsModel->create([
                    'location_name' => $locationName,
                    'country' => $country,
                    'region' => $region,
                ]);
                $newLocation = $this->locationsModel->getByName($locationName);
                $this->auditLogModel->log('location', $newLocation['location_id'], 'create', null, null, null, $_SESSION['user_id']);
            }

            header('Location: ' . BASE_URL . 'auditor/locations');
            exit;
        }

        $data = [
            'title' => 'Locations Management - EcoVoyage',
            'locations' => $locations,
            'country' => $country,
        ];

        View::load('auditor/locations', $data);
    }

    public function location($locationId)
    {
        $country = $this->getAuditorCountry();
        $location = $this->locationsModel->getById($locationId);

        if (!$location || $location['country'] !== $country) {
            header('Location: ' . BASE_URL . 'auditor/locations');
            exit;
        }

        $data = [
            'title' => 'Location Details - ' . $location['location_name'] . ' - EcoVoyage',
            'location' => $location,
        ];

        View::load('auditor/location_details', $data);
    }

    public function updateSeasonalRules($locationId)
    {
        $country = $this->getAuditorCountry();
        $location = $this->locationsModel->getById($locationId);

        if ($location && $location['country'] === $country) {
            $oldRules = $location['seasonal_rules'] ?? '{}';
            $bestSeason = trim($_POST['best_season'] ?? '');
            $rainySeason = trim($_POST['rainy_season'] ?? '');
            $newRules = json_encode(['best_season' => $bestSeason, 'rainy_season' => $rainySeason]);

            $this->locationsModel->updateSeasonalRules($locationId, $newRules);

            $this->auditLogModel->log(
                'location',
                $locationId,
                'update',
                'seasonal_rules',
                $oldRules,
                $newRules,
                $_SESSION['user_id']
            );
        }

        header('Location: ' . BASE_URL . 'auditor/location/' . $locationId);
        exit;
    }

    public function deleteLocation($locationId)
    {
        $country = $this->getAuditorCountry();
        $location = $this->locationsModel->getById($locationId);

        if ($location && $location['country'] === $country) {
            $this->locationsModel->delete($locationId);
            $this->auditLogModel->log(
                'location',
                $locationId,
                'delete',
                null,
                null,
                null,
                $_SESSION['user_id']
            );
        }

        header('Location: ' . BASE_URL . 'auditor/locations');
        exit;
    }

    public function settings()
    {
        $auditorId = $_SESSION['user_id'];
        $user = $this->usersModel->getById($auditorId);
        $auditor = $this->auditorModel->getById($auditorId);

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
                $this->usersModel->update($auditorId, $updateData);
                $user = $this->usersModel->getById($auditorId);
                $success = 'Account updated successfully.';
            }
        }

        $data = [
            'title' => 'Account Settings - EcoVoyage',
            'user' => $user,
            'auditor' => $auditor,
            'errors' => $errors,
            'success' => $success,
        ];

        View::load('auditor/settings', $data);
    }

    public function reports()
    {
        $country = $this->getAuditorCountry();

        $data = [
            'title' => 'Audit Reports - EcoVoyage',
            'country' => $country,
        ];

        View::load('auditor/reports', $data);
    }
}