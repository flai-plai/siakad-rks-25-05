<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

$this->render('_head');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100" data-bs-theme="light">
<head>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title) ?></title>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<<<<<<< HEAD
<?php if (!Yii::$app->user->isGuest) { ?>
<?= $this->render('_header') ?>
<?php } ?>
=======
<?php if (!Yii::$app->user->isGuest): ?>
    <?= $this->render('_header') ?>
<?php endif; ?>
>>>>>>> 56f7ce25396e2c57604e0136bd8ae768b490edb2

<main id="main" class="flex-grow-1" role="main">
    <div class="container">
        <?php if (!Yii::$app->user->isGuest && !empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<?php if (!Yii::$app->user->isGuest): ?>
    <?= $this->render('_footer') ?>
<?php endif; ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>