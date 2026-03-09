<?php if ($pager->hasPrevious()): ?>
<a href="<?= $pager->getPreviousPage() ?>" class="join-item btn">Prev</a>
<?php endif ?>

<?php foreach ($pager->links() as $link): ?>
    <?php if ($link['active']): ?>
        <span class="join-item btn btn-active"><?= $link['title'] ?></span>
    <?php else: ?>
        <a href="<?= $link['uri'] ?>" class="join-item btn"><?= $link['title'] ?></a>
    <?php endif ?>
<?php endforeach ?>

<?php if ($pager->hasNext()): ?>
<a href="<?= $pager->getNextPage() ?>" class="join-item btn">Next</a>
<?php endif ?>