<?php
    namespace App\Controllers;
    use App\Core\Controller;
    use App\Models\PostRepository;

    class HomeController extends Controller {

        public function index() {
            $postRepo = new PostRepository();
            $posts = $postRepo->getAllWithDetails();
            $this->renderView('home/index', ['posts' => $posts]);
        }
    }
?>
