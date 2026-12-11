<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $articleModel = new ArticleModel();

        $data = [
            'user' => session()->get(),
            'totalArticles' => $articleModel->countAllResults(),
            'latestArticles' => $articleModel
                ->orderBy('created_at', 'DESC')
                ->findAll(5)
        ];

        return view('dashboard/index', $data);
    }
}