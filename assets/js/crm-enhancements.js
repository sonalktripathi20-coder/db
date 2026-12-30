(function ($) {
    'use strict';

    // 1. Download vCard (.vcf) on click
    $(document).on('click', '.ds-vcard-btn', function () {
        var $btn = $(this);
        var name = $.trim($btn.data('name') || 'Visitor');
        var company = $.trim($btn.data('company') || '');
        var isd = $.trim(String($btn.data('isd') || '91')).replace(/\D/g, '');
        var mobile = $.trim(String($btn.data('mobile') || '')).replace(/\D/g, '');
        var email = $.trim($btn.data('email') || '');
        var note = $.trim($btn.data('note') || '');
        var tel = mobile ? ('+' + (isd || '91') + mobile) : '';

        var vcf = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'FN:' + name,
            company ? ('ORG:' + company) : '',
            tel ? ('TEL;TYPE=CELL:' + tel) : '',
            email ? ('EMAIL:' + email) : '',
            note ? ('NOTE:' + note) : '',
            'END:VCARD'
        ].filter(Boolean).join('\r\n');

        var blob = new Blob([vcf], { type: 'text/vcard;charset=utf-8' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = (name.replace(/[^a-z0-9]+/gi, '_') || 'visitor') + '.vcf';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    });

    // 2. Shared QR Check-In Poster Modal (Stall QR & Branch QR)
    function ensureQrModal() {
        if ($('#dsStallQrModal').length) {
            return $('#dsStallQrModal');
        }
        var html = [
            '<div class="modal fade" id="dsStallQrModal" tabindex="-1" aria-hidden="true" style="z-index: 1065;">',
            '  <div class="modal-dialog modal-dialog-centered">',
            '    <div class="modal-content bg-white text-dark shadow-lg" style="background-color:#ffffff !important;">',
            '      <div class="modal-header">',
            '        <h5 class="modal-title fw-bold" id="dsQrModalTitle"><i class="ri-qr-code-line text-primary me-2"></i>QR Check-In</h5>',
            '        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>',
            '      </div>',
            '      <div class="modal-body text-center py-4">',
            '        <div class="fw-bold fs-16 mb-1" id="dsQrExName"></div>',
            '        <p class="text-muted fs-12 mb-3" id="dsQrSubtitle"></p>',
            '        <div class="d-inline-block p-3 bg-white border rounded-3 shadow-sm mb-3" id="dsQrBox"></div>',
            '        <div class="input-group input-group-sm mb-2">',
            '          <input type="text" class="form-control" id="dsQrUrlInput" readonly>',
            '          <button type="button" class="btn btn-outline-primary" id="dsQrCopyBtn">Copy Link</button>',
            '        </div>',
            '        <small class="text-success d-none" id="dsQrCopiedMsg">Check-in link copied!</small>',
            '      </div>',
            '      <div class="modal-footer justify-content-between">',
            '        <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm" id="dsQrOpenLink"><i class="ri-external-link-line me-1"></i>Open Form</a>',
            '        <button type="button" class="btn btn-primary btn-sm" id="dsQrPrintBtn"><i class="ri-printer-line me-1"></i><span id="dsQrPrintLabel">Print Poster</span></button>',
            '      </div>',
            '    </div>',
            '  </div>',
            '</div>'
        ].join('\n');
        return $(html).appendTo('body');
    }

    function openQrPosterModal(cfg) {
        var root = (typeof base_url !== 'undefined' && base_url) ? base_url : (window.location.origin + '/');
        if (root.charAt(root.length - 1) !== '/') { root += '/'; }
        var fullUrl = root + cfg.path;

        var $modal = ensureQrModal();
        $('#dsQrModalTitle').html('<i class="ri-qr-code-line text-primary me-2"></i>' + cfg.modalTitle);
        $('#dsQrExName').text(cfg.heading);
        $('#dsQrSubtitle').text(cfg.subtitle);
        $('#dsQrUrlInput').val(fullUrl);
        $('#dsQrOpenLink').attr('href', fullUrl);
        $('#dsQrPrintLabel').text(cfg.printBtnLabel || 'Print Poster');
        $modal.data('printHeading', cfg.printHeading || cfg.heading);
        $modal.data('printSub', cfg.printSub || 'Scan QR Code with your phone camera to check in');
        $modal.data('printFooter', cfg.printFooter || 'Instant Digital Visitor Registration');
        $('#dsQrCopiedMsg').addClass('d-none');

        var $box = $('#dsQrBox').empty();
        if (typeof window.qrcode === 'function') {
            var qr = window.qrcode(0, 'M');
            qr.addData(fullUrl);
            qr.make();
            $box.html(qr.createSvgTag(6, 8));
        } else {
            $box.html('<div class="p-3 text-muted small">QR library unavailable</div>');
        }

        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance($modal.get(0)).show();
        } else {
            $modal.modal('show');
        }
    }

    $(document).on('click', '.ds-open-qr-btn', function () {
        var eid = $(this).data('eid');
        var ename = $(this).data('ename') || ('Exhibition #' + eid);
        openQrPosterModal({
            path: 'checkin/' + eid,
            modalTitle: 'Stall Self Check-In QR',
            heading: ename,
            subtitle: 'Visitors can scan this QR code at your booth to self-register straight into Expo Logbook.',
            printBtnLabel: 'Print Stall Poster',
            printHeading: ename,
            printSub: 'Scan QR Code with your phone camera to check in at our stall',
            printFooter: 'Instant Digital Visitor Registration'
        });
    });

    $(document).on('click', '.ds-open-branch-qr-btn', function () {
        var bid = $(this).data('bid');
        var bname = $(this).data('bname') || ('Branch #' + bid);
        var bcity = $(this).data('bcity') || '';
        var displayName = bname + (bcity ? ' (' + bcity + ')' : '');
        openQrPosterModal({
            path: 'branchvisitor/' + bid,
            modalTitle: 'Branch Visitor QR Check-In',
            heading: displayName,
            subtitle: 'Third-party visitors can scan this QR at this branch without login to submit their visit details.',
            printBtnLabel: 'Print Branch QR Poster',
            printHeading: displayName,
            printSub: 'Scan this QR code with your phone camera to check in (no login required)',
            printFooter: 'Branch Visitor Entry • Scan & Submit'
        });
    });

    $(document).on('click', '#dsQrCopyBtn', function () {
        var url = $('#dsQrUrlInput').val();
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url);
        }
        $('#dsQrCopiedMsg').removeClass('d-none');
    });

    $(document).on('click', '#dsQrPrintBtn', function () {
        var $modal = $('#dsStallQrModal');
        var ename = $modal.data('printHeading') || $('#dsQrExName').text();
        var sub = $modal.data('printSub') || 'Scan QR Code with your phone camera to check in';
        var footer = $modal.data('printFooter') || 'Instant Digital Visitor Registration';
        var url = $('#dsQrUrlInput').val();
        var svg = $('#dsQrBox').html();
        var win = window.open('', '_blank', 'width=720,height=900');
        if (!win) { return; }
        win.document.write(
            '<!DOCTYPE html><html><head><title>QR Poster - ' + ename + '</title>' +
            '<style>body{font-family:Segoe UI,Arial,sans-serif;text-align:center;padding:48px 24px;color:#0f172a;}' +
            '.poster{max-width:520px;margin:0 auto;border:2px solid #2563eb;border-radius:18px;padding:36px;}' +
            'h1{margin:0 0 8px;color:#1d4ed8;font-size:28px;}p{color:#475569;margin:0 0 24px;}' +
            '.qr{display:inline-block;padding:16px;border:1px solid #cbd5e1;border-radius:12px;margin-bottom:20px;}' +
            '.url{font-size:12px;color:#64748b;word-break:break-all;margin-top:10px;}</style></head>' +
            '<body><div class="poster"><h1>' + ename + '</h1><p>' + sub + '</p>' +
            '<div class="qr">' + svg + '</div><div style="font-weight:600;">' + footer + '</div>' +
            '<div class="url">' + url + '</div></div><script>window.onload=function(){window.print();};</' + 'script></body></html>'
        );
        win.document.close();
    });

    // 3. Live Duplicate Visitor Detection on Add Visitor forms
    $(function () {
        var $form = $('#add_visitorform, #add_guestvisitorform').first();
        if (!$form.length) { return; }

        var dupTimer = null;
        function checkDup() {
            var eid = $('#e_id').val();
            var mob = String($('#mobile').val() || '').replace(/\D/g, '');
            $('#dsDupWarning').remove();
            if (!eid || mob.length < 7) { return; }

            var root = (typeof base_url !== 'undefined' && base_url) ? base_url : '/';
            if (root.charAt(root.length - 1) !== '/') { root += '/'; }

            $.post(root + 'checkduplicate/' + eid, { mobile: mob }, function (res) {
                $('#dsDupWarning').remove();
                if (res && res.duplicate && res.visitor) {
                    var v = res.visitor;
                    var msg = '<div id="dsDupWarning" class="alert alert-warning py-1 px-2 mt-1 mb-0 fs-12">' +
                        '<i class="ri-error-warning-line me-1"></i>Returning visitor: <strong>' +
                        $('<div>').text(v.v_name || '').html() + '</strong>' +
                        (v.v_companyname ? ' (' + $('<div>').text(v.v_companyname).html() + ')' : '') +
                        ' is already registered in this exhibition.</div>';
                    $('#mobile').after(msg);
                }
            }, 'json');
        }

        $form.on('change blur', '#mobile', function () {
            clearTimeout(dupTimer);
            dupTimer = setTimeout(checkDup, 250);
        });
    });

    // 4. Clean Post-Save Action Modal Helper (used after saving a visitor)
    window.showVisitorSavedModal = function (options) {
        $('#dsSavedModal').remove();
        var name = options.name || 'Visitor';
        var waHref = options.waHref || '';
        var listUrl = options.listUrl || '';
        var scanMoreFn = options.onScanMore;

        var waBtn = waHref
            ? '<a href="' + waHref + '" target="_blank" rel="noopener noreferrer" class="btn btn-success"><i class="ri-whatsapp-line me-1"></i>Send WhatsApp Greeting</a>'
            : '';

        var modalHtml = [
            '<div class="modal fade" id="dsSavedModal" tabindex="-1" aria-hidden="true" style="z-index: 1065;">',
            '  <div class="modal-dialog modal-dialog-centered">',
            '    <div class="modal-content bg-white text-dark shadow-lg" style="background-color:#ffffff !important;">',
            '      <div class="modal-body text-center py-4 px-4">',
            '        <div class="mb-2 text-success" style="font-size:44px;line-height:1;"><i class="ri-checkbox-circle-fill"></i></div>',
            '        <h5 class="fw-bold mb-1">Visitor Saved!</h5>',
            '        <p class="text-muted fs-13 mb-4"><strong>' + $('<div>').text(name).html() + '</strong> has been added to the exhibition logbook.</p>',
            '        <div class="d-grid gap-2">',
            '          ' + waBtn,
            '          <button type="button" class="btn btn-primary" id="dsSavedScanMore"><i class="ri-qr-scan-2-line me-1"></i>Scan Next Visiting Card</button>',
            '          <a href="' + listUrl + '" class="btn btn-outline-secondary">View Visitor List</a>',
            '        </div>',
            '      </div>',
            '    </div>',
            '  </div>',
            '</div>'
        ].join('\n');

        var $m = $(modalHtml).appendTo('body');
        $m.on('click', '#dsSavedScanMore', function () {
            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance($m.get(0)).hide();
            } else {
                $m.modal('hide');
            }
            if (typeof scanMoreFn === 'function') { scanMoreFn(); }
        });
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance($m.get(0)).show();
        } else {
            $m.modal('show');
        }
    };
})(jQuery);
