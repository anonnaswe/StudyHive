<?php
class User {
    public static function findByEmail($email) {
        $stmt = Database::connect()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    public static function create($name, $email, $password, $role = 'student') {
        $stmt = Database::connect()->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');
        return $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    }
    public static function all() {
        return Database::connect()->query('SELECT id,name,email,role,created_at FROM users ORDER BY id DESC')->fetchAll();
    }
    public static function updateProfile($id, $name, $email) {
        $stmt = Database::connect()->prepare('UPDATE users SET name=?, email=? WHERE id=?');
        return $stmt->execute([$name, $email, $id]);
    }
    public static function delete($id) {
        $stmt = Database::connect()->prepare('DELETE FROM users WHERE id=? AND role != "admin"');
        return $stmt->execute([$id]);
    }
}
