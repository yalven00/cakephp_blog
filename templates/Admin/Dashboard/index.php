<h1>Административная панель</h1>
<p>Всего постов: <?= $postsCount ?></p>
<p>Всего комментариев: <?= $commentsCount ?></p>
<p><?= $this->Html->link('Управление постами', ['controller' => 'Posts', 'action' => 'index']) ?></p>
<p><?= $this->Html->link('Управление комментариями', ['controller' => 'Comments', 'action' => 'index']) ?></p>