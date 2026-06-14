<?php $pager->setSurroundCount(2) ?>
<nav aria-label="Page navigation">
    <ul class="pagination mb-0 shadow-sm" style="border-radius: 8px;">
        <?php if ($pager->hasPrevious()) : ?>
            <li class="page-item">
                <a class="page-link text-indigo" href="<?= $pager->getFirst() ?>" aria-label="First">
                    <span aria-hidden="true">&laquo;&laquo;</span>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link text-indigo" href="<?= $pager->getPrevious() ?>" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link <?= $link['active'] ? 'bg-indigo border-indigo text-white' : 'text-indigo' ?>" href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li class="page-item">
                <a class="page-link text-indigo" href="<?= $pager->getNext() ?>" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link text-indigo" href="<?= $pager->getLast() ?>" aria-label="Last">
                    <span aria-hidden="true">&raquo;&raquo;</span>
                </a>
            </li>
        <?php endif ?>
    </ul>
</nav>

<style>
.bg-indigo { background-color: #4f46e5 !important; }
.border-indigo { border-color: #4f46e5 !important; }
.text-indigo { color: #4f46e5 !important; }
.page-link:hover { background-color: #e0e7ff; color: #4338ca !important; }
.page-item.active .page-link { background-color: #4f46e5; border-color: #4f46e5; color: white !important; }
</style>
