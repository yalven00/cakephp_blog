<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;

class DashboardController extends AppController
{
    /**
     * Отключаем автоматическую загрузку модели
     */
    public function initialize(): void
    {
        parent::initialize();
        
        // Явно указываем, что модель не нужна
        $this->modelClass = null;
        
        // ИЛИ раскомментируйте, если хотите использовать конкретную модель
        // $this->loadModel('Posts');
        // $this->loadModel('Comments');
    }

    public function index()
    {

        $postsTable = $this->fetchTable('Posts');
        $commentsTable = $this->fetchTable('Comments');
        

        $postsCount = $postsTable->find()->count();
        $commentsCount = $commentsTable->find()->count();
        

        $latestPosts = $postsTable->find()
            ->order(['created' => 'DESC'])
            ->limit(5);

        $latestComments = $commentsTable->find()
            ->contain(['Posts'])
            ->order(['created' => 'DESC'])
            ->limit(5);
        
        $this->set(compact('postsCount', 'commentsCount', 'latestPosts', 'latestComments'));
    }
}