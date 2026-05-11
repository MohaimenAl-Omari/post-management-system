<?php
use app\Controller\AdminDashboredController;
use app\Controller\CommentController;
use app\Controller\GroupController;
use app\Controller\PostController;
use app\Controller\AuthController;
use app\Controller\AdminUserController;
use app\Controller\HomeController;
use Router\Router;
//////////////////////////////////////////////////////////////////////////////////
//////////////////// view section ////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
// index 
Router::get('/', function() {
    (new AuthController())->getLogin();
});
Router::get('/index', function() {
    (new AuthController())->getLogin();
});
// home 
Router::get('/auth/home', function() {
    (new HomeController())->index();
});
// admin dashbored
Router::get('/auth/admin_dashbored', function() {
    (new AdminDashboredController())->index();
});
//////////////////////////////////////////////////////////////////////////////////
//////////////////// Auth section ////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
// login 
Router::get('/auth/login', function () {
    (new AuthController())->getLogin();
});
Router::post('/auth/login', function () {
    (new AuthController())->postLogin();
});
// sginUp:
Router::get('/auth/sginUp', function () {
    (new AuthController())->getSignup();
}); 
Router::post('/auth/sginUp', function () {
    (new AuthController())->postSignup();
});
// logout:
Router::get('/auth/logout', function () {
    (new AuthController())->getLogin();
});
Router::post('/auth/logout', function () {
    (new AuthController())->logout();
});
//////////////////////////////////////////////////////////////////////////////////
//////////////////// Post section ////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
Router::post('/post/mypost', function () {
    (new PostController())->getUserPost();
});
Router::post('/post/addpost', function () {
    (new PostController())->addPost();
});
Router::post('/post/editpost', function () {
    (new PostController())->editPost();
});
Router::post('/post/deletepost', function () {
    (new PostController())->deletePost();
});
Router::post('/post/getUserPost', function () {
    (new PostController())->getUserPost();
});
//////////////////////////////////////////////////////////////////////////////////
//////////////////// Comment section /////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
Router::post('/comment/addComment', function () {
    (new CommentController())->addComment();
});
Router::post('/comment/editcomment', function () {
    (new CommentController())->editComment();
});
Router::post('/comment/deleteComment', function () {
    (new CommentController())->deleteComment();
});
Router::post('/comment/getCommentsByPost', function () {
    (new CommentController())->getCommentsByPost();
});
//////////////////////////////////////////////////////////////////////////////////
//////////////////// Group section ///////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
Router::post('/group/addGroup', function () {
    (new GroupController())->addGroup();
});
Router::post('/group/editGroup', function () {
    (new GroupController())->editGroup();
});
Router::post('/group/deleteGroup', function () {
    (new GroupController())->deleteGroup();
});
Router::post('/group/getUserGroups', function () {
    (new GroupController())->getUserGroups();
});
Router::post('/group/getUserInGroups', function () {
    (new GroupController())->getUsersInGroup();
});
Router::post('/group/joinGroupAction', function () {
    (new GroupController())->UserJoinGroup();
});
//////////////////////////////////////////////////////////////////////////////////
//////////////////// admin section ///////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
Router::post('/admin/addUser', function () {
    (new AdminUserController())->addUser();
});
Router::post('/auth/editUser', function () {
    (new AdminUserController())->editUser();
});
Router::post('/admin/deleteUser', function () {
    (new AdminUserController())->deleteUser();
});