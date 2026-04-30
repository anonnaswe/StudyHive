<?php
class ResourceController {
    public function index() {
        requireLogin();
        $search = trim($_GET['search'] ?? '');
        $resources = Resource::all($search);
        require __DIR__ . '/../views/resources/index.php';
    }
    public function create() { requireLogin(); require __DIR__ . '/../views/resources/create.php'; }
    public function store() {
        requireLogin();
        $fileName = '';
        if (!empty($_FILES['file']['name'])) {
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['file']['name']);
            move_uploaded_file($_FILES['file']['tmp_name'], __DIR__ . '/../../uploads/' . $safeName);
            $fileName = $safeName;
        }
        Resource::create([
            'user_id'=>currentUser()['id'], 'title'=>trim($_POST['title'] ?? ''), 'course'=>trim($_POST['course'] ?? ''),
            'description'=>trim($_POST['description'] ?? ''), 'file_name'=>$fileName, 'video_link'=>trim($_POST['video_link'] ?? '')
        ]);
        flash('success', 'Resource uploaded successfully.');
        redirect('resources');
    }
    public function delete() {
        requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) Resource::delete($id);
        flash('success', 'Resource deleted.');
        redirect('resources');
    }
    public function comment() {
        requireLogin();
        $resourceId = (int)($_POST['resource_id'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        if ($resourceId && $comment) Comment::create($resourceId, currentUser()['id'], $comment);
        redirect('resources');
    }
}
