<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Visitor QR Codes (No Login Required)</h4>
                <p class="text-muted fs-12 mb-0">Display or print these QR codes so incoming third-party visitors can scan and submit their own details without logging in.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo base_url().'officevisits'; ?>" class="btn btn-outline-primary btn-sm">
                    <i class="ri-list-check-2 me-1"></i>View Office Visitors
                </a>
                <a href="<?php echo base_url().'branches'; ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="ri-building-4-line me-1"></i>Manage Branches
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Standalone Walk-In / General Visitor QR Card (Always Ready) -->
            <div class="col-lg-5 col-md-6">
                <div class="card custom-card h-100 border-primary">
                    <div class="card-header bg-primary-transparent justify-content-between">
                        <div class="card-title text-primary fw-bold mb-0">
                            <i class="ri-qr-code-line me-1"></i>General Walk-In Visitor QR
                        </div>
                        <span class="badge bg-primary text-white">No Login</span>
                    </div>
                    <div class="card-body text-center">
                        <p class="text-muted fs-12 mb-3">
                            Ready to scan immediately. Third-party visitors fill Name, Company, Designation, ISD &amp; Mobile, Whom to Meet, and Purpose.
                        </p>
                        <div class="d-inline-block p-3 bg-white border rounded-3 shadow-sm mb-3 ds-inline-qr" data-url="<?php echo base_url().'branchvisitor'; ?>"></div>
                        <div class="input-group input-group-sm mb-3">
                            <input type="text" class="form-control ds-qr-url-field" value="<?php echo base_url().'branchvisitor'; ?>" readonly>
                            <button type="button" class="btn btn-outline-primary ds-copy-qr-url">Copy Link</button>
                        </div>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="<?php echo base_url().'branchvisitor'; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">
                                <i class="ri-external-link-line me-1"></i>Open Form
                            </a>
                            <button type="button" class="btn btn-primary btn-sm ds-print-inline-qr" data-title="Visitor Check-In" data-sub="Scan this QR code with your phone camera to submit visitor details (No Login Required)" data-url="<?php echo base_url().'branchvisitor'; ?>">
                                <i class="ri-printer-line me-1"></i>Print QR Poster
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branch-Specific Visitor QR Cards -->
            <div class="col-lg-7 col-md-6">
                <div class="card custom-card h-100">
                    <div class="card-header justify-content-between">
                        <div class="card-title fw-bold mb-0">
                            <i class="ri-building-2-line text-info me-1"></i>Branch-Specific Visitor QRs
                        </div>
                        <a href="<?php echo base_url().'branches'; ?>" class="btn btn-sm btn-outline-info py-0 px-2">Add / Edit Branches</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($data['branches'])): ?>
                            <div class="text-center py-4 text-muted">
                                <i class="ri-building-4-line fs-1 d-block mb-2 opacity-50"></i>
                                <p class="mb-2">No specific branches added yet. The <strong>General Walk-In Visitor QR</strong> on the left works immediately for all visitors!</p>
                                <a href="<?php echo base_url().'branches'; ?>" class="btn btn-sm btn-primary">Add Branch (Optional)</a>
                            </div>
                        <?php else: ?>
                            <div class="row g-3">
                                <?php foreach ($data['branches'] as $br): $bUrl = base_url().'branchvisitor/'.(int)$br['b_id']; ?>
                                    <div class="col-sm-6">
                                        <div class="border rounded-3 p-3 text-center bg-light h-100 d-flex flex-column justify-content-between">
                                            <div>
                                                <div class="fw-bold fs-14 mb-1"><?php echo esc($br['b_name']); ?></div>
                                                <div class="text-muted fs-11 mb-2"><?php echo esc($br['b_city'] ?: 'Branch Office'); ?></div>
                                                <div class="d-inline-block p-2 bg-white border rounded mb-2 ds-inline-qr" data-url="<?php echo esc($bUrl); ?>"></div>
                                            </div>
                                            <div class="d-flex justify-content-center gap-1 flex-wrap mt-2">
                                                <a href="<?php echo esc($bUrl); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm py-0 px-2">Open</a>
                                                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 ds-open-branch-qr-btn"
                                                    data-bid="<?php echo (int)$br['b_id']; ?>"
                                                    data-bname="<?php echo esc($br['b_name']); ?>"
                                                    data-bcity="<?php echo esc($br['b_city']); ?>">Poster / Copy</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ds-inline-qr').forEach(function (box) {
        var url = box.getAttribute('data-url') || '';
        if (typeof window.qrcode === 'function' && url) {
            var qr = window.qrcode(0, 'M');
            qr.addData(url);
            qr.make();
            box.innerHTML = qr.createSvgTag(4, 6);
        }
    });
    document.querySelectorAll('.ds-copy-qr-url').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var inp = btn.parentElement.querySelector('.ds-qr-url-field');
            if (inp && navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(inp.value);
                btn.textContent = 'Copied!';
                setTimeout(function () { btn.textContent = 'Copy Link'; }, 1500);
            }
        });
    });
    document.querySelectorAll('.ds-print-inline-qr').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var title = btn.getAttribute('data-title') || 'Visitor QR';
            var sub = btn.getAttribute('data-sub') || '';
            var url = btn.getAttribute('data-url') || '';
            var card = btn.closest('.card-body');
            var svg = card ? (card.querySelector('.ds-inline-qr') || {}).innerHTML : '';
            var win = window.open('', '_blank', 'width=720,height=900');
            if (!win) return;
            win.document.write(
                '<!DOCTYPE html><html><head><title>' + title + '</title>' +
                '<style>body{font-family:Segoe UI,Arial,sans-serif;text-align:center;padding:48px 24px;color:#0f172a;}' +
                '.poster{max-width:520px;margin:0 auto;border:2px solid #2563eb;border-radius:18px;padding:36px;}' +
                'h1{margin:0 0 8px;color:#1d4ed8;font-size:28px;}p{color:#475569;margin:0 0 24px;}' +
                '.qr{display:inline-block;padding:16px;border:1px solid #cbd5e1;border-radius:12px;margin-bottom:20px;}' +
                '.url{font-size:12px;color:#64748b;word-break:break-all;margin-top:10px;}</style></head>' +
                '<body><div class="poster"><h1>' + title + '</h1><p>' + sub + '</p>' +
                '<div class="qr">' + svg + '</div><div style="font-weight:600;">No Login Required &bull; Instant Visitor Entry</div>' +
                '<div class="url">' + url + '</div></div><script>window.onload=function(){window.print();};</' + 'script></body></html>'
            );
            win.document.close();
        });
    });
});
</script>
