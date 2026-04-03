<?php $pageTitle = 'Blog'; ?>

<div class="page-wrap">
    <div class="two-col">
        <div>
            <h1 class="page-title">All Posts</h1>
            <p class="page-subtitle">
                <?php if (!empty($currentCat)): ?>
                    Showing posts in: <strong><?php echo htmlspecialchars($currentCat); ?></strong>
                    &mdash; <a href="index.php?page=blog">Clear filter</a>
                <?php else: ?>
                    Browse all published articles
                <?php endif; ?>
            </p>

            <?php if (empty($posts)): ?>
                <div class="no-posts"><p>No posts found. <a href="index.php?page=new_post">Write one!</a></p></div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <div class="post-card">
                    <h2><a href="index.php?page=post&id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h2>
                    <div class="post-meta">
                        <span>✍️ <?php echo htmlspecialchars($post['username']); ?></span>
                        <span>🗓 <?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                        <?php if ($post['category_name']): ?>
                            <span class="tag"><?php echo htmlspecialchars($post['category_name']); ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="post-excerpt"><?php echo htmlspecialchars(substr($post['content'], 0, 220)); ?>...</p>
                    <a href="index.php?page=post&id=<?php echo $post['id']; ?>" class="read-more">Read more →</a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div>
            <div class="sidebar-card">
                <h3>📂 Categories</h3>
                <ul>
                    <li><a href="index.php?page=blog">All Posts</a></li>
                    <?php foreach ($categories as $cat): ?>
                    <li><a href="index.php?page=blog&cat=<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="sidebar-card">
                <h3>✏️ Want to write?</h3>
                <p style="color:#6b7280;font-size:0.9rem;margin-bottom:14px;">Join BlueBlog and share your story with the world.</p>
                <a href="index.php?page=login" class="btn btn-primary" style="width:100%;display:block;text-align:center;">Join Now</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
