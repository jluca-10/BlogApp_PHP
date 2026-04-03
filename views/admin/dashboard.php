<?php $pageTitle = 'Admin Panel'; ?>

<div class="page-wrap">
    <h1 class="page-title">🛡️ Admin Panel</h1>
    <p class="page-subtitle">Manage all content, users, and categories.</p>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $totalPosts; ?></div>
            <div class="stat-label">Total Posts</div>
        </div>
        <div class="stat-card green">
            <div class="stat-number"><?php echo $totalUsers; ?></div>
            <div class="stat-label">Registered Users</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-number"><?php echo $totalComments; ?></div>
            <div class="stat-label">Total Comments</div>
        </div>
    </div>

    <!-- Admin Tabs -->
    <div class="auth-tabs" style="margin-bottom:28px;">
        <div class="auth-tab active" onclick="adminTab('posts')">📄 All Posts</div>
        <div class="auth-tab" onclick="adminTab('users')">👥 Users</div>
        <div class="auth-tab" onclick="adminTab('comments')">💬 Comments</div>
        <div class="auth-tab" onclick="adminTab('categories')">📂 Categories</div>
    </div>

    <!-- POSTS TAB -->
    <div id="admin-posts">
        <div class="card table-wrap">
            <h3 style="color:#1e3a8a;margin-bottom:16px;">All Posts</h3>
            <?php if (!empty($deleteMsg)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($deleteMsg); ?></div>
            <?php endif; ?>
            <table>
                <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($allPosts as $p): ?>
                    <tr>
                        <td><a href="index.php?page=post&id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars(substr($p['title'], 0, 45)); ?><?php echo strlen($p['title']) > 45 ? '...' : ''; ?></a></td>
                        <td><?php echo htmlspecialchars($p['username']); ?></td>
                        <td><?php echo $p['category_name'] ? htmlspecialchars($p['category_name']) : '—'; ?></td>
                        <td><span class="badge badge-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                        <td style="display:flex;gap:6px;">
                            <a href="index.php?page=edit_post&id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm">✏️</a>
                            <a href="index.php?page=admin_delete_post&id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this post?')">🗑</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- USERS TAB -->
    <div id="admin-users" style="display:none;">
        <div class="card table-wrap">
            <h3 style="color:#1e3a8a;margin-bottom:16px;">All Users</h3>
            <?php if (!empty($userMsg)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($userMsg); ?></div>
            <?php endif; ?>
            <table>
                <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($allUsers as $u): ?>
                    <tr>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><span class="badge badge-<?php echo $u['role']; ?>"><?php echo ucfirst($u['role']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <?php if ($u['role'] !== 'admin'): ?>
                            <a href="index.php?page=admin_delete_user&id=<?php echo $u['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete user <?php echo htmlspecialchars($u['username']); ?>?')">Delete</a>
                            <?php else: ?>
                            <span style="color:#9ca3af;font-size:0.82rem;">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- COMMENTS TAB -->
    <div id="admin-comments" style="display:none;">
        <div class="card table-wrap">
            <h3 style="color:#1e3a8a;margin-bottom:16px;">All Comments</h3>
            <table>
                <thead><tr><th>Comment</th><th>By</th><th>On Post</th><th>Date</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($allComments as $c): ?>
                    <tr>
                        <td><?php echo htmlspecialchars(substr($c['content'], 0, 60)); ?>...</td>
                        <td><?php echo htmlspecialchars($c['username']); ?></td>
                        <td><a href="index.php?page=post&id=<?php echo $c['post_id']; ?>"><?php echo htmlspecialchars(substr($c['post_title'], 0, 30)); ?>...</a></td>
                        <td><?php echo date('M d, Y', strtotime($c['created_at'])); ?></td>
                        <td>
                            <a href="index.php?page=admin_delete_comment&id=<?php echo $c['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this comment?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- CATEGORIES TAB -->
    <div id="admin-categories" style="display:none;">
        <div class="card" style="max-width:520px;margin-bottom:22px;">
            <h3 style="color:#1e3a8a;margin-bottom:16px;">Add New Category</h3>
            <?php if (!empty($catMsg)): ?>
                <div class="alert <?php echo strpos($catMsg, 'created') !== false ? 'alert-success' : 'alert-error'; ?>"><?php echo htmlspecialchars($catMsg); ?></div>
            <?php endif; ?>
            <form method="post" action="index.php?page=admin&tab=categories">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="cat_name" placeholder="e.g. Science, Music..." required>
                </div>
                <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
            </form>
        </div>
        <div class="card table-wrap">
            <h3 style="color:#1e3a8a;margin-bottom:16px;">All Categories</h3>
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($allCategories as $cat): ?>
                    <tr>
                        <td><?php echo $cat['id']; ?></td>
                        <td><?php echo htmlspecialchars($cat['name']); ?></td>
                        <td>
                            <a href="index.php?page=admin_delete_cat&id=<?php echo $cat['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete category \'<?php echo htmlspecialchars($cat['name']); ?>\'? Posts will lose this category.')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function adminTab(name) {
    ['posts','users','comments','categories'].forEach(function(t) {
        document.getElementById('admin-' + t).style.display = (t === name) ? 'block' : 'none';
    });
    document.querySelectorAll('.auth-tab').forEach(function(el, i) {
        var tabs = ['posts','users','comments','categories'];
        el.classList.toggle('active', tabs[i] === name);
    });
}
// Auto-open tab from URL param
var urlTab = '<?php echo isset($_GET['tab']) ? htmlspecialchars($_GET['tab']) : 'posts'; ?>';
adminTab(urlTab);
</script>
