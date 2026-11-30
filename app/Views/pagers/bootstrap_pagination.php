<?php
use CodeIgniter\Pager\PagerRenderer;
/** @var PagerRenderer $pager */
$pager->setSurroundCount(2);
?>
<nav aria-label="Navigasi Halaman Buku">
    <ul class="pagination justify-content-center align-items-center mb-0 gap-1">
        <?php if ($pager->hasPrevious()) : ?>
            <li class="page-item">
                <a class="page-link rounded-3 px-3 py-2 border text-dark" href="<?= $pager->getFirst() ?>" aria-label="Halaman Pertama" title="Halaman Pertama">
                    <i class="fas fa-angles-left"></i>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link rounded-3 px-3 py-2 border text-dark" href="<?= $pager->getPrevious() ?>" aria-label="Sebelumnya" title="Sebelumnya">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link rounded-3 px-3 py-2 border <?= $link['active'] ? 'bg-primary border-primary text-white fw-bold shadow-sm' : 'text-dark' ?>" href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li class="page-item">
                <a class="page-link rounded-3 px-3 py-2 border text-dark" href="<?= $pager->getNext() ?>" aria-label="Berikutnya" title="Berikutnya">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link rounded-3 px-3 py-2 border text-dark" href="<?= $pager->getLast() ?>" aria-label="Halaman Terakhir" title="Halaman Terakhir">
                    <i class="fas fa-angles-right"></i>
                </a>
            </li>
        <?php endif ?>
    </ul>
</nav>

