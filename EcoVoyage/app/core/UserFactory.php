<?php
class UserFactory
{

    public static function create(array $data, string $role): bool
    {
        $usersModel = ModelFactory::get(Users::class);
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        if ($role == "auditor") {
            $dbrole = "regional_auditor";
        } else {
            $dbrole = $role;
        }

        $userId = $usersModel->registerCommon([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => $hashedPassword,
            'role' => $dbrole,
            'phone' => $data['phone'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
        ]);

        if (!$userId) {
            return false;
        }

        switch ($role) {
            case 'traveler':
                $travelerModel = ModelFactory::get(Travelers::class);
                return $travelerModel->create([
                    'traveler_id' => $userId,
                    'nationality' => $data['nationality'] ?? null
                ]);

            case 'guide':
                $idPath = null;
                if (!empty($_FILES['identity_doc']['tmp_name'])) {
                    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/EcoVoyage/public/uploads/ids/';
                    if (!is_dir($uploadDir))
                        mkdir($uploadDir, 0755, true);
                    $ext = strtolower(pathinfo($_FILES['identity_doc']['name'], PATHINFO_EXTENSION));
                    $filename = 'guide_' . $userId . '_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['identity_doc']['tmp_name'], $uploadDir . $filename);
                    $idPath = '/uploads/ids/' . $filename;
                }

                $residency = json_encode([
                    'city' => $data['city'] ?? '',
                    'country' => $data['country_of_residence']
                ]);

                $guideModel = ModelFactory::get(Guides::class);
                return $guideModel->create([
                    'guide_id' => $userId,
                    'identity_verification_path' => $idPath,
                    'country_of_residence' => $data['country_of_residence'],
                    'bio' => $data['bio'] ?? '',
                    'years_of_experience' => $data['years_of_experience'] ?? 0,
                    'residency' => $residency,
                ]);

            case 'auditor':
                $cvPath = null;
                if (!empty($_FILES['cv']['tmp_name'])) {
                    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/EcoVoyage/public/uploads/cvs/';
                    if (!is_dir($uploadDir))
                        mkdir($uploadDir, 0755, true);
                    $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
                    $filename = 'auditor_' . $userId . '_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['cv']['tmp_name'], $uploadDir . $filename);
                    $cvPath = '/uploads/cvs/' . $filename;
                }

                $auditorModel = ModelFactory::get(RegionalAuditors::class);
                return $auditorModel->create([
                    'auditor_id' => $userId,
                    'assigned_region' => $data['assigned_region'],
                    'cv_path' => $cvPath,
                    'status' => 'under_review'
                ]);
        }

        return false;
    }
}