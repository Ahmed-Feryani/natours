<?php

class User {
    private $db;
    private $conn;

    public function __construct(Database $database) {
        $this->db = $database;
        $this->conn = $database->getConnection();
    }

    /**
     * Get user profile by ID
     */
    public function getProfileById($user_id) {
        $stmt = $this->db->prepare(
            "SELECT id, name, email, phone, photo, role, bio, created_at FROM users WHERE id = ?"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Get user by email
     */
    public function getUserByEmail($email) {
        $stmt = $this->db->prepare(
            "SELECT id, name, email, password, role FROM users WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Check if email already exists
     */
    public function emailExists($email, $exclude_id = null) {
        if ($exclude_id) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $exclude_id);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    /**
     * Update user profile
     */
    public function updateProfile($user_id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE users SET name = ?, email = ?, phone = ?, bio = ? WHERE id = ?"
        );
        $stmt->bind_param("ssssi", $data['name'], $data['email'], $data['phone'], $data['bio'], $user_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Update user password
     */
    public function updatePassword($user_id, $new_password) {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed, $user_id);

        return $stmt->execute();
    }

    /**
     * Get user password by ID
     */
    public function getPasswordById($user_id) {
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        $user = $result->fetch_assoc();
        return $user['password'];
    }

    /**
     * Update user photo
     */
    public function updatePhoto($user_id, $photo_path) {
        $stmt = $this->db->prepare("UPDATE users SET photo = ? WHERE id = ?");
        $stmt->bind_param("si", $photo_path, $user_id);

        return $stmt->execute();
    }
}
