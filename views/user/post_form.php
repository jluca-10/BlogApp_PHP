<?php $pageTitle = isset($editPost) ? 'Edit Post' : 'New Post'; ?>

<div class="page-wrap" style="max-width:760px;">
    <h1 class="page-title"><?php echo isset($editPost) ? '✏️ Edit Post' : '📝 Write a New Post'; ?></h1>
    <p class="page-subtitle"><?php echo isset($editPost) ? 'Update your post below.' : 'Share your thoughts with the world.'; ?></p>

    <?php if (!empty($postError)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($postError); ?></div>
    <?php endif; ?>
    <?php if (!empty($postSuccess)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($postSuccess); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="post" action="index.php?page=<?php echo isset($editPost) ? 'edit_post&id='.$editPost['id'] : 'new_post'; ?>">
            <div class="form-group">
                <label>Post Title</label>
                <input type="text" name="title" placeholder="Enter a compelling title..." required
                    value="<?php echo isset($editPost) ? htmlspecialchars($editPost['title']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id">
                    <option value="">-- No Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php echo (isset($editPost) && $editPost['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" placeholder="Write your post content here..." rows="10" required><?php echo isset($editPost) ? htmlspecialchars($editPost['content']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="published" <?php echo (isset($editPost) && $editPost['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                    <option value="draft"     <?php echo (isset($editPost) && $editPost['status'] === 'draft')     ? 'selected' : ''; ?>>Draft</option>
                </select>
            </div>
            <div style="display:flex;gap:12px;align-items:center;">
                <button type="submit" name="<?php echo isset($editPost) ? 'do_edit' : 'do_create'; ?>" class="btn btn-primary">
                    <?php echo isset($editPost) ? '💾 Save Changes' : '🚀 Publish Post'; ?>
                </button>
                <a href="index.php?page=my_posts" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
