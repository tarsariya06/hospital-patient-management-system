<?php
/**
 * Fetch real-time hero statistics from the database.
 *
 * @param PDO $dbh Active PDO database connection.
 * @return array{doctors: int, patients: int, appointments: int}
 */
function getHeroStats(PDO $dbh): array
{
    $stats = [
        'doctors' => 0,
        'patients' => 0,
        'appointments' => 0,
    ];

    try {
        $sql = "SELECT
                    (SELECT COUNT(*) FROM doctors) AS doctors,
                    (SELECT COUNT(*) FROM patients) AS patients,
                    (SELECT COUNT(*) FROM appointments) AS appointments";
        $stmt = $dbh->query($sql);
        if ($stmt) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $stats['doctors'] = (int) $row['doctors'];
                $stats['patients'] = (int) $row['patients'];
                $stats['appointments'] = (int) $row['appointments'];
            }
        }
    } catch (PDOException $e) {
        // Fallback to zero counts if query fails.
    }

    return $stats;
}

