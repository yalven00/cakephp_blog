<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;

class CommentsController extends AppController
{
    /**
     * Список всех комментариев (с фильтром по посту)
     */
    public function index()
    {
        // Фильтр по посту, если передан параметр post_id
        $conditions = [];
        if ($this->request->getQuery('post_id')) {
            $conditions['Comments.post_id'] = $this->request->getQuery('post_id');
        }

        $comments = $this->Comments->find()
            ->contain(['Posts'])
            ->where($conditions)
            ->order(['Comments.created' => 'DESC']);

        $this->set('comments', $this->paginate($comments));
    }

    /**
     * Редактирование комментария
     */
    public function edit($id = null)
    {
        if (!$id) {
            $this->Flash->error('Не указан ID комментария');
            return $this->redirect(['action' => 'index']);
        }

        try {
            $comment = $this->Comments->get($id, [
                'contain' => ['Posts']
            ]);
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            $this->Flash->error('Комментарий не найден');
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $comment = $this->Comments->patchEntity($comment, $this->request->getData());
            if ($this->Comments->save($comment)) {
                $this->Flash->success('Комментарий обновлён.');
                return $this->redirect(['action' => 'index', '?' => ['post_id' => $comment->post_id]]);
            }
            $this->Flash->error('Не удалось обновить комментарий.');
        }

        $posts = $this->Comments->Posts->find('list', ['limit' => 200]);
        $this->set(compact('comment', 'posts'));
    }


    /**
     * View method
     *
     * @param string|null $id Comment id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
     public function view($id = null)
     {
       if (!$id) {
        $this->Flash->error('Не указан ID комментария');
        return $this->redirect(['action' => 'index']);
        }

      try {
          $comment = $this->Comments->get($id, [
            'contain' => ['Posts']
        ]);
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
        $this->Flash->error('Комментарий не найден');
        return $this->redirect(['action' => 'index']);
        }

    $this->set(compact('comment'));
 }



    /**
     * Удаление комментария
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        
        if (!$id) {
            $this->Flash->error('Не указан ID комментария');
            return $this->redirect(['action' => 'index']);
        }

        try {
            $comment = $this->Comments->get($id);
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            $this->Flash->error('Комментарий не найден');
            return $this->redirect(['action' => 'index']);
        }

        $postId = $comment->post_id;

        if ($this->Comments->delete($comment)) {
            $this->Flash->success('Комментарий удалён.');
        } else {
            $this->Flash->error('Не удалось удалить комментарий.');
        }

        return $this->redirect(['action' => 'index', '?' => ['post_id' => $postId]]);
    }
}