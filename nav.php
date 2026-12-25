<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? htmlspecialchars($_SESSION['username']) : '';
$role = $isLoggedIn ? $_SESSION['role'] : '';

?>

<style>
    .we-portal-nav {
        background: #101d36;
        padding: 14px 3.5px;
        width: 100%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        position: relative;
        z-index: 1000;
    }

    .we-portal-nav .we-nav-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .we-portal-nav .we-brand {
        color: #ffffff;
        text-decoration: none;
        font-size: 23px;
        font-weight: 700;
        white-space: nowrap;
    }

    .we-portal-nav .we-brand span {
        color: #38bdf8;
    }

    .we-portal-nav .we-brand i {
        color: #38bdf8;
        margin-right: 8px;
    }

    .we-portal-nav .we-nav-content {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 15px;
        flex-wrap: wrap;
    }

    .we-portal-nav .we-user {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 7px 14px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
    }

    .we-portal-nav .we-avatar {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        color: white;
        border-radius: 50%;
        font-size: 18px;
    }

    .we-portal-nav .we-user-name {
        color: white;
        font-size: 14px;
        font-weight: 600;
        display: block;
    }

    .we-portal-nav .we-user-role {
        color: #38bdf8;
        font-size: 11px;
        display: block;
        text-transform: capitalize;
    }

    .we-portal-nav .we-link {
        color: #dbeafe;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        padding: 10px 14px;
        border-radius: 8px;
        transition: 0.3s;
        white-space: nowrap;
    }

    .we-portal-nav .we-link:hover {
        background: rgba(56, 189, 248, 0.12);
        color: #38bdf8;
    }

    .we-portal-nav .we-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        transition: 0.3s;
        white-space: nowrap;
    }

    .we-portal-nav .we-login {
        background: #2563eb;
        color: white;
    }

    .we-portal-nav .we-login:hover {
        background: #1d4ed8;
        color: white;
    }

    .we-portal-nav .we-register {
        background: #059669;
        color: white;
    }

    .we-portal-nav .we-register:hover {
        background: #047857;
        color: white;
    }

    .we-portal-nav .we-logout {
        background: #dc3545;
        color: white;
    }

    .we-portal-nav .we-logout:hover {
        background: #b91c1c;
        color: white;
    }

    @media (max-width: 576px) {
        .we-portal-nav .we-nav-container {
            flex-direction: column;
            align-items: stretch;
        }

        .we-portal-nav .we-brand {
            text-align: center;
            font-size: 21px;
        }

        .we-portal-nav .we-nav-content {
            justify-content: center;
            width: 100%;
            gap: 10px;
        }

        .we-portal-nav .we-user {
            width: 100%;
            justify-content: center;
        }

        .we-portal-nav .we-btn {
            flex: 1;
        }
    }
</style>

<nav class="we-portal-nav">
    <div class="container we-nav-container">

        <a href="nav.php" class="we-brand">
            <i class="bi bi-mortarboard-fill"></i>
            WE <span>Student</span> Portal
        </a>

        <div class="we-nav-content">

            <?php if ($isLoggedIn): ?>

                <div class="we-user">
                    <div class="we-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <span class="we-user-name">
                            <?php echo $username; ?>
                        </span>

                        <span class="we-user-role">
                            <?php echo htmlspecialchars($role); ?>
                        </span>
                    </div>
                </div>

                <?php if ($role === 'admin'): ?>

                    <a href="dashboard.php" class="we-link">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>

                <?php else: ?>

                    <a href="student.php" class="we-link">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>

                <?php endif; ?>

                <a href="logout.php" class="we-btn we-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>

            <?php else: ?>

                <a href="login.php" class="we-btn we-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login
                </a>

                <a href="Registration.php" class="we-btn we-register">
                    <i class="bi bi-person-plus"></i>
                    Registration
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>