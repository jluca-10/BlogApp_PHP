<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin    = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$username   = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '';

// Determine base path (works both from root and subdirs)
$base = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | BlueBlog' : 'BlueBlog'; ?></title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>

<header>
    <div class="header-inner">
        <a href="<?php echo $base; ?>index.php" class="logo">Blue<span>Blog</span></a>
        <nav>
            <a href="<?php echo $base; ?>index.php">Home</a>
            <a href="<?php echo $base; ?>index.php?page=blog">Blog</a>
            <?php if ($isLoggedIn): ?>
                <a href="<?php echo $base; ?>index.php?page=new_post">+ New Post</a>
                <a href="<?php echo $base; ?>index.php?page=my_posts">My Posts</a>
                <?php if ($isAdmin): ?>
                    <a href="<?php echo $base; ?>index.php?page=admin">Admin Panel</a>
                <?php endif; ?>
                <a href="<?php echo $base; ?>index.php?page=logout" class="btn-nav">Logout (<?php echo $username; ?>)</a>
            <?php else: ?>
                <a href="<?php echo $base; ?>index.php?page=login" class="btn-nav">Login / Sign Up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
