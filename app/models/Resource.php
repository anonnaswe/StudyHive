<?php
class Resource {
    public static function all($search = '') {
        if ($search) {
            $stmt = Database::connect()->prepare('SELECT r.*, u.name AS teacher_name FROM resources r JOIN users u ON r.user_id=u.id WHERE r.title LIKE ? OR r.course LIKE ? ORDER BY r.id DESC');
            $stmt->execute(['%' . $search . '%', '%' . $search . '%']);
            return $stmt->fetchAll();
        }
        return Database::connect()->query('SELECT r.*, u.name AS teacher_name FROM resources r JOIN users u ON r.user_id=u.id ORDER BY r.id DESC')->fetchAll();
    }
    public static function find($id) {
        $stmt = Database::connect()->prepare('SELECT * FROM resources WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public static function create($data) {
        $stmt = Database::connect()->prepare('INSERT INTO resources(user_id,title,course,description,file_name,video_link) VALUES(?,?,?,?,?,?)');
        return $stmt->execute([$data['user_id'],$data['title'],$data['course'],$data['description'],$data['file_name'],$data['video_link']]);
    }
    public static function delete($id) {
        $stmt = Database::connect()->prepare('DELETE FROM resources WHERE id=?');
        return $stmt->execute([$id]);
    }
}
