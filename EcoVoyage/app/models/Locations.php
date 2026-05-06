<?php

class Locations
{
    private $table = "locations";
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function countDistinctCountries()
    {
        $query = $this->db->prepare("SELECT COUNT(DISTINCT country) FROM {$this->table}");
        $query->execute();
        return (int) $query->fetchColumn();
    }

    public function getById($locationId)
    {
        $query = $this->db->prepare("SELECT * FROM locations WHERE location_id = :id");
        $query->execute(['id' => $locationId]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY location_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCountry($country)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE country = :country ORDER BY location_name ASC");
        $stmt->execute(['country' => $country]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (location_name, country, region, seasonal_rules) 
             VALUES (:name, :country, :region, :rules)"
        );
        $stmt->execute([
            'name' => $data['location_name'],
            'country' => $data['country'],
            'region' => $data['region'] ?? '',
            'rules' => $data['seasonal_rules'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function updateSeasonalRules($locationId, $seasonalRules)
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET seasonal_rules = :rules WHERE location_id = :id");
        return $stmt->execute([
            'rules' => json_encode($seasonalRules),
            'id' => $locationId
        ]);
    }

    public function countByCountry($country)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE country = :country");
        $stmt->execute(['country' => $country]);
        return (int) $stmt->fetchColumn();
    }

    public function delete($locationId)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE location_id = :id");
        return $stmt->execute(['id' => $locationId]);
    }

    public function getByName($name)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE location_name = :name LIMIT 1");
        $stmt->execute(['name' => $name]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
