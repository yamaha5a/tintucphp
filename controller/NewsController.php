<?php
require_once __DIR__ . '/../model/NewsModel.php';

class NewsController {
    private NewsModel $newsModel;

    public function __construct(NewsModel $newsModel)
    {
        $this->newsModel = $newsModel;
    }

    public function home(): array
    {
        $posts = $this->newsModel->fetchAllPosts();
        // show only a few on home
        return [
            'posts' => array_slice($posts, 0, 5)
        ];
    }

    public function list(): array
    {
        return [
            'posts' => $this->newsModel->fetchAllPosts()
        ];
    }

    public function detail(int $id): array
    {
        $post = $this->newsModel->fetchPostById($id);
        return [ 'post' => $post ];
    }
}
?>


