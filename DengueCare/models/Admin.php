<?php

require_once __DIR__ . "/db.php";

class Admin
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

    public function login($email, $password)
    {
        $result = $this->run("SELECT * FROM admins WHERE email = ? AND password = ?", "ss", $email, $password);

        return mysqli_num_rows($result) == 1 ? mysqli_fetch_assoc($result) : null;
    }

    public function emailExists($email)
    {
        return mysqli_num_rows($this->run("SELECT id FROM admins WHERE email = ?", "s", $email)) > 0;
    }

    public function create($name, $email, $password)
    {
        return $this->execute("INSERT INTO admins (full_name, email, password)
            VALUES (?, ?, ?)", "sss", $name, $email, $password);
    }

    public function exists($id)
    {
        return mysqli_num_rows($this->run("SELECT id FROM admins WHERE id = ?", "i", $id)) == 1;
    }

    public function countAll()
    {
        return mysqli_fetch_assoc(
            mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM admins")
        )["total"];
    }

    public function delete($id)
    {
        return $this->execute("DELETE FROM admins WHERE id = ?", "i", $id);
    }

    public function getAll()
    {
        return $this->rows(mysqli_query($this->conn,
            "SELECT id, full_name, email FROM admins ORDER BY id ASC"));
    }

    public function search($search)
    {
        $value = "%" . $search . "%";

        return $this->rows($this->run("SELECT id, full_name, email FROM admins
            WHERE CAST(id AS CHAR) LIKE ?
            OR full_name LIKE ?
            OR email LIKE ?", "sss", $value, $value, $value));
    }

    public function getPassword($id)
    {
        $result = $this->run("SELECT password FROM admins WHERE id = ?", "i", $id);

        return mysqli_num_rows($result) == 1 ? mysqli_fetch_assoc($result) : null;
    }

    public function updatePassword($id, $password)
    {
        return $this->execute("UPDATE admins SET password = ? WHERE id = ?", "si", $password, $id);
    }
}

?>
