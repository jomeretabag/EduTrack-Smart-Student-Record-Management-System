<header class="topbar">
    <button class="sidebar-toggle" type="button" aria-label="Toggle navigation" aria-controls="sidebar">
        <i class="fa-solid fa-bars"></i>
    </button>
    <div>
        <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= htmlspecialchars($baseUrl . '/', ENT_QUOTES, 'UTF-8') ?>">Home</a></li>
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <?php if (!empty($crumb['active'])): ?>
                        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?></li>
                    <?php else: ?>
                        <li class="breadcrumb-item"><a href="<?= htmlspecialchars($baseUrl . ($crumb['url'] ?? '/'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>
    </div>
    <div class="profile-chip">
        <span class="avatar">A</span>
        <div><strong>Administrator</strong><small>School Admin</small></div>
    </div>
</header>
