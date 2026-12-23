<?php

require_once __DIR__ . "/db.php";

class Location
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    private function run($sql, $types = "", ...$values)
    {
        $stmt = mysqli_prepare($this->conn, $sql);

        if($types != "")
        {
            mysqli_stmt_bind_param($stmt, $types, ...$values);
        }

        mysqli_stmt_execute($stmt);

        return mysqli_stmt_get_result($stmt);
    }

    private function execute($sql, $types, ...$values)
    {
        $stmt = mysqli_prepare($this->conn, $sql);

        mysqli_stmt_bind_param($stmt, $types, ...$values);

        return mysqli_stmt_execute($stmt);
    }

    private function rows($result)
    {
        $rows = [];

        while($row = mysqli_fetch_assoc($result))
        {
            $rows[] = $row;
        }

        return $rows;
    }

    public function countAll()
    {
        return mysqli_fetch_assoc(
            mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM customer_location_details")
        )["total"];
    }

    public function getAllWithPatients()
    {
        return $this->rows(mysqli_query($this->conn,
            "SELECT c.full_name, c.phone, c.district,
                    l.division, l.upazila, l.area, l.road, l.postal_code
             FROM customers c
             LEFT JOIN customer_location_details l
             ON c.id = l.customer_id
             ORDER BY c.id DESC"));
    }

    public function save($customer_id, $division, $upazila, $area, $road, $postal_code)
    {
        return $this->execute("INSERT INTO customer_location_details
            (customer_id, division, upazila, area, road, postal_code)
            VALUES (?, ?, ?, ?, ?, ?)

            ON DUPLICATE KEY UPDATE
            division = VALUES(division),
            upazila = VALUES(upazila),
            area = VALUES(area),
            road = VALUES(road),
            postal_code = VALUES(postal_code)",
            "isssss", $customer_id, $division, $upazila, $area, $road, $postal_code);
    }
}

?>
