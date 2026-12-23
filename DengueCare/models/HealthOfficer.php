<?php

require_once __DIR__ . "/db.php";

class HealthOfficer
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
        $result = $this->run("SELECT * FROM health_officers WHERE email = ?", "s", $email);

        return mysqli_num_rows($result) == 1 ? mysqli_fetch_assoc($result) : null;
    }

    public function updatePassword($id, $password)
    {
        return $this->execute("UPDATE health_officers SET password = ? WHERE id = ?", "si", $password, $id);
    }
}

?>
