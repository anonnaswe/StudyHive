<?php
class Comment {
    public static function forResource($resourceId) {
        $stmt = Database::connect()->prepare('SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id=u.id WHERE c.resource_id=? ORDER BY c.id DESC');
        $stmt->execute([$resourceId]);
        return $stmt->fetchAll();
    }
    public static function create($resourceId, $userId, $comment) {
        $stmt = Database::connect()->prepare('INSERT INTO comments(resource_id,user_id,comment) VALUES(?,?,?)');
        return $stmt->execute([$resourceId, $userId, $comment]);
    }
}
