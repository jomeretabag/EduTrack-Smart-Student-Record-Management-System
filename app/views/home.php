<main class="main-content">
    <div class="container-fluid">
        <div class="welcome-row">
            <div>
                <p class="eyebrow">OVERVIEW</p>
                <h2>Welcome back, Administrator</h2>
                <p>Here is your student record summary for today.</p>
            </div>
            <a class="btn btn-primary" href="<?= htmlspecialchars($baseUrl . '/students/create', ENT_QUOTES, 'UTF-8') ?>">
                <i class="fa-solid fa-plus me-2"></i>Add New Student
            </a>
        </div>

        <div class="row g-3 dashboard-cards">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon navy"><i class="fa-solid fa-users"></i></div>
                    <div><p>Total Students</p><h3><?= (int) $totalStudents ?></h3></div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fa-solid fa-person"></i></div>
                    <div><p>Male Students</p><h3><?= (int) $maleStudents ?></h3></div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon pink"><i class="fa-solid fa-person-dress"></i></div>
                    <div><p>Female Students</p><h3><?= (int) $femaleStudents ?></h3></div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-xl-8">
                <div class="panel-card h-100">
                    <div class="panel-header">
                        <div><p class="eyebrow">REGISTRATION OVERVIEW</p><h3>Students Registered</h3></div>
                        <span class="badge-soft">Last 6 months</span>
                    </div>
                    <div class="chart-area" aria-label="Student registration overview">
                        <?php
                        $maxTotal = max(1, ...array_column($monthlyRegistrations, 'total'));
                        foreach ($monthlyRegistrations as $month):
                            $height = (int) round((($month['total'] / $maxTotal) * 100));
                        ?>
                            <div class="chart-column">
                                <span class="chart-value"><?= (int) $month['total'] ?></span>
                                <div class="chart-track"><div class="chart-bar" style="height: <?= $height ?>%"></div></div>
                                <span class="chart-label"><?= htmlspecialchars($month['label'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="panel-card quick-actions h-100">
                    <div class="panel-header"><div><p class="eyebrow">SHORTCUTS</p><h3>Quick Actions</h3></div></div>
                    <a href="<?= htmlspecialchars($baseUrl . '/students', ENT_QUOTES, 'UTF-8') ?>"><span><i class="fa-solid fa-list"></i></span><div><strong>View Students</strong><small>Browse all records</small></div><i class="fa-solid fa-chevron-right"></i></a>
                    <a href="<?= htmlspecialchars($baseUrl . '/students/create', ENT_QUOTES, 'UTF-8') ?>"><span><i class="fa-solid fa-user-plus"></i></span><div><strong>Register Student</strong><small>Add a new record</small></div><i class="fa-solid fa-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <div class="panel-card mt-3">
            <div class="panel-header">
                <div><p class="eyebrow">LATEST REGISTRATIONS</p><h3>Recently Added Students</h3></div>
                <a class="btn btn-outline-primary btn-sm" href="<?= htmlspecialchars($baseUrl . '/students', ENT_QUOTES, 'UTF-8') ?>">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table edutrack-table mb-0">
                    <thead><tr><th>Student ID</th><th>Student Name</th><th>Sex</th><th>Birth Date</th><th>Registered</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php if (!$recentStudents): ?>
                        <tr><td colspan="6" class="empty-state">No student records yet.</td></tr>
                    <?php else: foreach ($recentStudents as $student):
                        $name = trim($student['first_name'] . ' ' . ($student['middle_name'] ? $student['middle_name'] . ' ' : '') . $student['last_name'] . ($student['suffix'] ? ' ' . $student['suffix'] : ''));
                    ?>
                        <tr>
                            <td><span class="student-id">ST-<?= str_pad((string) $student['id'], 5, '0', STR_PAD_LEFT) ?></span></td>
                            <td><strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><span class="sex-badge <?= strtolower($student['sex']) ?>"><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars(date('M d, Y', strtotime($student['birth_day'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(date('M d, Y', strtotime($student['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-end"><a class="action-btn" href="<?= htmlspecialchars($baseUrl . '/students/show/' . $student['id'], ENT_QUOTES, 'UTF-8') ?>" title="View"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
