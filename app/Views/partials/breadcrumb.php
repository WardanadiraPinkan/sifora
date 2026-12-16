<?php

declare(strict_types=1);

$breadcrumbItems = $breadcrumbItems ?? [];
$totalItems = count($breadcrumbItems);
?>
<?php if (!empty($breadcrumbItems)): ?>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <?php $loopIndex = 0; foreach ($breadcrumbItems as $item): ?>
                <?php $loopIndex++; ?>
                <li class="breadcrumb-item <?= $loopIndex < $totalItems ? '' : 'active' ?>">
                    <?php if (!empty($item['url']) && $loopIndex < $totalItems): ?>
                        <a href="<?= e($item['url']) ?>"><?= e($item['title']) ?></a>
                    <?php else: ?>
                        <?= e($item['title']) ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>
