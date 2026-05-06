<?php

class AuditLogs
{
    private $table = "audit_logs";
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function log($entityType, $entityId, $action, $fieldChanged, $oldValue, $newValue, $changedBy)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} 
            (entity_type, entity_id, action, field_changed, old_value, new_value, changed_by, changed_at)
            VALUES (:etype, :eid, :action, :field, :old, :new, :by, NOW())"
        );
        return $stmt->execute([
            'etype' => $entityType,
            'eid' => $entityId,
            'action' => $action,
            'field' => $fieldChanged,
            'old' => $oldValue !== null ? (string) $oldValue : null,
            'new' => $newValue !== null ? (string) $newValue : null,
            'by' => $changedBy
        ]);
    }

    public function getAll($limit = null)
    {
        $sql = "SELECT al.*, u.name AS changed_by_name, u.role AS changed_by_role
                FROM {$this->table} al
                LEFT JOIN users u ON al.changed_by = u.user_id
                ORDER BY al.changed_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . (int) $limit;
        }
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecent($limit = 20)
    {
        return $this->getAll($limit);
    }

    public function getByEntityType($entityType)
    {
        $stmt = $this->db->prepare(
            "SELECT al.*, u.name AS changed_by_name, u.role AS changed_by_role
             FROM {$this->table} al
             LEFT JOIN users u ON al.changed_by = u.user_id
             WHERE al.entity_type = :etype
             ORDER BY al.changed_at DESC"
        );
        $stmt->execute(['etype' => $entityType]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll()
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    public function countByEntityType($entityType)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE entity_type = :etype");
        $stmt->execute(['etype' => $entityType]);
        return (int) $stmt->fetchColumn();
    }
}
