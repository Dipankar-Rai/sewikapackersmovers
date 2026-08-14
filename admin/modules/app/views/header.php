<?php
/**
 * Admin shell — top bar.
 *
 * Brand: the Sewika lockup from assets/images/brand, the same artwork the
 * public site uses, so the panel and the site read as one product.
 */
$admin_name = $this->session->userdata('name');
$admin_initials = strtoupper(mb_substr(trim((string) $admin_name), 0, 1));
if ($admin_initials === '') {
    $admin_initials = 'S';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sewika Admin<?= $admin_name ? ' — ' . $admin_name : '' ?></title>

    <link rel="icon" type="image/png" href="<?= base_url('assets/images/brand/sewika-icon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/images/brand/sewika-icon.png') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Legacy theme (bootstrap 3, hoe, font-awesome, summernote) -->
    <link href="<?= base_url('assets') ?>/admin/css/main.css" rel="stylesheet">
    <!-- Sewika brand layer. Loads last so it wins. -->
    <link href="<?= base_url('assets') ?>/admin/css/sewika-admin.css?v=<?= @filemtime(FCPATH . 'assets/admin/css/sewika-admin.css') ?: 1 ?>" rel="stylesheet">
</head>

<body ng-app="groveusCms" hoe-navigation-type="vertical" hoe-nav-placement="left" theme-layout="wide-layout" class="view-animate-container">
    <div id="hoeapp-wrapper" class="hoe-hide-lpanel" hoe-device-type="desktop" class="view-animate">
        <header id="hoe-header" hoe-lpanel-effect="default">

            <div class="hoe-left-header">
                <a href="#/home" aria-label="Sewika Packers and Movers — dashboard">
                    <img id="logo1a" class="sa-brand-logo"
                         src="<?= base_url('assets/images/brand/sewika-logo-alpha.png') ?>"
                         alt="Sewika Packers and Movers">
                    <img class="sa-brand-mark"
                         src="<?= base_url('assets/images/brand/sewika-icon.png') ?>"
                         alt="Sewika">
                </a>
            </div>

            <div class="hoe-right-header" hoe-position-type="relative">
            <?php if ($this->session->userdata('username')): ?>
                <?php /* One real button, wired in footer.php. The theme shipped two
                         overlapping pseudo-element toggles; both had a zero-height
                         hit area and one of them sat on top of the logo. */ ?>
                <button type="button" id="sidebtn" class="sa-rail-toggle"
                        aria-label="Toggle navigation" aria-expanded="true">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="right-navbar">

                    <li>
                        <a href="<?= base_url() ?>" target="_blank" rel="noopener"
                           class="sa-icon-btn" title="Open the live website">
                            <i class="fa fa-external-link"></i>
                            <span class="hidden-xs hidden-sm">View site</span>
                        </a>
                    </li>

                    <li>
                        <button type="button" onclick="window.location.reload();"
                                class="sa-icon-btn" title="Refresh data">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </li>

                    <li class="dropdown hoe-rheader-submenu hoe-header-profile">
                        <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"
                           aria-haspopup="true" aria-expanded="false">
                            <span class="sa-avatar"><?= html_escape($admin_initials) ?></span>
                            <span class="sa-user-meta">
                                <span class="sa-user-name"><?= html_escape($admin_name ?: 'Administrator') ?></span>
                                <span class="sa-user-role">Administrator</span>
                            </span>
                            <i class="fa fa-angle-down"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li class="sa-menu-head">Signed in as <?= html_escape($this->session->userdata('username')) ?></li>
                            <li><a href="#/home"><i class="fa fa-dashboard"></i>Dashboard</a></li>
                            <li><a href="#/logs"><i class="fa fa-history"></i>Activity logs</a></li>
                            <li><a href="#/change_password"><i class="fa fa-lock"></i>Change password</a></li>
                            <li class="divider"></li>
                            <li class="sa-menu-danger"><a href="<?= site_url() ?>/login/logout"><i class="fa fa-power-off"></i>Log out</a></li>
                        </ul>
                    </li>

                </ul>
            <?php endif ?>
            </div>
        </header>
