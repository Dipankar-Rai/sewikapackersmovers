<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1>Payment</h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li>Payment</li>
    </ul>
  </div>
</section>
<div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4 pb-4 border-b border-light border-bottom">
        <div>
            <span class="badge rounded-pill bg-red-soft text-red fw-bold px-3 py-2 text-uppercase badge-custom">Secure Payment Gateway</span>
            <h1 class="h2 fw-extrabold text-dark mt-2 mb-0 fw-bold">Payment <span class="text-cyan">Information</span></h1>
            <p class="text-muted mb-0 mt-1">Complete your transaction safely using our verified business details.</p>
        </div>
        </div>
    <div class="bg-cyan-soft border-start border-4 border-success rounded-3 p-4 mb-5 shadow-sm">
        <div class="d-flex gap-3 align-items-start">
            <div class="bg-success text-white p-2 rounded-3 shadow-sm">
                <i class="fa-solid fa-shield-heart fs-4"></i>
            </div>
            <div>
                <h3 class="h5 fw-bold text-dark d-flex flex-wrap align-items-center gap-2 mb-1">
                    Pay After Completion
                    <span class="badge bg-success text-white text-uppercase" style="font-size: 0.65rem;">Customer First</span>
                </h3>
                <p class="text-secondary mb-0 leading-relaxed">Please pay <strong>only after your move is fully completed</strong> and you are satisfied with the delivery. Your satisfaction is our absolute priority.</p>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-5">
                <div class="col-lg-6">
            <div class="bg-white rounded-4 p-3 h-100 shadow-sm border border-light d-flex align-items-center justify-content-center">
                <div class="w-100 text-center">
                <?php if ($bankQr): ?>
                    <img src="<?= base_url('assets/images/payment/' . $bankQr) ?>"
                         alt="<?= $company3 ?> UPI QR code"
                         class="img-fluid rounded-3 shadow-sm border"
                         style="max-height: 520px; object-fit: contain;">
                <?php else: ?>
                    <?php /* No QR is shown until a genuine one exists. An out-of-date
                             QR would quietly collect payments for the wrong account. */ ?>
                    <div class="p-5">
                        <div class="bg-cyan-soft text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:72px;height:72px;">
                            <i class="fa-solid fa-qrcode fs-2"></i>
                        </div>
                        <h3 class="h5 fw-bold text-dark">Request a payment QR</h3>
                        <p class="text-muted mb-4">
                            Message us on WhatsApp and we will send a QR code for your booking,
                            along with the invoice reference to quote against it.
                        </p>
                        <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener"
                           class="btn btn-success">
                            <i class="fab fa-whatsapp me-2"></i> Request on WhatsApp
                        </a>
                    </div>
                <?php endif ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="bg-white rounded-4 p-4 p-md-5 h-100 shadow-sm border border-light d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-cyan-soft p-2.5 rounded-3 text-dark">
                            <i class="fa-solid fa-building-columns fs-5"></i>
                        </div>
                        <h2 class="h5 fw-bold text-dark mb-0">Direct Bank Transfer Details</h2>
                    </div>
                    <div class="border rounded-3 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light bg-opacity-50">
                            <span class="text-muted small fw-bold text-uppercase">Beneficiary Name</span>
                            <span class="fw-bold text-dark text-end"><?= $bankAccountName ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light bg-opacity-50">
                            <span class="text-muted small fw-bold text-uppercase">Bank Name</span>
                            <span class="fw-bold text-dark"><?= $bankName ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                            <span class="text-muted small fw-bold text-uppercase">Account Type</span>
                            <span class="badge bg-cyan-soft text-dark fw-bold border border-info"><?= $bankAccountType ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-cyan-soft">
                            <span class="text-dark small fw-bold text-uppercase">Account A/C</span>
                            <span class="fw-bold text-dark font-monospace fs-5"><?= $bankAccount ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-cyan-soft">
                            <span class="text-dark small fw-bold text-uppercase">Bank IFSC</span>
                            <span class="fw-bold text-dark font-monospace fs-5"><?= $bankIfsc ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 bg-red-soft">
                            <span class="text-red small fw-bold text-uppercase">Merchant UPI ID</span>
                            <span class="fw-bold text-dark text-break ps-2"><?= $bankUpi ?></span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-red-soft rounded-3 border border-danger-subtle">
                    <div class="d-flex gap-2.5">
                        <span class="text-red mt-0.5"><i class="fa-solid fa-circle-exclamation"></i></span>
                        <p class="small text-dark mb-0 leading-relaxed ms-3"><strong>Important:</strong> After successful payment, please send the transaction screenshot on WhatsApp to <a href="<?= $whatsapphtml ?>" target="_blank" class="text-red fw-bold text-decoration-underline"><?= $phone?></a> for verification.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5">
        <div class="text-center max-w-2xl mx-auto mb-4 pb-2">
            <span class="badge bg-cyan-soft text-dark px-3 py-1.5 rounded-pill text-uppercase font-weight-bold" style="font-size: 0.75rem;">Payment Channels</span>
            <h3 class="h3 fw-bold text-dark mt-2">Accepted Payment Modes</h3>
            <p class="text-muted small text-center">We support all major secure payment methods for a smooth moving experience.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 col-sm-6">
                <div class="mode-card p-4 h-100 border rounded-4 bg-white position-relative">
                    <div class="bg-cyan-soft text-red rounded-circle d-flex align-items-center justify-content-center mb-3 mode-icon-circle"><i class="fa-solid fa-mobile-screen fs-5"></i></div>
                    <h5 class="fw-bold text-dark h6">UPI Payments</h5>
                    <p class="text-muted small mb-0">Pay quickly using any UPI app like Google Pay, PhonePe, or Paytm.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="mode-card p-4 h-100 border rounded-4 bg-white position-relative">
                    <div class="bg-cyan-soft text-red rounded-circle d-flex align-items-center justify-content-center mb-3 mode-icon-circle"><i class="fa-solid fa-credit-card fs-5"></i></div>
                    <h5 class="fw-bold text-dark h6">Credit & Debit Cards</h5>
                    <p class="text-muted small mb-0">Make secure payments using your debit or credit card instantly.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="mode-card p-4 h-100 border rounded-4 bg-white position-relative">
                    <div class="bg-cyan-soft text-red rounded-circle d-flex align-items-center justify-content-center mb-3 mode-icon-circle"><i class="fa-solid fa-landmark fs-5"></i></div>
                    <h5 class="fw-bold text-dark h6">Net Banking</h5>
                    <p class="text-muted small mb-0">Transfer funds safely through your bank’s online net banking service.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="mode-card p-4 h-100 border rounded-4 bg-white position-relative">
                    <div class="bg-cyan-soft text-red rounded-circle d-flex align-items-center justify-content-center mb-3 mode-icon-circle"><i class="fa-solid fa-wallet fs-5"></i></div>
                    <h5 class="fw-bold text-dark h6">Cash Payment</h5>
                    <p class="text-muted small mb-0">Cash payment can be made easily directly to our crew leader after the service is completed.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="mode-card p-4 h-100 border rounded-4 bg-white position-relative">
                    <div class="bg-cyan-soft text-red rounded-circle d-flex align-items-center justify-content-center mb-3 mode-icon-circle"><i class="fa-brands fa-google-pay fs-4"></i></div>
                    <h5 class="fw-bold text-dark h6">Digital Wallets</h5>
                    <p class="text-muted small mb-0">Use your preferred digital wallet for fast and convenient payments.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="mode-card p-4 h-100 border rounded-4 bg-white position-relative">
                    <div class="bg-cyan-soft text-red rounded-circle d-flex align-items-center justify-content-center mb-3 mode-icon-circle"><i class="fa-solid fa-sync-alt fs-5"></i></div>
                    <h5 class="fw-bold text-dark h6">Direct Transfer</h5>
                    <p class="text-muted small mb-0">Send money directly via real-time NEFT, RTGS, or IMPS bank transfer.</p>
                </div>
            </div>
        </div>
    </div>
</div>