<?php

class PlatformSettings
{
    private $table = "platform_settings";
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getSettings()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} LIMIT 1");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} 
         SET platform_fee_percent = :fee,
             local_tax_percent = :tax,
             currency = :currency,
             updated_at = NOW()
         WHERE id = 1"
        );
        return $stmt->execute([
            'fee' => $data['platform_fee_percent'],
            'tax' => $data['local_tax_percent'],
            'currency' => $data['currency']
        ]);
    }
}

