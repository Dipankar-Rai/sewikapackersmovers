<?php
/**
 * Admin sign-in.
 *
 * Split layout: the brand panel carries the Sewika lockup and the reason the
 * panel exists; the right column is a single-column form with one obvious
 * commit action. Form field names (`user`, `pass`) and the POST target are
 * unchanged, so Login::check() is untouched.
 */
$error = validation_errors();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in — Sewika Packers and Movers Admin</title>

    <link rel="icon" type="image/png" href="<?= base_url('assets/images/brand/sewika-icon.png') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="<?= base_url('assets/admin/css/main.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/admin/css/sewika-admin.css') ?>?v=<?= @filemtime(FCPATH . 'assets/admin/css/sewika-admin.css') ?: 1 ?>" rel="stylesheet">
</head>
<body class="sa-login-body">

<main class="sa-login">

    <section class="sa-login-brand">
        <div class="sa-login-logo">
            <?php /* Reverse lockup: navy ink lifted to white, orange kept. */ ?>
            <img src="<?= base_url('assets/images/brand/sewika-logo-reverse.png') ?>"
                 alt="Sewika Packers and Movers">
        </div>

        <div class="sa-login-pitch">
            <h1>Run the move,<br>not the paperwork.</h1>
            <p>
                Bookings, enquiries, shipment tracking and everything that goes on
                the website — managed from one place.
            </p>

            <ul class="sa-login-points">
                <li><i class="fa fa-calendar-check-o"></i> Bookings and enquiries as they arrive</li>
                <li><i class="fa fa-truck"></i> Shipment orders and live tracking updates</li>
                <li><i class="fa fa-newspaper-o"></i> Blog, offers, reviews and gallery</li>
            </ul>
        </div>

        <p class="sa-login-foot">
            &copy; <?= date('Y') ?> Sewika Packers and Movers. Authorised access only.
        </p>
    </section>

    <section class="sa-login-panel">
        <div class="sa-login-form">

            <div class="sa-login-mark">
                <img src="<?= base_url('assets/images/brand/sewika-logo-alpha.png') ?>"
                     alt="Sewika Packers and Movers">
            </div>

            <h2>Sign in</h2>
            <p class="sa-login-sub">Enter your administrator credentials to continue.</p>

            <?php if (isset($msg)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa fa-exclamation-circle"></i> <?= html_escape($msg) ?>
                </div>
            <?php elseif ($error): ?>
                <div class="alert alert-warning" role="alert"><?= $error ?></div>
            <?php endif ?>

            <form action="<?= site_url('login/check') ?>" method="post" autocomplete="off">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input class="form-control" name="user" id="username" type="text"
                           value="<?= set_value('username') ?>"
                           placeholder="Your username" autofocus required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="sa-field-wrap">
                        <input class="form-control" name="pass" id="password" type="password"
                               placeholder="Your password" required>
                        <button type="button" class="sa-reveal" id="revealBtn"
                                aria-label="Show password" aria-pressed="false">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-info btn-block" id="myButton">
                    <i class="fa fa-sign-in"></i> Sign in
                </button>
            </form>

            <p class="sa-login-note">
                Trouble signing in? Contact your site administrator.
            </p>
        </div>
    </section>
</main>

<script>
(function () {
    var form   = document.querySelector('.sa-login-form form'),
        button = document.getElementById('myButton'),
        reveal = document.getElementById('revealBtn'),
        pass   = document.getElementById('password');

    /* Feedback on submit, but only once the browser accepts the form — the
       old version relabelled the button on click even when required fields
       were empty, leaving it stuck on "Verifying...". */
    if (form && button) {
        form.addEventListener('submit', function () {
            button.disabled = true;
            button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Verifying…';
        });
    }

    if (reveal && pass) {
        reveal.addEventListener('click', function () {
            var shown = pass.type === 'text';
            pass.type = shown ? 'password' : 'text';
            reveal.setAttribute('aria-pressed', shown ? 'false' : 'true');
            reveal.setAttribute('aria-label', shown ? 'Show password' : 'Hide password');
            reveal.firstElementChild.className = shown ? 'fa fa-eye' : 'fa fa-eye-slash';
            pass.focus();
        });
    }
})();
</script>
</body>
</html>
