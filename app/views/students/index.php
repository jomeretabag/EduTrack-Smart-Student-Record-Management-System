<main class="main-content">
    <div class="container-fluid">
        <div class="page-heading">
            <div><p class="eyebrow">DATABASE</p><h2>Student Records</h2><p><?= (int) $total ?> registered student<?= $total === 1 ? '' : 's' ?></p></div>
            <a class="btn btn-primary" href="<?= htmlspecialchars($baseUrl . '/students/create', ENT_QUOTES, 'UTF-8') ?>"><i class="fa-solid fa-plus me-2"></i>Add Student</a>
        </div>

        <div class="panel-card">
            <form class="filter-bar" method="get" action="<?= htmlspecialchars($baseUrl . '/students', ENT_QUOTES, 'UTF-8') ?>">
                <div class="search-field">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="search" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search name or student ID..." aria-label="Search students">
                </div>
                <select name="sex" class="form-select filter-select" aria-label="Filter by sex">
                    <option value="">All Sex</option>
                    <option value="Male" <?= $sex === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $sex === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter me-2"></i>Apply</button>
                <a class="btn btn-light" href="<?= htmlspecialchars($baseUrl . '/students', ENT_QUOTES, 'UTF-8') ?>">Clear</a>
            </form>

            <div class="table-responsive">
                <table class="table edutrack-table mb-0">
                    <thead><tr><th>Student ID</th><th>Student Name</th><th>Sex</th><th>Birth Date</th><th>Registration Date</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php if (!$students): ?>
                        <tr><td colspan="6" class="empty-state"><i class="fa-solid fa-users-slash"></i><strong>No students found</strong><span>Try changing your search or filters.</span></td></tr>
                    <?php else: foreach ($students as $student):
                        $name = trim($student['first_name'] . ' ' . ($student['middle_name'] ? $student['middle_name'] . ' ' : '') . $student['last_name'] . ($student['suffix'] ? ' ' . $student['suffix'] : ''));
                    ?>
                        <tr>
                            <td><span class="student-id">ST-<?= str_pad((string) $student['id'], 5, '0', STR_PAD_LEFT) ?></span></td>
                            <td><strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><span class="sex-badge <?= strtolower($student['sex']) ?>"><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars(date('M d, Y', strtotime($student['birth_day'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(date('M d, Y', strtotime($student['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-end action-group">
                                <a class="action-btn view" href="<?= htmlspecialchars($baseUrl . '/students/show/' . $student['id'], ENT_QUOTES, 'UTF-8') ?>" title="View"><i class="fa-solid fa-eye"></i></a>
                                <a class="action-btn edit" href="<?= htmlspecialchars($baseUrl . '/students/update/' . $student['id'], ENT_QUOTES, 'UTF-8') ?>" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" action="<?= htmlspecialchars($baseUrl . '/students/delete/' . $student['id'], ENT_QUOTES, 'UTF-8') ?>" class="delete-form d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <button class="action-btn delete" type="submit" title="Delete" data-confirm="Delete <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>?"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="pagination-wrap" aria-label="Student pagination">
                    <ul class="pagination mb-0">
                        <?php
                        $query = http_build_query(array_filter(['search' => $search, 'sex' => $sex]));
                        $prefix = $query !== '' ? '&' : '';
                        ?>
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= htmlspecialchars($baseUrl . '/students?'.$query.$prefix.'page='.max(1, $page - 1), ENT_QUOTES, 'UTF-8') ?>">Previous</a></li>
                        <?php for ($p = 1; $p <= $pages; $p++): ?>
                            <li class="page-item <?= $p === $page ? 'active' : '' ?>"><a class="page-link" href="<?= htmlspecialchars($baseUrl . '/students?'.$query.$prefix.'page='.$p, ENT_QUOTES, 'UTF-8') ?>"><?= $p ?></a></li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= htmlspecialchars($baseUrl . '/students?'.$query.$prefix.'page='.min($pages, $page + 1), ENT_QUOTES, 'UTF-8') ?>">Next</a></li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</main>
