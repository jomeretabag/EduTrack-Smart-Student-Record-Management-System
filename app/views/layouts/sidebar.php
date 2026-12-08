<aside class="sidebar" id="sidebar">
    <div class="brand">
        <a href="<?= htmlspecialchars($baseUrl . '/', ENT_QUOTES, 'UTF-8') ?>" class="brand-link">
            <span class="brand-mark"><i class="fa-solid fa-graduation-cap"></i></span>
            <span>
                <strong>EduTrack</strong>
                <small>Smart Student Records</small>
            </span>
        </a>
    </div>
    <nav class="sidebar-nav" aria-label="Main navigation">
        <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= htmlspecialchars($baseUrl . '/', ENT_QUOTES, 'UTF-8') ?>">
            <i class="fa-solid fa-gauge-high"></i><span>Dashboard</span>
        </a>
        <div class="nav-label">STUDENT MANAGEMENT</div>
        <a class="<?= $activePage === 'students' ? 'active' : '' ?>" href="<?= htmlspecialchars($baseUrl . '/students', ENT_QUOTES, 'UTF-8') ?>">
            <i class="fa-solid fa-users"></i><span>Student Records</span>
        </a>
        <a class="<?= $activePage === 'add-student' ? 'active' : '' ?>" href="<?= htmlspecialchars($baseUrl . '/students/create', ENT_QUOTES, 'UTF-8') ?>">
            <i class="fa-solid fa-user-plus"></i><span>Add Student</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <i class="fa-solid fa-shield-halved"></i>
        <div><strong>Secure System</strong><small>Administrator</small></div>
    </div>
</aside>
