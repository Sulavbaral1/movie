<?php
$page_title = 'Manage Users';
include __DIR__ . '/includes/header.php';

// Search
$search = trim($_GET['search'] ?? '');
$where = '';
if ($search) {
    $s_esc = mysqli_real_escape_string($conn, $search);
    $where = "WHERE u.username LIKE '%$s_esc%' OR u.email LIKE '%$s_esc%'";
}

// Pagination
$per_page = 15;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$total_count = (int) mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) c FROM users u $where")
)['c'];
$total_pages = ceil($total_count / $per_page);

$users_res = mysqli_query(
    $conn,
    "SELECT u.*,
            COUNT(DISTINCT w.id) watched_count,
            COUNT(DISTINCT wl.id) wl_count,
            COUNT(DISTINCT r.id) rating_count,
            AVG(r.rating) avg_rating
     FROM users u
     LEFT JOIN watched w ON w.user_id = u.id
     LEFT JOIN watchlist wl ON wl.user_id = u.id
     LEFT JOIN ratings r ON r.user_id = u.id
     $where
     GROUP BY u.id
     ORDER BY u.created_at DESC
     LIMIT $per_page OFFSET $offset"
);

$highlight_id = (int) ($_GET['highlight'] ?? 0);
?>

<div class="admin-section-header">
    <h2>👥 All Users <span style="font-size:14px;color:var(--text-muted);font-weight:400;">(
            <?php echo $total_count; ?> registered)
        </span></h2>
</div>

<div class="admin-search-bar">
    <form method="GET" style="display:flex;gap:10px;flex:1;">
        <input type="text" name="search" placeholder="🔍 Search by username or email…"
            value="<?php echo htmlspecialchars($search); ?>">
        <button class="btn btn-primary" type="submit">Search</button>
        <?php if ($search): ?>
            <a href="/cinetex/admin/users.php" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Email</th>
                <th>Joined</th>
                <th>Watched</th>
                <th>Watchlist</th>
                <th>Ratings</th>
                <th>Avg ⭐</th>
                <th>Status</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($users_res) === 0): ?>
                <tr>
                    <td colspan="10" style="text-align:center;padding:40px;color:var(--text-muted);">No users found.</td>
                </tr>
            <?php endif; ?>
            <?php while ($u = mysqli_fetch_assoc($users_res)):
                $is_blocked = (int) ($u['is_blocked'] ?? 0);
                $initials = strtoupper(substr($u['username'], 0, 1));
                $highlight = ($u['id'] == $highlight_id) ? 'background:rgba(232,180,0,0.05);' : '';
                ?>
                <tr id="user-row-<?php echo $u['id']; ?>" style="<?php echo $highlight; ?>">
                    <td class="td-muted">
                        <?php echo $u['id']; ?>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div
                                style="width:34px;height:34px;border-radius:50%;background:<?php echo $is_blocked ? 'linear-gradient(135deg,#c0392b,#e74c3c)' : 'linear-gradient(135deg,#e8b400,#f5cc30)'; ?>;color:<?php echo $is_blocked ? 'white' : '#000'; ?>;font-weight:800;font-size:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <?php echo htmlspecialchars($initials); ?>
                            </div>
                            <span style="font-weight:700;">
                                <?php echo htmlspecialchars($u['username']); ?>
                            </span>
                        </div>
                    </td>
                    <td class="td-muted">
                        <?php echo htmlspecialchars($u['email']); ?>
                    </td>
                    <td class="td-muted">
                        <?php echo date('M d, Y', strtotime($u['created_at'])); ?>
                    </td>
                    <td><span class="badge badge-info">
                            <?php echo (int) $u['watched_count']; ?>
                        </span></td>
                    <td><span class="badge badge-info">
                            <?php echo (int) $u['wl_count']; ?>
                        </span></td>
                    <td><span class="badge badge-info">
                            <?php echo (int) $u['rating_count']; ?>
                        </span></td>
                    <td>
                        <?php if ($u['avg_rating']): ?>
                            <span style="color:var(--admin-gold);font-weight:700;">
                                <?php echo round((float) $u['avg_rating'], 1); ?>
                            </span>
                        <?php else: ?><span class="td-muted">–</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge <?php echo $is_blocked ? 'badge-blocked' : 'badge-active'; ?>"
                            id="status-<?php echo $u['id']; ?>">
                            <?php echo $is_blocked ? '🚫 Blocked' : '✅ Active'; ?>
                        </span>
                    </td>
                    <td style="text-align:center;white-space:nowrap;">
                        <button class="btn btn-xs <?php echo $is_blocked ? 'badge-active btn-success' : 'btn-outline'; ?>"
                            id="block-btn-<?php echo $u['id']; ?>"
                            onclick="toggleBlock(<?php echo $u['id']; ?>, <?php echo $is_blocked; ?>)"
                            style="margin-right:4px;">
                            <?php echo $is_blocked ? '🔓 Unblock' : '🚫 Block'; ?>
                        </button>
                        <button class="btn btn-danger btn-xs"
                            onclick="deleteUser(<?php echo $u['id']; ?>, '<?php echo addslashes($u['username']); ?>')">
                            🗑️ Delete
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <div class="pagination" style="margin-top:20px;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php $params = http_build_query(array_merge($_GET, ['page' => $i])); ?>
            <?php if ($i === $page): ?>
                <span class="current">
                    <?php echo $i; ?>
                </span>
            <?php else: ?>
                <a href="/cinetex/admin/users.php?<?php echo $params; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<script>
    function toggleBlock(userId, currentlyBlocked) {
        const action = currentlyBlocked ? 'unblock' : 'block';
        if (!confirm(`${action.charAt(0).toUpperCase()}${action.slice(1)} this user?`)) return;

        adminAjax('/cinetex/admin/toggle_block.php', { user_id: userId }, function (data) {
            if (data.success) {
                const badge = document.getElementById('status-' + userId);
                const btn = document.getElementById('block-btn-' + userId);
                if (data.blocked) {
                    badge.textContent = '🚫 Blocked';
                    badge.className = 'badge badge-blocked';
                    btn.textContent = '🔓 Unblock';
                    btn.className = 'btn btn-xs btn-success';
                    btn.setAttribute('onclick', `toggleBlock(${userId}, 1)`);
                } else {
                    badge.textContent = '✅ Active';
                    badge.className = 'badge badge-active';
                    btn.textContent = '🚫 Block';
                    btn.className = 'btn btn-xs btn-outline';
                    btn.setAttribute('onclick', `toggleBlock(${userId}, 0)`);
                }
            } else {
                alert('Error: ' + (data.message || 'Could not update user'));
            }
        });
    }

    function deleteUser(userId, username) {
        if (!confirm(`Delete user "${username}"?\n\nThis permanently removes the account, watchlist, ratings, and all activity.`)) return;

        adminAjax('/cinetex/admin/delete_user.php', { user_id: userId }, function (data) {
            if (data.success) {
                const row = document.getElementById('user-row-' + userId);
                if (row) { row.style.transition = 'opacity 0.3s'; row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
            } else {
                alert('Error: ' + (data.message || 'Could not delete user'));
            }
        });
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>