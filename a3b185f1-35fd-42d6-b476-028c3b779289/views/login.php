<?php require 'shared/header.php'; ?>
<div class="d-flex align-items-center bg-body-tertiary" style="background: radial-gradient(circle at 48.7% 44.3%, rgb(30, 144, 231) 0%, rgb(56, 113, 209) 22.9%, rgb(38, 76, 140) 76.7%, rgb(31, 63, 116) 100.2%);align-content: center;">
    <main class="form-signin w-100 m-auto" style="min-height: 100vh; display: flex; flex-direction: column; justify-content: center;">
        <form action="index.php?action=login" method="POST" style="width: 400px;margin: 0 auto;">
            <img class="mx-auto d-block" src="../images/Deltek-white.png" alt="Deltek" width="150">
            <h3 class="text-center text-white display-6 my-3">DPS Services Hub</h3>
            <?php if (isset($loginError)): ?>
                <div class="alert alert-danger text-center"><?php echo $loginError; ?></div>
            <?php endif; ?>
            <?php if (isset($infoMessage)): ?>
                <div class="alert alert-info text-center"><?php echo $infoMessage; ?></div>
            <?php endif; ?>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="username" placeholder="Username" 
                    value="<?php echo isset($_COOKIE['remember_username']) ? htmlspecialchars($_COOKIE['remember_username'], ENT_QUOTES) : ''; ?>" 
                    required>
                <label for="floatingInput">Username</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" type="password" name="password" placeholder="Password" required>
                <label for="floatingInput">Password</label>
            </div>
            <div class="checkbox mb-2 text-white">
                <label>
                    <input type="checkbox" name="remember_me" <?php echo isset($_COOKIE['remember_username']) ? 'checked' : ''; ?>> Remember Me
                </label>
            </div>
            <button type="submit" class="btn btn-outline-light w-100 py-2 my-3" style="border-radius: 50px;font-weight: 600;font-size: 20px;">Login</button>
            <p class="text-white text-center mt-auto mb-3">©2025 Deltek, Inc.</p>
        </form>
    </main>
</div>
<?php require 'shared/footer.php'; ?>
