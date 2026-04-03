<?php $pageTitle = 'My Posts'; ?>

<div class="page-wrap">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <h1 class="page-title">📋 My Posts</h1>
        <a href="index.php?page=new_post" class="btn btn-primary">+ New Post</a>
    </div>
    <p class="page-subtitle">Manage all your published and draft posts.</p>

    <?php if (!empty($deleteMsg)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($deleteMsg); ?></div>
    <?php endif; ?>

    <?php if (empty($myPosts)): ?>
        <div class="no-posts card">
            <p>You haven't written any posts yet.</p>
            <br>
            <a href="index.php?page=new_post" class="btn btn-primary">Write your first post</a>
        </div>
    <?php else: ?>
        <div class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($myPosts as $p): ?>
                    <tr>
                        <td><a href="index.php?page=post&id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></td>
                        <td><?php echo $p['category_name'] ? htmlspecialchars($p['category_name']) : '<span style="color:#9ca3af">None</span>'; ?></td>
                        <td><span class="badge badge-<?php echo $p['status']; ?>"><?php echo ucfirst($p['status']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                        <td style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="index.php?page=edit_post&id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm">✏️ Edit</a>
                            <a href="index.php?page=delete_post&id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this post permanently?')">🗑</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
