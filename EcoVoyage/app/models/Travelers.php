<?php

class Travelers
{
    private $table = "travelers";
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getTravelerById($travelerId)
    {
        $stmt = $this->db->prepare("SELECT * FROM travelers WHERE traveler_id = :tid");
        $stmt->execute(['tid' => $travelerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO travelers (traveler_id, nationality, total_carbon_offset)
         VALUES (:id, :nationality, 0.00)"
        );
        return $stmt->execute([
            'id' => $data['traveler_id'],
            'nationality' => $data['nationality'] ?? null
        ]);
    }
}

