<?php $pageTitle = 'Login / Sign Up'; ?>

<style>
.role-selector { display: flex; gap: 12px; margin-bottom: 20px; }
.role-btn {
    flex: 1; padding: 14px 10px; border-radius: 12px; border: 2px solid #dbeafe;
    background: #f8faff; cursor: pointer; text-align: center; transition: all 0.2s;
    font-family: inherit;
}
.role-btn:hover { border-color: #93c5fd; background: #eff6ff; }
.role-btn.selected { border-color: #2563eb; background: #dbeafe; }
.role-btn.selected.admin-btn { border-color: #7c3aed; background: #ede9fe; }
.role-icon { font-size: 1.8rem; display: block; margin-bottom: 6px; }
.role-label { font-weight: 700; font-size: 0.92rem; color: #1e3a8a; }
.role-btn.selected.admin-btn .role-label { color: #6d28d9; }
.role-desc { font-size: 0.76rem; color: #6b7280; margin-top: 2px; }

.admin-notice {
    background: #ede9fe; border: 1px solid #c4b5fd;
    border-radius: 10px; padding: 12px 14px;
    font-size: 0.85rem; color: #5b21b6; margin-bottom: 16px;
    display: none;
}
</style>

<div class="auth-wrap">
    <div class="auth-card">
        <h2>🔵 BlueBlog</h2>

        <!-- Main tab: Login / Sign Up -->
        <div class="auth-tabs">
            <div class="auth-tab <?php echo (!isset($_GET['tab']) || $_GET['tab'] === 'login') ? 'active' : ''; ?>"
                 onclick="switchTab('login')">Login</div>
            <div class="auth-tab <?php echo (isset($_GET['tab']) && $_GET['tab'] === 'signup') ? 'active' : ''; ?>"
                 onclick="switchTab('signup')">Sign Up</div>
        </div>

        <!-- ===== LOGIN FORM ===== -->
        <div id="tab-login" style="display: <?php echo (!isset($_GET['tab']) || $_GET['tab'] === 'login') ? 'block' : 'none'; ?>">

            <?php if (!empty($loginError)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($loginError); ?></div>
            <?php endif; ?>
            <?php if (!empty($loginSuccess)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($loginSuccess); ?></div>
            <?php endif; ?>

            <!-- Role selector -->
            <p style="font-weight:600;color:#1e3a8a;font-size:0.9rem;margin-bottom:10px;">Login as:</p>
            <div class="role-selector">
                <button type="button" class="role-btn selected" id="login-role-user" onclick="selectLoginRole('user')">
                    <span class="role-icon">✍️</span>
                    <span class="role-label">Author</span>
                    <span class="role-desc">Read & write posts</span>
                </button>
                <button type="button" class="role-btn admin-btn" id="login-role-admin" onclick="selectLoginRole('admin')">
                    <span class="role-icon">🛡️</span>
                    <span class="role-label">Admin</span>
                    <span class="role-desc">Manage the blog</span>
                </button>
            </div>

            <div class="admin-notice" id="login-admin-notice">
                🔒 Admin credentials required. Only authorised administrators can log in here.
            </div>

            <form method="post" action="index.php?page=login">
                <input type="hidden" name="login_role" id="login_role_input" value="user">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="login_username" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="login_password" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="do_login" class="btn btn-primary" style="width:100%" id="login-btn">
                    Login as Author
                </button>
            </form>
            <p style="text-align:center;margin-top:16px;font-size:0.9rem;color:#6b7280;">
                Don't have an account? <a href="#" onclick="switchTab('signup')">Sign up free</a>
            </p>
        </div>

        <!-- ===== SIGNUP FORM ===== -->
        <div id="tab-signup" style="display: <?php echo (isset($_GET['tab']) && $_GET['tab'] === 'signup') ? 'block' : 'none'; ?>">

            <?php if (!empty($signupError)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($signupError); ?></div>
            <?php endif; ?>
            <?php if (!empty($signupSuccess)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($signupSuccess); ?></div>
            <?php endif; ?>

            <!-- Role selector for signup -->
            <p style="font-weight:600;color:#1e3a8a;font-size:0.9rem;margin-bottom:10px;">Register as:</p>
            <div class="role-selector">
                <button type="button" class="role-btn selected" id="signup-role-user" onclick="selectSignupRole('user')">
                    <span class="role-icon">✍️</span>
                    <span class="role-label">Author</span>
                    <span class="role-desc">Write & share posts</span>
                </button>
                <button type="button" class="role-btn admin-btn" id="signup-role-admin" onclick="selectSignupRole('admin')">
                    <span class="role-icon">🛡️</span>
                    <span class="role-label">Admin</span>
                    <span class="role-desc">Requires admin key</span>
                </button>
            </div>

            <div class="admin-notice" id="signup-admin-notice">
                🔑 Admin registration requires a secret admin key. Contact your system administrator.
            </div>

            <form method="post" action="index.php?page=login&tab=signup">
                <input type="hidden" name="signup_role" id="signup_role_input" value="user">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="signup_username" id="signup_username" placeholder="Choose a username" required autocomplete="off">
                    <span id="username_check" style="display:block;margin-top:4px;"></span>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="signup_email" placeholder="Your email address" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="signup_password" placeholder="Create a password (min 6 chars)" required minlength="6">
                </div>
                <!-- Admin key field (hidden by default) -->
                <div class="form-group" id="admin-key-group" style="display:none;">
                    <label>Admin Secret Key</label>
                    <input type="password" name="signup_admin_key" id="signup_admin_key" placeholder="Enter the admin secret key">
                </div>
                <button type="submit" name="do_signup" class="btn btn-primary" style="width:100%" id="signup-btn">
                    Create Author Account
                </button>
            </form>
            <p style="text-align:center;margin-top:16px;font-size:0.9rem;color:#6b7280;">
                Already have an account? <a href="#" onclick="switchTab('login')">Login</a>
            </p>
        </div>
    </div>
</div>

<script>
// ---- Tab switching ----
function switchTab(tab) {
    document.getElementById('tab-login').style.display  = (tab === 'login')  ? 'block' : 'none';
    document.getElementById('tab-signup').style.display = (tab === 'signup') ? 'block' : 'none';
    document.querySelectorAll('.auth-tab').forEach(function(el, i) {
        el.classList.toggle('active', (i === 0 && tab === 'login') || (i === 1 && tab === 'signup'));
    });
}

// ---- Login role selector ----
function selectLoginRole(role) {
    document.getElementById('login_role_input').value = role;
    document.getElementById('login-role-user').classList.toggle('selected', role === 'user');
    document.getElementById('login-role-admin').classList.toggle('selected', role === 'admin');
    document.getElementById('login-admin-notice').style.display = (role === 'admin') ? 'block' : 'none';
    document.getElementById('login-btn').textContent = (role === 'admin') ? 'Login as Admin' : 'Login as Author';
    document.getElementById('login-btn').style.background = (role === 'admin') ? '#7c3aed' : '';
}

// ---- Signup role selector ----
function selectSignupRole(role) {
    document.getElementById('signup_role_input').value = role;
    document.getElementById('signup-role-user').classList.toggle('selected', role === 'user');
    document.getElementById('signup-role-admin').classList.toggle('selected', role === 'admin');
    document.getElementById('signup-admin-notice').style.display = (role === 'admin') ? 'block' : 'none';
    document.getElementById('admin-key-group').style.display     = (role === 'admin') ? 'block' : 'none';
    document.getElementById('signup-btn').textContent = (role === 'admin') ? 'Create Admin Account' : 'Create Author Account';
    document.getElementById('signup-btn').style.background = (role === 'admin') ? '#7c3aed' : '';
    // toggle required on admin key
    document.getElementById('signup_admin_key').required = (role === 'admin');
}

// ---- AJAX username check ----
(function() {
    var input = document.getElementById('signup_username');
    var span  = document.getElementById('username_check');
    if (!input) return;
    var timer;
    input.addEventListener('input', function() {
        clearTimeout(timer);
        span.textContent = '';
        var val = input.value.trim();
        if (val.length === 0) return;
        timer = setTimeout(function() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'index.php?page=check_username&username=' + encodeURIComponent(val), true);
            xhr.onload = function() {
                if (xhr.responseText === 'taken') {
                    span.textContent = '✗ Username already taken';
                    span.className = 'username-taken';
                } else {
                    span.textContent = '✓ Username available';
                    span.className = 'username-ok';
                }
            };
            xhr.send();
        }, 350);
    });
})();
</script>
