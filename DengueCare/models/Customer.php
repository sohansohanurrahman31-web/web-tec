<?php

require_once __DIR__ . "/db.php";

class Customer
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

    public function findByEmail($email)
    {
        $result = $this->run("SELECT * FROM customers WHERE email = ?", "s", $email);

        return mysqli_num_rows($result) == 1 ? mysqli_fetch_assoc($result) : null;
    }

    public function emailExists($email)
    {
        return mysqli_num_rows($this->run("SELECT id FROM customers WHERE email = ?", "s", $email)) > 0;
    }

    public function create($fullname, $email, $phone, $district, $password)
    {
        return $this->execute("INSERT INTO customers
            (full_name, email, phone, district, password)
            VALUES (?, ?, ?, ?, ?)",
            "sssss", $fullname, $email, $phone, $district, $password);
    }

    public function getDetails($id)
    {
        $result = $this->run("SELECT
                c.full_name, c.phone, c.district, c.dengue_status, c.officer_message,
                l.division, l.upazila, l.area, l.road, l.postal_code
            FROM customers c
            LEFT JOIN customer_location_details l
            ON c.id = l.customer_id
            WHERE c.id = ?", "i", $id);

        return mysqli_fetch_assoc($result);
    }

    public function updateStatus($id, $status)
    {
        // Returns "" on success, otherwise the error message
        $stmt = mysqli_prepare($this->conn, "UPDATE customers
            SET dengue_status = ?
            WHERE id = ?");

        if(!$stmt)
        {
            return "Query Error: " . mysqli_error($this->conn);
        }

        mysqli_stmt_bind_param($stmt, "si", $status, $id);

        $error = mysqli_stmt_execute($stmt) ? "" : "Database Error: " . mysqli_stmt_error($stmt);

        mysqli_stmt_close($stmt);

        return $error;
    }

    public function delete($id)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM customers WHERE id = ?");

        mysqli_stmt_bind_param($stmt, "i", $id);

        $deleted = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0;

        mysqli_stmt_close($stmt);

        return $deleted;
    }

    public function countAll()
    {
        return mysqli_fetch_assoc(
            mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM customers")
        )["total"];
    }

    public function countByStatus($status)
    {
        return mysqli_fetch_assoc(
            $this->run("SELECT COUNT(*) AS total FROM customers WHERE dengue_status = ?", "s", $status)
        )["total"];
    }

    public function getAll()
    {
        return $this->rows(mysqli_query($this->conn,
            "SELECT id, full_name, email, phone, district, dengue_status FROM customers ORDER BY id DESC"));
    }

    public function search($keyword)
    {
        $keyword = "%" . $keyword . "%";

        return $this->rows($this->run("SELECT id, full_name, email, phone, district, dengue_status
            FROM customers
            WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ?",
            "sss", $keyword, $keyword, $keyword));
    }

    public function getAllForOfficer()
    {
        return $this->rows(mysqli_query($this->conn,
            "SELECT id, full_name, email, phone, district, created_at, dengue_status
             FROM customers ORDER BY id DESC"));
    }

    public function getNegative()
    {
        return $this->rows(mysqli_query($this->conn,
            "SELECT id, full_name, email, phone
             FROM customers WHERE dengue_status = 'Negative' ORDER BY id DESC"));
    }

    public function getPositive()
    {
        return $this->rows(mysqli_query($this->conn,
            "SELECT id, full_name, email, phone, officer_message
             FROM customers WHERE dengue_status = 'Positive' ORDER BY id DESC"));
    }

    public function isPositive($id)
    {
        return mysqli_num_rows($this->run("SELECT id FROM customers
            WHERE id = ? AND dengue_status = 'Positive'", "i", $id)) > 0;
    }

    public function saveOfficerMessage($id, $message)
    {
        return $this->execute("UPDATE customers
            SET officer_message = ?
            WHERE id = ? AND dengue_status = 'Positive'",
            "si", $message, $id);
    }
}

?>
