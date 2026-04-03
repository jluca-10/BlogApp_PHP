<?php $pageTitle = isset($post['title']) ? $post['title'] : 'Post'; ?>

<div class="page-wrap">
    <?php if (!$post): ?>
        <div class="card">
            <p class="alert alert-error">Post not found. <a href="index.php?page=blog">Back to Blog</a></p>
        </div>
    <?php else: ?>
    <div class="two-col">
        <div class="post-full">
            <div class="card">
                <div class="post-meta" style="margin-bottom:10px;">
                    <a href="index.php?page=blog">← Back to Blog</a>
                </div>
                <h1><?php echo htmlspecialchars($post['title']); ?></h1>
                <div class="post-meta">
                    <span>✍️ <?php echo htmlspecialchars($post['username']); ?></span>
                    <span>🗓 <?php echo date('F d, Y', strtotime($post['created_at'])); ?></span>
                    <?php if ($post['category_name']): ?>
                        <span class="tag"><?php echo htmlspecialchars($post['category_name']); ?></span>
                    <?php endif; ?>
                    <span class="badge badge-<?php echo $post['status']; ?>"><?php echo ucfirst($post['status']); ?></span>
                </div>
                <hr class="section-divider">
                <div class="post-body"><?php echo htmlspecialchars($post['content']); ?></div>

                <?php if (isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $post['user_id'] || $_SESSION['role'] === 'admin')): ?>
                <div style="margin-top:20px;display:flex;gap:10px;">
                    <a href="index.php?page=edit_post&id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">✏️ Edit Post</a>
                    <a href="index.php?page=delete_post&id=<?php echo $post['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">🗑 Delete</a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Comments -->
            <div class="comments-section">
                <h3>💬 Comments (<?php echo count($comments); ?>)</h3>

                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $c): ?>
                    <div class="comment-item">
                        <div>
                            <span class="comment-author"><?php echo htmlspecialchars($c['username']); ?></span>
                            <span class="comment-date"><?php echo date('M d, Y H:i', strtotime($c['created_at'])); ?></span>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="index.php?page=delete_comment&id=<?php echo $c['id']; ?>&post=<?php echo $post['id']; ?>" style="float:right;color:#ef4444;font-size:0.8rem;" onclick="return confirm('Delete comment?')">Delete</a>
                            <?php endif; ?>
                        </div>
                        <p class="comment-text"><?php echo htmlspecialchars($c['content']); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:#9ca3af;font-size:0.95rem;">No comments yet. Be the first to comment!</p>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_id'])): ?>
                <div class="card" style="margin-top:20px;">
                    <h4 style="color:#1e3a8a;margin-bottom:14px;">Leave a Comment</h4>
                    <?php if (!empty($commentError)): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($commentError); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($commentSuccess)): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($commentSuccess); ?></div>
                    <?php endif; ?>
                    <form method="post" action="index.php?page=post&id=<?php echo $post['id']; ?>">
                        <div class="form-group">
                            <textarea name="comment" placeholder="Write your comment here..." required></textarea>
                        </div>
                        <button type="submit" name="add_comment" class="btn btn-primary">Post Comment</button>
                    </form>
                </div>
                <?php else: ?>
                <div class="alert alert-info" style="margin-top:18px;">
                    <a href="index.php?page=login">Log in</a> to leave a comment.
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="sidebar-card">
                <h3>📂 Categories</h3>
                <ul>
                    <?php foreach ($categories as $cat): ?>
                    <li><a href="index.php?page=blog&cat=<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="sidebar-card">
                <h3>🔗 Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php?page=blog">All Posts</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="index.php?page=new_post">Write a Post</a></li>
                    <li><a href="index.php?page=my_posts">My Posts</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
