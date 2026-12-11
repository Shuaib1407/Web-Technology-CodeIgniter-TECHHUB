<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class NewsController extends BaseController
{
    public function index()
    {
        $articleModel = new ArticleModel();

        $data['articles'] = $articleModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('news/index', $data);
    }

    public function show($id)
    {
        $articleModel = new ArticleModel();

        $article = $articleModel->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('news/view', ['article' => $article]);
    }

    public function publish()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return view('news/publish');
    }

    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $rules = [
            'title' => 'required|max_length[200]',
            'content' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $articleModel = new ArticleModel();

        $articleModel->insert([
            'user_id' => session()->get('user_id'),
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content')
        ]);

        return redirect()->to('/news')
            ->with('success', 'Article published successfully.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $articleModel = new ArticleModel();

        $article = $articleModel->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($article['user_id'] != session()->get('user_id')) {
            return redirect()->to('/news')
                ->with('error', 'You are not authorized to edit this article.');
        }

        return view('news/edit', ['article' => $article]);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $articleModel = new ArticleModel();

        $article = $articleModel->find($id);

        if (!$article || $article['user_id'] != session()->get('user_id')) {
            return redirect()->to('/news')
                ->with('error', 'You are not authorized to update this article.');
        }

        $rules = [
            'title' => 'required|max_length[200]',
            'content' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $articleModel->update($id, [
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content')
        ]);

        return redirect()->to('/news')
            ->with('success', 'Article updated successfully.');
    }

    public function delete($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $articleModel = new ArticleModel();

        $article = $articleModel->find($id);

        if (!$article || $article['user_id'] != session()->get('user_id')) {
            return redirect()->to('/news')
                ->with('error', 'You are not authorized to delete this article.');
        }

        $articleModel->delete($id);

        return redirect()->to('/news')
            ->with('success', 'Article deleted successfully.');
    }
    public function manage()
    {
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    $articleModel = new ArticleModel();

    $articles = $articleModel
        ->where('user_id', session()->get('user_id'))
        ->orderBy('id', 'DESC')
        ->findAll();

    return view('news/manage', [
        'articles' => $articles
    ]);
    }
}
