<?php

class RegionalAuditors
{
    private $table = "regional_auditors";
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getById($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT ra.*, u.name, u.email, u.phone, u.date_of_birth
             FROM {$this->table} ra
             JOIN users u ON ra.auditor_id = u.user_id
             WHERE ra.auditor_id = :uid"
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserId($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT ra.*, u.name, u.email, u.phone, u.date_of_birth
             FROM {$this->table} ra
             JOIN users u ON ra.auditor_id = u.user_id
             WHERE ra.auditor_id = :uid"
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($auditorId, $data)
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET assigned_region = :region WHERE auditor_id = :id"
        );
        return $stmt->execute(['region' => $data['assigned_region'], 'id' => $auditorId]);
    }

    public function getToursByRegion($region)
    {
        $stmt = $this->db->prepare(
            "SELECT t.*, l.location_name, l.country, u.name AS guide_name,
                    (SELECT COUNT(*) FROM bookings b 
                     JOIN tour_versions tv ON b.tour_version_id = tv.tour_version_id 
                     WHERE tv.tour_id = t.tour_id AND b.status = 'completed') AS completed_bookings
             FROM tours t
             JOIN locations l ON t.location_id = l.location_id
             JOIN users u ON t.guide_id = u.user_id
             WHERE l.country = :region
             ORDER BY t.tour_id DESC"
        );
        $stmt->execute(['region' => $region]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGuidesByRegion($region)
    {
        $stmt = $this->db->prepare(
            "SELECT g.*, u.name, u.email, u.phone, u.date_of_birth
             FROM guides g
             JOIN users u ON g.guide_id = u.user_id
             WHERE g.country_of_residence = :region
             ORDER BY g.guide_id DESC"
        );
        $stmt->execute(['region' => $region]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLocationsByRegion($region)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM locations WHERE country = :region ORDER BY location_name ASC"
        );
        $stmt->execute(['region' => $region]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countToursInRegion($region)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM tours t
             JOIN locations l ON t.location_id = l.location_id
             WHERE l.country = :region"
        );
        $stmt->execute(['region' => $region]);
        return (int) $stmt->fetchColumn();
    }

    public function countGuidesInRegion($region)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM guides g WHERE g.country_of_residence = :region"
        );
        $stmt->execute(['region' => $region]);
        return (int) $stmt->fetchColumn();
    }

    public function countPendingTours($region)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM tours t
             JOIN locations l ON t.location_id = l.location_id
             WHERE l.country = :region AND t.status = 'pending'"
        );
        $stmt->execute(['region' => $region]);
        return (int) $stmt->fetchColumn();
    }

    public function countPendingGuides($region)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM guides g
             WHERE g.country_of_residence = :region AND g.status = 'pending'"
        );
        $stmt->execute(['region' => $region]);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO regional_auditors (auditor_id, assigned_region, cv_path, status)
         VALUES (:id, :region, :cv, 'under_review')"
        );
        return $stmt->execute([
            'id' => $data['auditor_id'],
            'region' => $data['assigned_region'],
            'cv' => $data['cv_path'] ?? null
        ]);
    }

}
