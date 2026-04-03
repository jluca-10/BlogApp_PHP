<?php $pageTitle = 'Welcome'; ?>

<div class="page-wrap">
    <div class="hero">
        <h1>Welcome to BlueBlog</h1>
        <p>A place to share ideas, stories, and knowledge. Read the latest posts or start writing your own.</p>
        <br>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="index.php?page=login" class="btn btn-nav" style="background:white;color:#1e3a8a;margin-right:10px;">Get Started</a>
        <?php else: ?>
            <a href="index.php?page=new_post" class="btn btn-nav" style="background:white;color:#1e3a8a;margin-right:10px;">+ Write a Post</a>
        <?php endif; ?>
        <a href="index.php?page=blog" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:2px solid rgba(255,255,255,0.4);">Read Blog</a>
    </div>

    <div class="two-col">
        <div>
            <h2 class="page-title">Latest Posts</h2>
            <p class="page-subtitle">Fresh from the community</p>

            <?php if (empty($posts)): ?>
                <div class="no-posts"><p>No posts yet. Be the first to write something!</p></div>
            <?php else: ?>
                <?php foreach (array_slice($posts, 0, 5) as $post): ?>
                <div class="post-card">
                    <h2><a href="index.php?page=post&id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h2>
                    <div class="post-meta">
                        <span>✍️ <?php echo htmlspecialchars($post['username']); ?></span>
                        <span>🗓 <?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                        <?php if ($post['category_name']): ?>
                            <span class="tag"><?php echo htmlspecialchars($post['category_name']); ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="post-excerpt"><?php echo htmlspecialchars(substr($post['content'], 0, 200)); ?>...</p>
                    <a href="index.php?page=post&id=<?php echo $post['id']; ?>" class="read-more">Read more →</a>
                </div>
                <?php endforeach; ?>
                <?php if (count($posts) > 5): ?>
                    <a href="index.php?page=blog" class="btn btn-secondary">View All Posts →</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div>
            <div class="sidebar-card">
                <h3>📂 Categories</h3>
                <ul>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                        <li><a href="index.php?page=blog&cat=<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No categories yet</li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="sidebar-card">
                <h3>✏️ Join BlueBlog</h3>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <p style="color:#6b7280;font-size:0.9rem;margin-bottom:14px;">Create an account to write your own posts and join the conversation.</p>
                    <a href="index.php?page=login" class="btn btn-primary" style="width:100%;display:block;text-align:center;">Sign Up Free</a>
                <?php else: ?>
                    <p style="color:#6b7280;font-size:0.9rem;margin-bottom:14px;">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
                    <a href="index.php?page=new_post" class="btn btn-primary" style="width:100%;display:block;text-align:center;">Write a Post</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
