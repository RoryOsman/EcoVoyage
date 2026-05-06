<?php

class SuperAdmins
{
    private $table = "super_admins";
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getTotalCo2Offset()
    {
        $stmt = $this->db->query(
            "SELECT COALESCE(SUM(b.carbon_offset), 0) AS total_co2
             FROM bookings b
             WHERE b.status = 'completed'"
        );
        return (float) $stmt->fetchColumn();
    }

    public function getLocalJobsSupported()
    {
        $stmt = $this->db->query(
            "SELECT COUNT(DISTINCT t.guide_id) AS local_jobs
             FROM tours t
             WHERE t.local_hiring = 1 AND t.status = 'active'"
        );
        $count = (int) $stmt->fetchColumn();

        if ($count === 0) {
            $stmt2 = $this->db->query(
                "SELECT COUNT(*) FROM guides g WHERE g.status = 'active'"
            );
            $count = (int) $stmt2->fetchColumn();
        }

        return $count;
    }

    public function getSustainabilityByCountry()
    {
        $stmt = $this->db->query(
            "SELECT l.country,
                    COALESCE(SUM(b.carbon_offset), 0) AS total_co2,
                    COUNT(DISTINCT b.booking_id) AS completed_bookings,
                    COUNT(DISTINCT g.guide_id) AS active_guides
             FROM bookings b
             JOIN tour_versions tv ON b.tour_version_id = tv.tour_version_id
             JOIN tours t ON tv.tour_id = t.tour_id
             JOIN locations l ON t.location_id = l.location_id
             JOIN guides g ON t.guide_id = g.guide_id
             WHERE b.status = 'completed'
             GROUP BY l.country
             ORDER BY total_co2 DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRefundableBookings()
    {
        $stmt = $this->db->query(
            "SELECT b.booking_id, b.status, b.total_price, b.start_time, b.force_majeure,
                    b.cancelled_at, b.num_travelers,
                    t.tour_name,
                    u.name AS traveler_name, u.email AS traveler_email,
                    ug.name AS guide_name,
                    v.total_amount, v.status AS vault_status, v.refund_amount
             FROM bookings b
             JOIN tour_versions tv ON b.tour_version_id = tv.tour_version_id
             JOIN tours t ON tv.tour_id = t.tour_id
             JOIN users u ON b.traveler_id = u.user_id
             JOIN guides g ON b.guide_id = g.guide_id
             JOIN users ug ON g.guide_id = ug.user_id
             LEFT JOIN vault v ON b.booking_id = v.booking_id
             WHERE b.status IN ('confirmed', 'payment_pending', 'cancelled')
                OR b.force_majeure = 1
             ORDER BY b.start_time ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function triggerForceMajeure($bookingId)
    {
        $stmt = $this->db->prepare(
            "UPDATE bookings SET force_majeure = 1, status = 'cancelled', cancelled_at = NOW()
             WHERE booking_id = :id AND status != 'completed'"
        );
        return $stmt->execute(['id' => $bookingId]);
    }

    public function processRefund($bookingId)
    {
        $stmt = $this->db->prepare("SELECT total_price FROM bookings WHERE booking_id = :id");
        $stmt->execute(['id' => $bookingId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) return false;

        $vaultModel = new Vault();
        $vaultEntry = $vaultModel->getByBookingId($bookingId);

        if ($vaultEntry && $vaultEntry['status'] === 'held') {
            $vaultModel->refund($bookingId, $booking['total_price']);
            $stmt = $this->db->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = :id");
            $stmt->execute(['id' => $bookingId]);
        }

        return true;
    }
}
