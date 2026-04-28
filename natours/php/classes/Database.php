<?php

class Database {
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $db_name = 'natours_db';
    private $mysqli;

    public function __construct() {
        try {
            $this->mysqli = new mysqli(
                $this->host,
                $this->user,
                $this->pass,
                $this->db_name
            );

            if ($this->mysqli->connect_error) {
                throw new Exception('Database connection failed: ' . $this->mysqli->connect_error);
            }

            $this->mysqli->set_charset("utf8");
        } catch (Exception $e) {
            header('Content-Type: application/json');
            die(json_encode(['success' => false, 'message' => $e->getMessage()]));
        }
    }

    /**
     * Get the mysqli connection object
     */
    public function getConnection() {
        return $this->mysqli;
    }

    /**
     * Prepare a statement
     */
    public function prepare($query) {
        return $this->mysqli->prepare($query);
    }

    /**
     * Execute a direct query
     */
    public function query($query) {
        return $this->mysqli->query($query);
    }

    /**
     * Get last insert ID
     */
    public function getLastInsertId() {
        return $this->mysqli->insert_id;
    }

    /**
     * Close connection
     */
    public function close() {
        $this->mysqli->close();
    }
}
