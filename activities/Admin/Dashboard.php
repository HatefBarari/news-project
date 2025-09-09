<?php

namespace Admin;

use database\DataBase;

class Dashboard extends Admin
{
    public function index()
    {
        $db = new DataBase();
        $categoriesCount = $db->select('SELECT COUNT(*) FROM categories;')->fetch();
        $userCount = $db->select('SELECT COUNT(*) FROM users WHERE permission = "user";')->fetch();
        $adminCount = $db->select('SELECT COUNT(*) FROM users WHERE permission = "admin";')->fetch();
        $postsCount = $db->select('SELECT COUNT(*) FROM posts;')->fetch();
        $postViews = $db->select('SELECT SUM(view) FROM posts')->fetch();
        $commentsCount = $db->select('SELECT COUNT(*) FROM comments;')->fetch();
        $commentUnseenCount = $db->select('SELECT COUNT(*) FROM comments WHERE status = "unseen";')->fetch();
        $commentApprovedCount = $db->select('SELECT COUNT(*) FROM comments WHERE status = "approved";')->fetch();
        $mostViewedPosts = $db->select('SELECT * FROM posts WHERE view ORDER BY view DESC LIMIT 0,5;')->fetchAll();
        $mostCommentedPosts = $db->select('SELECT posts.id, posts.title, COUNT(comments.post_id) AS comment_count FROM posts LEFT JOIN comments ON posts.id = comments.post_id GROUP BY posts.id ORDER BY comment_count DESC LIMIT 0,5;')->fetchAll();
        $lastComments = $db->select('SELECT comments.id, comments.comment, comments.status , users.username FROM comments , users WHERE comments.user_id = users.id ORDER BY comments.created_at DESC LIMIT 0,5;')->fetchAll();
        require_once(BASE_PATH . '/template/admin/dashboards/index.php');
    }
}
