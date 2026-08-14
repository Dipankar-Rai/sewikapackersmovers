<?php
/**
 * Dashboard.
 *
 * Ordered by what someone opening the panel needs: today's numbers, then the
 * enquiries waiting on them, then the shortcuts to the jobs they came to do.
 * The old grid repeated "Branches" twice and bound {{branches}}, which the
 * controller never returned.
 */
?>
<div class="sa-page-head">
    <div>
        <ol class="breadcrumb">
            <li><a href="#/home">Admin</a></li>
            <li class="active">Dashboard</li>
        </ol>
        <h1 class="sa-page-title">Good to see you<?= $this->session->userdata('name') ? ', ' . html_escape($this->session->userdata('name')) : '' ?></h1>
        <p class="sa-page-sub">Here is what has come in across the site.</p>
    </div>
    <div class="sa-page-actions">
        <a href="#/booking" class="btn btn-info"><i class="fa fa-calendar-check-o"></i> Review bookings</a>
        <a href="<?= base_url() ?>" target="_blank" rel="noopener" class="btn btn-default">
            <i class="fa fa-external-link"></i> View site
        </a>
    </div>
</div>

<!-- Headline numbers ---------------------------------------------------- -->
<div class="sa-stat-grid">

    <a class="sa-stat" href="#/booking">
        <div class="sa-stat-top">
            <span class="sa-stat-icon sa-stat-icon--accent"><i class="fa fa-calendar-check-o"></i></span>
            <span class="sa-badge sa-badge--accent" ng-if="bookings_week > 0">
                +{{bookings_week}} this week
            </span>
        </div>
        <span class="sa-stat-label">Bookings</span>
        <span class="sa-stat-value">{{bookings || 0}}</span>
        <span class="sa-stat-link">Open bookings <i class="fa fa-arrow-right"></i></span>
    </a>

    <a class="sa-stat" href="#/contact">
        <div class="sa-stat-top">
            <span class="sa-stat-icon sa-stat-icon--info"><i class="fa fa-envelope-o"></i></span>
            <span class="sa-badge sa-badge--info" ng-if="contact_week > 0">
                +{{contact_week}} this week
            </span>
        </div>
        <span class="sa-stat-label">Contact enquiries</span>
        <span class="sa-stat-value">{{contact || 0}}</span>
        <span class="sa-stat-link">Open enquiries <i class="fa fa-arrow-right"></i></span>
    </a>

    <a class="sa-stat" href="#/ship_main">
        <div class="sa-stat-top">
            <span class="sa-stat-icon sa-stat-icon--success"><i class="fa fa-truck"></i></span>
        </div>
        <span class="sa-stat-label">Shipment orders</span>
        <span class="sa-stat-value">{{ship_main || 0}}</span>
        <span class="sa-stat-link">Open orders <i class="fa fa-arrow-right"></i></span>
    </a>

    <a class="sa-stat" href="#/newsletter">
        <div class="sa-stat-top">
            <span class="sa-stat-icon"><i class="fa fa-paper-plane-o"></i></span>
        </div>
        <span class="sa-stat-label">Newsletter subscribers</span>
        <span class="sa-stat-value">{{newsletter || 0}}</span>
        <span class="sa-stat-link">Open list <i class="fa fa-arrow-right"></i></span>
    </a>

</div>

<div class="row">

    <!-- Recent enquiries ------------------------------------------------- -->
    <div class="col-md-8">
        <div class="sa-card">
            <div class="sa-card-head">
                <div>
                    <h3 class="sa-card-title">Latest enquiries</h3>
                    <p class="sa-card-sub">Bookings and contact forms, newest first</p>
                </div>
                <a href="#/booking" class="btn btn-default btn-sm">View all</a>
            </div>

            <div class="table-data" ng-if="recent.length">
                <table class="table table-hover">
                    <thead>
                        <tr class="active">
                            <th>Name</th>
                            <th>Type</th>
                            <th>Detail</th>
                            <th>Phone</th>
                            <th class="sa-cell-nowrap">Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="r in recent">
                            <td>{{r.name || '—'}}</td>
                            <td>
                                <span class="sa-badge sa-badge--dot"
                                      ng-class="r.kind === 'booking' ? 'sa-badge--accent' : 'sa-badge--info'">
                                    {{r.type}}
                                </span>
                            </td>
                            <td><span class="sa-cell-clamp">{{r.detail || '—'}}</span></td>
                            <td class="sa-cell-nowrap">{{r.phone || '—'}}</td>
                            <td class="sa-cell-nowrap sa-muted">{{r.timestamp}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="sa-empty" ng-if="!recent.length">
                <i class="fa fa-inbox"></i>
                <h4>Nothing new yet</h4>
                <p>Bookings and contact enquiries from the website will land here.</p>
            </div>
        </div>
    </div>

    <!-- Quick actions + content at a glance ------------------------------ -->
    <div class="col-md-4">

        <div class="sa-card">
            <div class="sa-card-head">
                <h3 class="sa-card-title">Quick actions</h3>
            </div>
            <div class="sa-card-body">
                <div class="sa-action-grid" style="grid-template-columns: 1fr;">
                    <a class="sa-action" href="#/blog"><i class="fa fa-newspaper-o"></i> Write a blog post</a>
                    <a class="sa-action" href="#/offers"><i class="fa fa-tags"></i> Publish an offer</a>
                    <a class="sa-action" href="#/ship_tracking"><i class="fa fa-location-arrow"></i> Update tracking</a>
                    <a class="sa-action" href="#/gallery"><i class="fa fa-picture-o"></i> Upload photos</a>
                </div>
            </div>
        </div>

        <div class="sa-card">
            <div class="sa-card-head">
                <h3 class="sa-card-title">Content on the site</h3>
            </div>
            <div class="sa-card-body">
                <table class="table sa-mb-0">
                    <tbody>
                        <tr><td>Blog posts</td><td class="sa-cell-num">{{blog || 0}}</td></tr>
                        <tr><td>Reviews</td><td class="sa-cell-num">{{reviews || 0}}</td></tr>
                        <tr><td>Offers</td><td class="sa-cell-num">{{offers || 0}}</td></tr>
                        <tr><td>Gallery images</td><td class="sa-cell-num">{{gallery || 0}}</td></tr>
                        <tr><td>City pages</td><td class="sa-cell-num">{{city || 0}}</td></tr>
                        <tr><td>Branches</td><td class="sa-cell-num">{{branches || 0}}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
