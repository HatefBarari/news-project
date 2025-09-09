<?php 

namespace Admin;
use database\DataBase;

class Comment extends Admin{
    public function index(){
        $db = new DataBase();
        $comments = $db->select('SELECT comments.*, users.email AS user_email, posts.title AS post_title FROM comments LEFT JOIN users ON comments.user_id = users.id LEFT JOIN posts ON comments.post_id = posts.id ORDER BY `id` DESC');
        $unseenComments = $db->select('SELECT * FROM comments WHERE status = ?' , ['unseen']);
        foreach($unseenComments as $comment){
            $db->update('comments', $comment['id'], ['status'], ['seen']);
        }
        require_once(BASE_PATH . '/template/admin/comments/index.php');
    }
    public function changeStatus($id)
    {
        $db = new DataBase();
        $comment = $db->select('SELECT * FROM comments WHERE id = ?;', [$id])->fetch();
        if (empty($comment)) {
            $this->redirectBack();
        }
        if ($comment['status'] == 'seen') {
            $db->update('comments', $id, ['status'], ['approved']);
        } else {
            $db->update('comments', $id, ['status'], ['seen']);
        }
        $this->redirectBack();
    }
}