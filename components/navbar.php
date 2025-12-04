<nav class="navbar navbar-light bg-white border-bottom shadow-sm py-2">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <span class="navbar-text fw-semibold text-dark">
            Welcome <?= htmlspecialchars($user) ?>
        </span>
        <form method="post" action="logout.php" class="m-0">
            <button class="btn btn-sm btn-outline-danger px-3">
                Logout
            </button>
        </form>

    </div>
</nav>
