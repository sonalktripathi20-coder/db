(function ($) {
    'use strict';

    var TESSERACT_CDNS = [
        'https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js',
        'https://unpkg.com/tesseract.js@5/dist/tesseract.min.js'
    ];

    var state = {
        stream: null,
        facingMode: 'environment',
        cameraTargetSide: 1,
        worker: null,
        workerLoading: null,
        tesseractLoading: null,
        // Single-card active preview state
        sourceImage: null,
        rotation: 0,
        side2: {
            sourceImage: null,
            rotation: 0
        },
        rotateTimer: null,
        lastParsed: null,
        isScanning: false,
        // Multi-card batch state
        cards: [], // array of card item objects
        activeCardId: null,
        nextCardSeq: 1,
        viewMode: 'single', // 'single' | 'batch'
        isBatchScanning: false,
        isBulkSaving: false
    };

    /**
     * Inject CSS styles for the visiting card scanner modal and one-page batch review.
     */
    function injectStyles() {
        if ($('#card-scanner-styles').length) {
            return;
        }
        var css = [
            '.vcs-modal-wide { max-width: min(96vw, 1440px) !important; }',
            '.vcs-raw-text { font-size: 13.5px !important; line-height: 1.55 !important; padding: 10px 12px !important; min-height: 165px; max-height: 440px; overflow-y: auto; background: #ffffff; }',
            '.vcs-preview-box { position: relative; background: #111827; border-radius: 8px; overflow: hidden; min-height: 200px; display: flex; align-items: center; justify-content: center; border: 2px dashed #ced4da; }',
            '.vcs-preview-box.vcs-preview-sm { min-height: 120px; }',
            '.vcs-preview-box.vcs-dragover { border-color: #0d6efd; background: #1e293b; }',
            '.vcs-preview-box video, .vcs-preview-box canvas { width: auto; height: auto; max-width: 100%; max-height: 280px; object-fit: contain; flex: 0 0 auto; display: block; margin: 0 auto; }',
            '.vcs-preview-box.vcs-preview-sm canvas { max-height: 175px; }',
            '.vcs-side-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; background: #f8fafc; }',
            '.vcs-side-actions-bar { display: flex; gap: 6px; margin-bottom: 8px; }',
            '.vcs-side-actions-bar .btn { min-height: 36px; display: inline-flex; align-items: center; justify-content: center; font-weight: 500; }',
            '.vcs-crop-stage { position: relative; background: #0f172a; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 280px; max-height: 60vh; touch-action: none; user-select: none; -webkit-user-select: none; }',
            '.vcs-crop-wrap { position: relative; display: inline-block; max-width: 100%; max-height: 58vh; touch-action: none; }',
            '.vcs-crop-wrap canvas { display: block; max-width: 100%; max-height: 58vh; width: auto; height: auto; }',
            '.vcs-crop-box { position: absolute; border: 2px solid #3b82f6; box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.58); cursor: move; touch-action: none; box-sizing: border-box; }',
            '.vcs-crop-handle { position: absolute; width: 26px; height: 26px; background: #ffffff; border: 3px solid #2563eb; border-radius: 50%; touch-action: none; z-index: 3; }',
            '.vcs-crop-handle[data-dir="nw"] { left: -13px; top: -13px; cursor: nwse-resize; }',
            '.vcs-crop-handle[data-dir="ne"] { right: -13px; top: -13px; cursor: nesw-resize; }',
            '.vcs-crop-handle[data-dir="sw"] { left: -13px; bottom: -13px; cursor: nesw-resize; }',
            '.vcs-crop-handle[data-dir="se"] { right: -13px; bottom: -13px; cursor: nwse-resize; }',
            '.vcs-thumb-pair { display: flex; gap: 6px; width: 100%; align-items: center; justify-content: center; }',
            '.vcs-thumb-pair img { max-width: 48%; max-height: 145px; }',
            '.vcs-card-guide { position: absolute; inset: 12% 8%; border: 2px dashed rgba(255, 255, 255, 0.75); border-radius: 8px; pointer-events: none; box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.25); }',
            '.vcs-card-guide-label { position: absolute; bottom: 8px; left: 50%; transform: translateX(-50%); background: rgba(0, 0, 0, 0.65); color: #fff; font-size: 11px; padding: 2px 8px; border-radius: 4px; pointer-events: none; white-space: nowrap; }',
            '.vcs-placeholder { color: #cbd5e1; text-align: center; padding: 20px 12px; }',
            '.vcs-field-flash { border-color: #198754 !important; box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.2) !important; transition: all 0.3s ease; }',
            '.vcs-phone-pill { cursor: pointer; font-size: 12px; }',
            '.vcs-batch-drop { border: 2px dashed #94a3b8; border-radius: 8px; padding: 12px 16px; background: #f8fafc; transition: all 0.2s ease; }',
            '.vcs-batch-drop.vcs-dragover { border-color: #0d6efd; background: #eff6ff; }',
            '.vcs-batch-card { border: 1px solid #dee2e6; border-radius: 8px; background: #fff; transition: box-shadow 0.2s ease, border-color 0.2s ease; }',
            '.vcs-batch-card.vcs-card-verified { border-left: 4px solid #198754; }',
            '.vcs-batch-card.vcs-card-warning { border-left: 4px solid #f59e0b; }',
            '.vcs-batch-card.vcs-card-invalid { border-left: 4px solid #dc3545; background: #fff5f5; }',
            '.vcs-batch-card.vcs-card-saved { border-left: 4px solid #0d6efd; background: #f8fbff; }',
            '.vcs-thumb-wrap { background: #0f172a; border-radius: 6px; padding: 6px; display: flex; align-items: center; justify-content: center; min-height: 135px; max-height: 170px; overflow: hidden; }',
            '.vcs-thumb-wrap img { max-width: 100%; max-height: 155px; width: auto; height: auto; object-fit: contain; display: block; border-radius: 4px; }',
            '.vcs-vbadge { font-size: 11px; font-weight: 600; padding: 1px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px; }',
            '.vcs-vbadge-ok { background: #dcfce7; color: #166534; }',
            '.vcs-vbadge-warn { background: #fef3c7; color: #92400e; }',
            '.vcs-vbadge-err { background: #fee2e2; color: #991b1b; }',
            '.vcs-verify-list { font-size: 11.5px; line-height: 1.45; }',
            '.vcs-pass-box { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 11.5px; white-space: pre-wrap; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px; max-height: 140px; overflow-y: auto; }'
        ].join('\n');

        $('<style>', { id: 'card-scanner-styles', type: 'text/css' }).text(css).appendTo('head');
    }

    /**
     * Build and append the Bootstrap 5 scanner modal to <body> if not already present.
     */
    function ensureModal() {
        if ($('#cardScannerModal').length) {
            return $('#cardScannerModal');
        }

        var modalHtml = [
            '<div class="modal fade" id="cardScannerModal" tabindex="-1" aria-labelledby="cardScannerModalLabel" aria-hidden="true">',
            '  <div class="modal-dialog modal-xl vcs-modal-wide modal-dialog-scrollable" id="vcsModalDialog">',
            '    <div class="modal-content">',
            '      <div class="modal-header flex-wrap gap-2">',
            '        <div class="d-flex align-items-center gap-2">',
            '          <h5 class="modal-title mb-0" id="cardScannerModalLabel">',
            '            <i class="ri-qr-scan-2-line me-2 text-primary"></i>Scan Visiting Card(s)',
            '          </h5>',
            '          <div class="btn-group btn-group-sm d-none" id="vcsModeTabs" role="group">',
            '            <button type="button" class="btn btn-outline-primary active" id="vcsTabSingle">Single Preview</button>',
            '            <button type="button" class="btn btn-outline-primary" id="vcsTabBatch">All Cards (<span id="vcsBatchCount">0</span>)</button>',
            '          </div>',
            '        </div>',
            '        <div class="d-flex align-items-center gap-2 ms-auto">',
            '          <div class="d-none d-md-flex align-items-center gap-1 fs-12" id="vcsHeaderStats"></div>',
            '          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>',
            '        </div>',
            '      </div>',
            '      <div class="modal-body">',
            '        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">',
            '          <div class="d-flex flex-wrap gap-2">',
            '            <button type="button" class="btn btn-primary btn-sm" id="vcsStartCameraBtn">',
            '              <i class="ri-camera-line me-1"></i>Start Camera',
            '            </button>',
            '            <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="vcsSwitchCameraBtn">',
            '              <i class="ri-camera-switch-line me-1"></i>Flip Camera',
            '            </button>',
            '            <button type="button" class="btn btn-success btn-sm d-none" id="vcsCaptureBtn">',
            '              <i class="ri-camera-lens-line me-1"></i>Capture &amp; Scan',
            '            </button>',
            '            <button type="button" class="btn btn-outline-danger btn-sm d-none" id="vcsStopCameraBtn">',
            '              <i class="ri-camera-off-line me-1"></i>Stop',
            '            </button>',
            '            <label class="btn btn-outline-primary btn-sm mb-0" for="vcsFileInput">',
            '              <i class="ri-upload-2-line me-1"></i>Upload Card(s)',
            '              <input type="file" id="vcsFileInput" accept="image/*" multiple class="d-none">',
            '              <input type="file" id="vcsCameraInput" accept="image/*" capture="environment" class="d-none">',
            '            </label>',
            '            <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="vcsRotateBtn">',
            '              <i class="ri-refresh-line me-1"></i>Rotate 90&deg;',
            '            </button>',
            '          </div>',
            '          <div class="d-flex flex-wrap align-items-center gap-3">',
            '            <div class="form-check mb-0">',
            '              <input class="form-check-input" type="checkbox" id="vcsEnhanceCheck" checked>',
            '              <label class="form-check-label fs-12" for="vcsEnhanceCheck">Auto-enhance contrast</label>',
            '            </div>',
            '            <div class="form-check mb-0">',
            '              <input class="form-check-input" type="checkbox" id="vcsInvertCheck">',
            '              <label class="form-check-label fs-12" for="vcsInvertCheck">Dark card (invert)</label>',
            '            </div>',
            '            <div class="form-check mb-0">',
            '              <input class="form-check-input" type="checkbox" id="vcsDualVerifyCheck" checked>',
            '              <label class="form-check-label fs-12" for="vcsDualVerifyCheck">Self-verify (dual-pass)</label>',
            '            </div>',
            '          </div>',
            '        </div>',
            '        <div class="d-none mb-2" id="vcsProgressWrap">',
            '          <div class="d-flex justify-content-between fs-12 mb-1">',
            '            <span id="vcsStatusText">Initializing scanner...</span>',
            '            <span id="vcsProgressPct">0%</span>',
            '          </div>',
            '          <div class="progress progress-sm">',
            '            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" id="vcsProgressBar" role="progressbar" style="width: 0%"></div>',
            '          </div>',
            '        </div>',
            '        <div class="alert alert-warning py-2 px-3 fs-12 d-none mb-3" id="vcsAlertBox"></div>',

            // INTERACTIVE MOBILE-FRIENDLY CROP & ROTATE VIEW
            '        <div class="d-none mb-3 border rounded p-3 bg-light" id="vcsCropPane">',
            '          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">',
            '            <div>',
            '              <h6 class="fw-bold mb-0"><i class="ri-crop-line me-1 text-primary"></i>Crop &amp; Straighten <span id="vcsCropSideLabel" class="badge bg-primary ms-1">Side 1</span></h6>',
            '              <small class="text-muted fs-11">Drag corners to fit just the card, or rotate any angle.</small>',
            '            </div>',
            '            <div class="d-flex flex-wrap gap-2">',
            '              <button type="button" class="btn btn-outline-secondary btn-sm" id="vcsCropRotLeft"><i class="ri-anticlockwise-line me-1"></i>-90&deg;</button>',
            '              <button type="button" class="btn btn-outline-secondary btn-sm" id="vcsCropRotRight"><i class="ri-clockwise-line me-1"></i>+90&deg;</button>',
            '              <button type="button" class="btn btn-outline-secondary btn-sm" id="vcsCropResetBox">Full</button>',
            '            </div>',
            '          </div>',
            '          <div class="vcs-crop-stage mb-2" id="vcsCropStage">',
            '            <div class="vcs-crop-wrap" id="vcsCropWrap">',
            '              <canvas id="vcsCropCanvas"></canvas>',
            '              <div class="vcs-crop-box" id="vcsCropBox">',
            '                <div class="vcs-crop-handle" data-dir="nw"></div>',
            '                <div class="vcs-crop-handle" data-dir="ne"></div>',
            '                <div class="vcs-crop-handle" data-dir="sw"></div>',
            '                <div class="vcs-crop-handle" data-dir="se"></div>',
            '              </div>',
            '            </div>',
            '          </div>',
            '          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">',
            '            <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width:340px;">',
            '              <label class="fs-12 fw-semibold mb-0 text-nowrap" for="vcsCropTilt">Tilt: <span id="vcsCropTiltVal">0&deg;</span></label>',
            '              <input type="range" class="form-range flex-grow-1" id="vcsCropTilt" min="-45" max="45" step="1" value="0">',
            '            </div>',
            '            <div class="d-flex gap-2 ms-auto">',
            '              <button type="button" class="btn btn-light btn-sm" id="vcsCropCancelBtn">Use Full Photo</button>',
            '              <button type="button" class="btn btn-success btn-sm" id="vcsCropApplyBtn"><i class="ri-check-line me-1"></i>Apply Crop</button>',
            '            </div>',
            '          </div>',
            '        </div>',

            // SINGLE CARD (TWO-SIDED) VIEW
            '        <div class="row g-3" id="vcsSinglePane">',
            '          <div class="col-xl-4 col-lg-5">',
            '            <div class="vcs-preview-box mb-2 d-none" id="vcsCameraStage">',
            '              <video id="vcsVideo" class="d-none" autoplay playsinline muted></video>',
            '              <div class="vcs-card-guide d-none" id="vcsCardGuide"></div>',
            '              <div class="vcs-card-guide-label d-none" id="vcsCardGuideLabel">Align visiting card inside the frame</div>',
            '            </div>',
            '            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2" id="vcsSingleScanBar">',
            '              <button type="button" class="btn btn-primary w-100 d-none fw-semibold" id="vcsRescanBtn">',
            '                <i class="ri-qr-scan-2-line me-1"></i>Scan Card',
            '              </button>',
            '              <button type="button" class="btn btn-sm btn-outline-secondary w-100 d-none" id="vcsSwapSidesBtn" title="Swap Side 1 and Side 2">',
            '                <i class="ri-arrow-left-right-line me-1"></i>Swap Side 1 &amp; Side 2',
            '              </button>',
            '            </div>',
            '            <div class="row g-2 mb-2">',
            '              <div class="col-6 col-sm-6">',
            '                <div class="vcs-side-card">',
            '                  <div class="d-flex align-items-center justify-content-between gap-1 mb-2">',
            '                    <span class="badge bg-primary">Side 1 (Front)</span>',
            '                    <div class="d-flex gap-1">',
            '                      <button type="button" class="btn btn-outline-primary btn-sm py-0 px-1 d-none vcs-side-crop" id="vcsCrop1Btn" data-side="1" title="Crop Side 1"><i class="ri-crop-line"></i></button>',
            '                      <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-1 d-none vcs-side-rotate" id="vcsRotate1Btn" data-side="1" title="Rotate Side 1 90&deg;"><i class="ri-refresh-line"></i></button>',
            '                      <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1 d-none vcs-side-clear" id="vcsClear1Btn" data-side="1" title="Clear Side 1">&times;</button>',
            '                    </div>',
            '                  </div>',
            '                  <div class="vcs-side-actions-bar">',
            '                    <label class="btn btn-primary btn-sm flex-fill mb-0" for="vcsSide1CameraInput" title="Take Front Photo"><i class="ri-camera-fill me-1"></i>Camera</label>',
            '                    <label class="btn btn-outline-secondary btn-sm flex-fill mb-0" for="vcsSide1Input" title="Upload Front Photo"><i class="ri-upload-2-line me-1"></i>Upload</label>',
            '                    <input type="file" id="vcsSide1CameraInput" accept="image/*" capture="environment" class="d-none">',
            '                    <input type="file" id="vcsSide1Input" accept="image/*" class="d-none">',
            '                  </div>',
            '                  <div class="vcs-preview-box vcs-preview-sm" id="vcsPreviewBox1">',
            '                    <div class="vcs-placeholder" id="vcsPlaceholder">',
            '                      <i class="ri-contacts-book-2-line fs-3 d-block mb-1"></i>',
            '                      <div class="fw-semibold fs-12">Front Side</div>',
            '                      <small class="d-block fs-11">Tap Camera or Upload</small>',
            '                    </div>',
            '                    <canvas id="vcsCanvas" class="d-none"></canvas>',
            '                  </div>',
            '                </div>',
            '              </div>',
            '              <div class="col-6 col-sm-6">',
            '                <div class="vcs-side-card">',
            '                  <div class="d-flex align-items-center justify-content-between gap-1 mb-2">',
            '                    <span class="badge bg-secondary">Side 2 (Back)</span>',
            '                    <div class="d-flex gap-1">',
            '                      <button type="button" class="btn btn-outline-primary btn-sm py-0 px-1 d-none vcs-side-crop" id="vcsCrop2Btn" data-side="2" title="Crop Side 2"><i class="ri-crop-line"></i></button>',
            '                      <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-1 d-none vcs-side-rotate" id="vcsRotate2Btn" data-side="2" title="Rotate Side 2 90&deg;"><i class="ri-refresh-line"></i></button>',
            '                      <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1 d-none vcs-side-clear" id="vcsClear2Btn" data-side="2" title="Clear Side 2">&times;</button>',
            '                    </div>',
            '                  </div>',
            '                  <div class="vcs-side-actions-bar">',
            '                    <label class="btn btn-outline-primary btn-sm flex-fill mb-0" for="vcsSide2CameraInput" title="Take Back Photo"><i class="ri-camera-fill me-1"></i>Camera</label>',
            '                    <label class="btn btn-outline-secondary btn-sm flex-fill mb-0" for="vcsSide2Input" title="Upload Back Photo"><i class="ri-upload-2-line me-1"></i>Upload</label>',
            '                    <input type="file" id="vcsSide2CameraInput" accept="image/*" capture="environment" class="d-none">',
            '                    <input type="file" id="vcsSide2Input" accept="image/*" class="d-none">',
            '                  </div>',
            '                  <div class="vcs-preview-box vcs-preview-sm" id="vcsPreviewBox2">',
            '                    <div class="vcs-placeholder" id="vcsPlaceholder2">',
            '                      <i class="ri-flip-horizontal-2-line fs-3 d-block mb-1"></i>',
            '                      <div class="fw-semibold fs-12">Back (Optional)</div>',
            '                      <small class="d-block fs-11">Tap Camera or Upload</small>',
            '                    </div>',
            '                    <canvas id="vcsCanvas2" class="d-none"></canvas>',
            '                  </div>',
            '                </div>',
            '              </div>',
            '            </div>',
            '            <div id="vcsSingleVerifySummary" class="fs-12 mb-2"></div>',
            '            <div class="border rounded p-2 bg-light-subtle d-none" id="vcsSingleVerifyDetails"></div>',
            '          </div>',
            '          <div class="col-xl-8 col-lg-7">',
            '            <div class="border rounded p-3 bg-light-subtle mb-3" id="vcsRawTextSection">',
            '              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">',
            '                <h6 class="fw-semibold mb-0"><i class="ri-file-text-line me-1 text-primary"></i>Scanned / Pasted Card Text</h6>',
            '                <div class="d-flex align-items-center gap-2">',
            '                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fs-12" id="vcsCopyRawBtn" title="Copy all scanned card text"><i class="ri-file-copy-line me-1"></i>Copy Text</button>',
            '                  <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 fs-12" id="vcsReparseTextBtn">Parse Text</button>',
            '                </div>',
            '              </div>',
            '              <textarea class="form-control vcs-raw-text" id="vcsRawText" rows="7" placeholder="OCR text appears here (or paste card text manually and click Parse Text)..."></textarea>',
            '            </div>',
            '            <div class="border rounded p-3 bg-light-subtle" id="vcsDetailsSection">',
            '              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">',
            '                <h6 class="fw-semibold mb-0"><i class="ri-user-search-line me-1 text-primary"></i>Extracted Visitor Details</h6>',
            '                <span id="vcsSingleOverallBadge"></span>',
            '              </div>',
            '              <div class="row g-2">',
            '                <div class="col-sm-6">',
            '                  <label class="form-label fs-12 mb-1 d-flex justify-content-between"><span>Visitor Name</span><span id="vcsBadgeName"></span></label>',
            '                  <input type="text" class="form-control" id="vcsOutName" placeholder="Detected name">',
            '                </div>',
            '                <div class="col-sm-6">',
            '                  <label class="form-label fs-12 mb-1 d-flex justify-content-between"><span>Company Name</span><span id="vcsBadgeCompany"></span></label>',
            '                  <input type="text" class="form-control" id="vcsOutCompany" placeholder="Detected company">',
            '                </div>',
            '                <div class="col-sm-4">',
            '                  <label class="form-label fs-12 mb-1">ISD Code</label>',
            '                  <input type="text" class="form-control" id="vcsOutIsd" placeholder="91">',
            '                </div>',
            '                <div class="col-sm-8">',
            '                  <label class="form-label fs-12 mb-1 d-flex justify-content-between"><span>Mobile Number</span><span id="vcsBadgeMobile"></span></label>',
            '                  <input type="text" class="form-control" id="vcsOutMobile" placeholder="Detected mobile">',
            '                  <div class="d-flex flex-wrap gap-1 mt-1 d-none" id="vcsAlternatePhones"></div>',
            '                </div>',
            '                <div class="col-sm-6">',
            '                  <label class="form-label fs-12 mb-1 d-flex justify-content-between"><span>Email Id</span><span id="vcsBadgeEmail"></span></label>',
            '                  <input type="email" class="form-control" id="vcsOutEmail" placeholder="Detected email">',
            '                </div>',
            '                <div class="col-sm-6">',
            '                  <label class="form-label fs-12 mb-1">Designation / Website</label>',
            '                  <input type="text" class="form-control" id="vcsOutNotes" placeholder="Optional note">',
            '                </div>',
            '                <div class="col-12">',
            '                  <div class="form-check mt-1">',
            '                    <input class="form-check-input" type="checkbox" id="vcsIncludeNotes">',
            '                    <label class="form-check-label fs-12" for="vcsIncludeNotes">Append Designation / Website to Requirement field</label>',
            '                  </div>',
            '                </div>',
            '              </div>',
            '            </div>',
            '          </div>',
            '        </div>',

            // ONE-PAGE MULTI-CARD REVIEW VIEW
            '        <div class="d-none" id="vcsBatchPane">',
            '          <div class="vcs-batch-drop mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2" id="vcsBatchDropZone">',
            '            <div>',
            '              <div class="fw-semibold fs-13"><i class="ri-stack-line me-1 text-primary"></i>One-Page Multi-Card Review &amp; Self-Verification</div>',
            '              <div class="text-muted fs-12">Each card is auto-deskewed, self-checked against the text written on the card, and editable inline before applying or saving.</div>',
            '            </div>',
            '            <div class="d-flex flex-wrap gap-2">',
            '              <label class="btn btn-outline-primary btn-sm mb-0" for="vcsFileInput">',
            '                <i class="ri-add-line me-1"></i>Add More Cards',
            '              </label>',
            '              <button type="button" class="btn btn-outline-success btn-sm" id="vcsReverifyAllBtn">',
            '                <i class="ri-shield-check-line me-1"></i>Re-verify All',
            '              </button>',
            '              <button type="button" class="btn btn-primary btn-sm" id="vcsSaveAllBtn">',
            '                <i class="ri-save-3-line me-1"></i>Apply &amp; Save All Ready',
            '              </button>',
            '            </div>',
            '          </div>',
            '          <div id="vcsBatchList" class="d-flex flex-column gap-3"></div>',
            '        </div>',

            '      </div>',
            '      <div class="modal-footer flex-wrap gap-2">',
            '        <div class="me-auto d-flex align-items-center gap-2">',
            '          <button type="button" class="btn btn-outline-secondary btn-sm" id="vcsResetBtn">Clear All</button>',
            '          <span class="fs-12 text-muted d-none" id="vcsFooterBatchNote"></span>',
            '        </div>',
            '        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>',
            '        <button type="button" class="btn btn-primary d-none" id="vcsApplyNextBtn">',
            '          <i class="ri-arrow-right-circle-line me-1"></i>Apply Next Card to Form',
            '        </button>',
            '        <button type="button" class="btn btn-success" id="vcsApplyBtn">',
            '          <i class="ri-check-line me-1"></i>Apply to Form',
            '        </button>',
            '      </div>',
            '    </div>',
            '  </div>',
            '</div>'
        ].join('\n');

        return $(modalHtml).appendTo('body');
    }

    /**
     * Escape HTML entities for safe template rendering.
     */
    function escHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /**
     * Load Tesseract.js dynamically via jQuery with CDN fallback.
     */
    function ensureTesseract() {
        if (window.Tesseract && typeof window.Tesseract.createWorker === 'function') {
            return $.Deferred().resolve(window.Tesseract).promise();
        }
        if (state.tesseractLoading) {
            return state.tesseractLoading;
        }

        var deferred = $.Deferred();
        state.tesseractLoading = deferred.promise();

        function tryLoad(index) {
            if (index >= TESSERACT_CDNS.length) {
                state.tesseractLoading = null;
                deferred.reject(new Error('Unable to load OCR engine. Please check internet connection or paste text manually.'));
                return;
            }
            $.ajax({
                url: TESSERACT_CDNS[index],
                dataType: 'script',
                cache: true,
                timeout: 20000
            }).done(function () {
                if (window.Tesseract && typeof window.Tesseract.createWorker === 'function') {
                    deferred.resolve(window.Tesseract);
                } else {
                    tryLoad(index + 1);
                }
            }).fail(function () {
                tryLoad(index + 1);
            });
        }

        tryLoad(0);
        return state.tesseractLoading;
    }

    /**
     * Create and cache a Tesseract.js v5 worker for English card OCR.
     */
    function ensureWorker() {
        if (state.worker) {
            return $.Deferred().resolve(state.worker).promise();
        }
        if (state.workerLoading) {
            return state.workerLoading;
        }

        var deferred = $.Deferred();
        state.workerLoading = deferred.promise();

        ensureTesseract().done(function (Tesseract) {
            setProgress('Loading OCR language data...', 10);
            Tesseract.createWorker('eng', 1, {
                logger: function (m) {
                    if (!m) {
                        return;
                    }
                    if (m.status === 'recognizing text' && !state.isBatchScanning) {
                        var pct = Math.min(99, Math.max(25, Math.round((m.progress || 0) * 100)));
                        setProgress('Scanning visiting card text...', pct);
                    } else if (m.status && !state.isBatchScanning) {
                        setProgress(formatStatus(m.status), Math.round((m.progress || 0.15) * 40));
                    }
                }
            }).then(function (worker) {
                state.worker = worker;
                deferred.resolve(worker);
            }).catch(function (err) {
                state.workerLoading = null;
                deferred.reject(err);
            });
        }).fail(function (err) {
            state.workerLoading = null;
            deferred.reject(err);
        });

        return state.workerLoading;
    }

    function formatStatus(status) {
        if (!status) {
            return 'Processing...';
        }
        return status.charAt(0).toUpperCase() + status.slice(1) + '...';
    }

    function showAlert(msg, type) {
        var $box = $('#vcsAlertBox');
        if (!msg) {
            $box.addClass('d-none').text('');
            return;
        }
        $box
            .removeClass('d-none alert-warning alert-danger alert-success alert-info')
            .addClass('alert-' + (type || 'warning'))
            .text(msg);
    }

    function setProgress(text, pct) {
        $('#vcsProgressWrap').removeClass('d-none');
        $('#vcsStatusText').text(text || 'Scanning...');
        var safePct = Math.max(0, Math.min(100, pct || 0));
        $('#vcsProgressPct').text(safePct + '%');
        $('#vcsProgressBar').css('width', safePct + '%');
    }

    function hideProgress() {
        $('#vcsProgressWrap').addClass('d-none');
    }

    /**
     * Stop active webcam stream and reset camera controls.
     */
    function stopCamera() {
        if (state.stream) {
            $.each(state.stream.getTracks(), function (_, track) {
                try {
                    track.stop();
                } catch (e) {
                    // ignore
                }
            });
            state.stream = null;
        }
        var videoEl = $('#vcsVideo').get(0);
        if (videoEl) {
            videoEl.srcObject = null;
        }
        $('#vcsCameraStage, #vcsVideo, #vcsCardGuide, #vcsCardGuideLabel, #vcsCaptureBtn, #vcsStopCameraBtn, #vcsSwitchCameraBtn').addClass('d-none');
        $('#vcsStartCameraBtn').removeClass('d-none');
    }

    function isMobileBrowser() {
        return /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent || '')
            || (window.innerWidth && window.innerWidth < 768 && navigator.maxTouchPoints > 0);
    }

    /**
     * Downscale huge mobile camera photos immediately (<= 1500px) so RAM & CPU stay fast and never hang.
     */
    function downscaleSourceToCanvas(src, maxDim) {
        var sw = src.videoWidth || src.naturalWidth || src.width || 0;
        var sh = src.videoHeight || src.naturalHeight || src.height || 0;
        if (!sw || !sh) { return null; }
        var limit = maxDim || (isMobileBrowser() ? 1400 : 1650);
        var scale = Math.min(1, limit / Math.max(sw, sh));
        var w = Math.max(1, Math.round(sw * scale));
        var h = Math.max(1, Math.round(sh * scale));
        var c = document.createElement('canvas');
        c.width = w;
        c.height = h;
        var ctx = c.getContext('2d');
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(src, 0, 0, w, h);
        return c;
    }

    function loadScaledFileCanvas(file, onDone, onFail) {
        var limit = isMobileBrowser() ? 1400 : 1650;
        if (window.createImageBitmap) {
            createImageBitmap(file).then(function (bitmap) {
                var scaled = downscaleSourceToCanvas(bitmap, limit);
                if (typeof bitmap.close === 'function') { bitmap.close(); }
                if (scaled) { onDone(scaled); }
                else if (onFail) { onFail(); }
            }).catch(function () {
                loadViaObjectUrl();
            });
            return;
        }
        loadViaObjectUrl();

        function loadViaObjectUrl() {
            var urlApi = window.URL || window.webkitURL;
            if (urlApi && typeof urlApi.createObjectURL === 'function') {
                var objUrl = urlApi.createObjectURL(file);
                var img = new Image();
                img.onload = function () {
                    var scaled = downscaleSourceToCanvas(img, limit);
                    urlApi.revokeObjectURL(objUrl);
                    if (scaled) { onDone(scaled); }
                    else if (onFail) { onFail(); }
                };
                img.onerror = function () {
                    urlApi.revokeObjectURL(objUrl);
                    if (onFail) { onFail(); }
                };
                img.src = objUrl;
                return;
            }
            var reader = new FileReader();
            reader.onload = function (ev) {
                var img2 = new Image();
                img2.onload = function () {
                    var scaled = downscaleSourceToCanvas(img2, limit);
                    if (scaled) { onDone(scaled); }
                    else if (onFail) { onFail(); }
                };
                img2.onerror = function () { if (onFail) { onFail(); } };
                img2.src = ev.target.result;
            };
            reader.onerror = function () { if (onFail) { onFail(); } };
            reader.readAsDataURL(file);
        }
    }

    /**
     * Start browser webcam via getUserMedia for Side 1 or Side 2 (native camera on mobile).
     */
    function startCamera(targetSide) {
        if (targetSide === 1 || targetSide === 2) {
            state.cameraTargetSide = targetSide;
        } else {
            state.cameraTargetSide = state.cameraTargetSide || 1;
        }
        showAlert('');
        var camSelector = state.cameraTargetSide === 2 ? '#vcsSide2CameraInput' : '#vcsSide1CameraInput';
        if (isMobileBrowser() || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            $(camSelector).trigger('click');
            return;
        }

        switchViewMode('single');
        stopCamera();
        var constraints = {
            audio: false,
            video: {
                facingMode: { ideal: state.facingMode },
                width: { ideal: 1600 },
                height: { ideal: 1080 }
            }
        };

        navigator.mediaDevices.getUserMedia(constraints).then(function (stream) {
            state.stream = stream;
            var videoEl = $('#vcsVideo').get(0);
            videoEl.srcObject = stream;
            videoEl.play();

            $('#vcsCardGuideLabel').text('Align Side ' + state.cameraTargetSide + ' (' + (state.cameraTargetSide === 2 ? 'Back' : 'Front') + ') inside frame');
            $('#vcsCaptureBtn').html('<i class="ri-camera-lens-line me-1"></i>Capture Side ' + state.cameraTargetSide);
            $('#vcsCameraStage, #vcsVideo, #vcsCardGuide, #vcsCardGuideLabel, #vcsCaptureBtn, #vcsStopCameraBtn, #vcsSwitchCameraBtn').removeClass('d-none');
            $('#vcsStartCameraBtn').addClass('d-none');
        }).catch(function () {
            $(camSelector).trigger('click');
        });
    }

    /**
     * Render source image/canvas onto targetCanvas at any arbitrary angle (0-360 deg).
     */
    function renderSourceAtAngle(src, angleDeg, targetCanvas, bgColor) {
        var srcW = src.videoWidth || src.naturalWidth || src.width;
        var srcH = src.videoHeight || src.naturalHeight || src.height;
        if (!srcW || !srcH) {
            return null;
        }

        var angle = ((angleDeg % 360) + 360) % 360;
        var outW, outH;
        if (angle === 0 || angle === 180) {
            outW = srcW;
            outH = srcH;
        } else if (angle === 90 || angle === 270) {
            outW = srcH;
            outH = srcW;
        } else {
            var rad = (angle * Math.PI) / 180;
            var absCos = Math.abs(Math.cos(rad));
            var absSin = Math.abs(Math.sin(rad));
            outW = Math.round(srcW * absCos + srcH * absSin);
            outH = Math.round(srcW * absSin + srcH * absCos);
        }

        targetCanvas.width = outW;
        targetCanvas.height = outH;
        var ctx = targetCanvas.getContext('2d');
        if (bgColor) {
            ctx.fillStyle = bgColor;
            ctx.fillRect(0, 0, outW, outH);
        } else {
            ctx.clearRect(0, 0, outW, outH);
        }
        ctx.save();
        ctx.translate(outW / 2, outH / 2);
        ctx.rotate((angle * Math.PI) / 180);
        ctx.drawImage(src, -srcW / 2, -srcH / 2, srcW, srcH);
        ctx.restore();
        return targetCanvas;
    }

    /**
     * Draw Side 1 and Side 2 source images/canvases onto their preview canvases.
     */
    function renderSingleSideCanvas(src, rotation, canvasId, placeholderId, extraShowSelector) {
        var $canvas = $('#' + canvasId);
        var $placeholder = $('#' + placeholderId);
        if (!src) {
            $canvas.addClass('d-none');
            $placeholder.removeClass('d-none');
            if (extraShowSelector) { $(extraShowSelector).addClass('d-none'); }
            return null;
        }
        var previewCanvas = $canvas.get(0);
        var bg = $('#vcsInvertCheck').is(':checked') ? '#111827' : '#ffffff';
        var rendered = renderSourceAtAngle(src, rotation || 0, previewCanvas, bg);
        if (!rendered) {
            return null;
        }
        $placeholder.addClass('d-none');
        $canvas.removeClass('d-none');
        if (extraShowSelector) { $(extraShowSelector).removeClass('d-none'); }
        return previewCanvas;
    }

    function renderPreviewCanvas() {
        var c1 = renderSingleSideCanvas(state.sourceImage, state.rotation, 'vcsCanvas', 'vcsPlaceholder', '#vcsRotateBtn, #vcsRotate1Btn, #vcsClear1Btn, #vcsCrop1Btn');
        var hasSide2 = Boolean(state.side2 && state.side2.sourceImage);
        renderSingleSideCanvas(hasSide2 ? state.side2.sourceImage : null, hasSide2 ? state.side2.rotation : 0, 'vcsCanvas2', 'vcsPlaceholder2', '#vcsRotate2Btn, #vcsClear2Btn, #vcsCrop2Btn');

        var activeCard = findCardById(state.activeCardId);
        var hasSide1Scanned = Boolean(activeCard && activeCard.rawText);
        var hasSide2Scanned = Boolean(activeCard && activeCard.side2 && activeCard.side2.rawText);
        var needsScan = Boolean(
            (state.sourceImage && !hasSide1Scanned) ||
            (hasSide2 && !hasSide2Scanned)
        );
        var $rescan = $('#vcsRescanBtn');

        if (state.sourceImage && hasSide2) {
            if (needsScan) {
                $rescan.removeClass('d-none btn-outline-primary').addClass('btn-primary')
                    .html('<i class="ri-qr-scan-2-line me-1"></i>Scan Both Sides');
            } else {
                $rescan.removeClass('d-none btn-primary').addClass('btn-outline-primary')
                    .html('<i class="ri-qr-scan-2-line me-1"></i>Re-scan Both Sides');
            }
            $('#vcsSwapSidesBtn').removeClass('d-none');
        } else if (state.sourceImage || hasSide2) {
            var sideNum = state.sourceImage ? '1' : '2';
            if (needsScan) {
                $rescan.removeClass('d-none btn-outline-primary').addClass('btn-primary')
                    .html('<i class="ri-qr-scan-2-line me-1"></i>Scan Side ' + sideNum + ' Only');
            } else {
                $rescan.removeClass('d-none btn-primary').addClass('btn-outline-primary')
                    .html('<i class="ri-qr-scan-2-line me-1"></i>Re-scan');
            }
            $('#vcsSwapSidesBtn').addClass('d-none');
        } else {
            $rescan.addClass('d-none');
            $('#vcsSwapSidesBtn').addClass('d-none');
        }
        return c1;
    }

    /**
     * Create a preprocessed offscreen canvas with quiet padding for OCR.
     * mode: 'enhanced' (global stretch), 'raw' (grayscale), or 'adaptive' (local illumination normalization for damaged/shadowed/creased cards).
     */
    function buildOcrCanvas(sourceCanvas, mode) {
        var w = sourceCanvas.width;
        var h = sourceCanvas.height;
        var maxTarget = isMobileBrowser() ? 1400 : 1900;
        var scale = 1;
        if (Math.max(w, h) < 1200) {
            scale = Math.min(2.0, 1200 / Math.max(w, h));
        } else if (Math.max(w, h) > maxTarget) {
            scale = maxTarget / Math.max(w, h);
        }

        var pad = 24;
        var drawW = Math.round(w * scale);
        var drawH = Math.round(h * scale);
        var targetW = drawW + pad * 2;
        var targetH = drawH + pad * 2;
        var ocrCanvas = document.createElement('canvas');
        ocrCanvas.width = targetW;
        ocrCanvas.height = targetH;
        var ctx = ocrCanvas.getContext('2d');
        var invert = $('#vcsInvertCheck').is(':checked');
        ctx.fillStyle = invert ? '#111827' : '#ffffff';
        ctx.fillRect(0, 0, targetW, targetH);
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(sourceCanvas, pad, pad, drawW, drawH);

        var resolvedMode = mode;
        if (typeof mode === 'boolean') {
            resolvedMode = mode ? 'enhanced' : 'raw';
        } else if (!mode) {
            resolvedMode = $('#vcsEnhanceCheck').is(':checked') ? 'enhanced' : 'raw';
        }

        var imgData = ctx.getImageData(0, 0, targetW, targetH);
        var d = imgData.data;
        var totalPx = targetW * targetH;
        var grays = new Float32Array(totalPx);
        var p, i;

        for (p = 0; p < totalPx; p++) {
            i = p * 4;
            var g = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
            grays[p] = invert ? (255 - g) : g;
        }

        if (resolvedMode === 'adaptive') {
            // Light 3x3 Gaussian-like denoise before illumination correction so speckle noise on damaged cards vanishes
            var smoothGray = new Float32Array(totalPx);
            var gx, gy, y, x;
            for (y = 0; y < targetH; y++) {
                var ym = y > 0 ? y - 1 : 0;
                var yp = y < targetH - 1 ? y + 1 : targetH - 1;
                for (x = 0; x < targetW; x++) {
                    var xm = x > 0 ? x - 1 : 0;
                    var xp = x < targetW - 1 ? x + 1 : targetW - 1;
                    smoothGray[y * targetW + x] = (
                        grays[ym * targetW + xm] + 2 * grays[ym * targetW + x] + grays[ym * targetW + xp] +
                        2 * grays[y * targetW + xm] + 4 * grays[y * targetW + x] + 2 * grays[y * targetW + xp] +
                        grays[yp * targetW + xm] + 2 * grays[yp * targetW + x] + grays[yp * targetW + xp]
                    ) / 16;
                }
            }

            // Flat-field local illumination normalization removes fold shadows, stains, and glare
            var cols = 14;
            var rows = 10;
            var cellW = targetW / cols;
            var cellH = targetH / rows;
            var gridBg = new Float32Array(cols * rows);

            for (gy = 0; gy < rows; gy++) {
                var y0 = Math.floor(gy * cellH);
                var y1 = Math.min(targetH, Math.ceil((gy + 1) * cellH));
                for (gx = 0; gx < cols; gx++) {
                    var x0 = Math.floor(gx * cellW);
                    var x1 = Math.min(targetW, Math.ceil((gx + 1) * cellW));
                    var sumTop = 0, cnt = 0, maxLocal = 0;
                    for (y = y0; y < y1; y += 2) {
                        for (x = x0; x < x1; x += 2) {
                            var val = smoothGray[y * targetW + x];
                            if (val > maxLocal) { maxLocal = val; }
                            sumTop += val;
                            cnt++;
                        }
                    }
                    var meanLocal = cnt ? (sumTop / cnt) : 255;
                    gridBg[gy * cols + gx] = Math.max(70, meanLocal * 0.2 + maxLocal * 0.8);
                }
            }

            // Smooth grid to avoid block seams
            var smoothBg = new Float32Array(cols * rows);
            for (gy = 0; gy < rows; gy++) {
                for (gx = 0; gx < cols; gx++) {
                    var acc = 0, n = 0;
                    for (var dy = -1; dy <= 1; dy++) {
                        for (var dx = -1; dx <= 1; dx++) {
                            var ny = gy + dy, nx = gx + dx;
                            if (ny >= 0 && ny < rows && nx >= 0 && nx < cols) {
                                acc += gridBg[ny * cols + nx];
                                n++;
                            }
                        }
                    }
                    smoothBg[gy * cols + gx] = acc / n;
                }
            }

            for (y = 0; y < targetH; y++) {
                var fy = Math.min(rows - 1.001, Math.max(0, (y / targetH) * rows - 0.5));
                var iy0 = Math.floor(fy), iy1 = Math.min(rows - 1, iy0 + 1), ty = fy - iy0;
                for (x = 0; x < targetW; x++) {
                    var fx = Math.min(cols - 1.001, Math.max(0, (x / targetW) * cols - 0.5));
                    var ix0 = Math.floor(fx), ix1 = Math.min(cols - 1, ix0 + 1), tx = fx - ix0;
                    var b00 = smoothBg[iy0 * cols + ix0];
                    var b10 = smoothBg[iy0 * cols + ix1];
                    var b01 = smoothBg[iy1 * cols + ix0];
                    var b11 = smoothBg[iy1 * cols + ix1];
                    var localBg = (b00 * (1 - tx) + b10 * tx) * (1 - ty) + (b01 * (1 - tx) + b11 * tx) * ty;

                    var pix = smoothGray[y * targetW + x];
                    var normVal = Math.min(255, (pix / Math.max(40, localBg)) * 255);
                    var out = normVal >= 198
                        ? 255
                        : (normVal <= 110 ? 0 : Math.round(((normVal - 110) / 88) * 235));
                    var idx = (y * targetW + x) * 4;
                    d[idx] = d[idx + 1] = d[idx + 2] = out;
                }
            }
        } else if (resolvedMode === 'enhanced') {
            var minL = 255;
            var maxL = 0;
            for (p = 0; p < totalPx; p++) {
                if (grays[p] < minL) { minL = grays[p]; }
                if (grays[p] > maxL) { maxL = grays[p]; }
            }
            var range = Math.max(30, maxL - minL);
            for (p = 0; p < totalPx; p++) {
                var norm = ((grays[p] - minL) / range) * 255;
                var boosted = norm < 128
                    ? Math.max(0, norm * 0.85)
                    : Math.min(255, 128 + (norm - 128) * 1.25);
                i = p * 4;
                d[i] = d[i + 1] = d[i + 2] = boosted;
            }
        } else {
            for (p = 0; p < totalPx; p++) {
                i = p * 4;
                d[i] = d[i + 1] = d[i + 2] = grays[p];
            }
        }

        ctx.putImageData(imgData, 0, 0);
        return ocrCanvas;
    }

    /**
     * Estimate dominant text-line angle via 2D edge projection profiles so tilted/vertical cards
     * can be deskewed and scanned from any angle.
     */
    function estimateCandidateAngles(src, baseRotation) {
        var normBase = ((baseRotation % 360) + 360) % 360;
        var fallback = [normBase, (normBase + 90) % 360, (normBase + 270) % 360, (normBase + 180) % 360];

        try {
            var srcW = src.videoWidth || src.naturalWidth || src.width;
            var srcH = src.videoHeight || src.naturalHeight || src.height;
            if (!srcW || !srcH) {
                return fallback;
            }

            var probe = document.createElement('canvas');
            var maxDim = 220;
            var scale = Math.min(1, maxDim / Math.max(srcW, srcH));
            var pw = Math.max(32, Math.round(srcW * scale));
            var ph = Math.max(32, Math.round(srcH * scale));
            probe.width = pw;
            probe.height = ph;
            var pctx = probe.getContext('2d');
            pctx.drawImage(src, 0, 0, pw, ph);

            var data = pctx.getImageData(0, 0, pw, ph).data;
            var rawGray = new Float32Array(pw * ph);
            var gray = new Float32Array(pw * ph);
            var x, y, idx;
            for (y = 0; y < ph; y++) {
                for (x = 0; x < pw; x++) {
                    idx = (y * pw + x) * 4;
                    rawGray[y * pw + x] = 0.299 * data[idx] + 0.587 * data[idx + 1] + 0.114 * data[idx + 2];
                }
            }
            // Light blur suppresses camera grain & stains when estimating text tilt angle
            for (y = 1; y < ph - 1; y++) {
                for (x = 1; x < pw - 1; x++) {
                    gray[y * pw + x] = (
                        rawGray[(y - 1) * pw + x] + rawGray[(y + 1) * pw + x] +
                        rawGray[y * pw + x - 1] + rawGray[y * pw + x + 1] + 2 * rawGray[y * pw + x]
                    ) / 6;
                }
            }

            var cx = pw / 2;
            var cy = ph / 2;
            var pts = [];
            var mx = Math.max(2, Math.floor(pw * 0.06));
            var my = Math.max(2, Math.floor(ph * 0.06));
            for (y = my; y < ph - my; y++) {
                for (x = mx; x < pw - mx; x++) {
                    var gx = Math.abs(gray[y * pw + x + 1] - gray[y * pw + x - 1]);
                    var gy = Math.abs(gray[(y + 1) * pw + x] - gray[(y - 1) * pw + x]);
                    var g = gx + gy;
                    if (g > 55) {
                        pts.push(x - cx, y - cy, Math.min(255, g));
                    }
                }
            }

            if (pts.length < 60) {
                return fallback;
            }

            var diag = Math.ceil(Math.sqrt(pw * pw + ph * ph)) + 6;
            var halfDiag = Math.floor(diag / 2);
            var rowSum = new Float32Array(diag);
            var colSum = new Float32Array(diag);

            function evalAngle(deg) {
                var rad = (deg * Math.PI) / 180;
                var s = Math.sin(rad);
                var c = Math.cos(rad);
                rowSum.fill(0);
                colSum.fill(0);
                // Bilinear splatting eliminates integer-grid aliasing spikes at 0 and 45 deg
                for (var p = 0; p < pts.length; p += 3) {
                    var px = pts[p];
                    var py = pts[p + 1];
                    var w = pts[p + 2];
                    var rxF = px * c - py * s + halfDiag;
                    var ryF = px * s + py * c + halfDiag;
                    var rx0 = Math.floor(rxF), fx = rxF - rx0;
                    var ry0 = Math.floor(ryF), fy = ryF - ry0;
                    if (ry0 >= 0 && ry0 + 1 < diag) {
                        rowSum[ry0] += w * (1 - fy);
                        rowSum[ry0 + 1] += w * fy;
                    }
                    if (rx0 >= 0 && rx0 + 1 < diag) {
                        colSum[rx0] += w * (1 - fx);
                        colSum[rx0 + 1] += w * fx;
                    }
                }
                var hScore = 0;
                var vScore = 0;
                for (var b = 1; b < diag; b++) {
                    var hd = rowSum[b] - rowSum[b - 1];
                    var vd = colSum[b] - colSum[b - 1];
                    hScore += hd * hd;
                    vScore += vd * vd;
                }
                return { hScore: hScore, vScore: vScore };
            }

            var bestDeg = 0;
            var bestVertical = false;
            var bestVal = -1;
            var d;

            for (d = -44; d <= 44; d += 4) {
                var ev = evalAngle(d);
                if (ev.hScore > bestVal) {
                    bestVal = ev.hScore;
                    bestDeg = d;
                    bestVertical = false;
                }
                if (ev.vScore > bestVal) {
                    bestVal = ev.vScore;
                    bestDeg = d;
                    bestVertical = true;
                }
            }

            var center = bestDeg;
            for (d = center - 3; d <= center + 3; d += 1) {
                var ev2 = evalAngle(d);
                var val = bestVertical ? ev2.vScore : ev2.hScore;
                if (val > bestVal) {
                    bestVal = val;
                    bestDeg = d;
                }
            }

            if (Math.abs(bestDeg) <= 2) {
                bestDeg = 0;
            }

            var baseAlign = ((bestDeg % 360) + 360) % 360;
            var ordered = bestVertical
                ? [(baseAlign + 90) % 360, (baseAlign + 270) % 360, baseAlign, (baseAlign + 180) % 360]
                : [baseAlign, (baseAlign + 180) % 360, (baseAlign + 90) % 360, (baseAlign + 270) % 360];

            if (bestDeg === 0 && !bestVertical && (normBase === 0 || normBase === 180)) {
                return [normBase, (normBase + 180) % 360, 90, 270];
            }
            return ordered;
        } catch (e) {
            return fallback;
        }
    }

    /**
     * Try detecting a QR code (vCard / MeCard) on the canvas using native BarcodeDetector if available.
     */
    function detectQrVCard(canvas) {
        var deferred = $.Deferred();
        if (!('BarcodeDetector' in window)) {
            deferred.resolve(null);
            return deferred.promise();
        }
        try {
            var detector = new window.BarcodeDetector({ formats: ['qr_code'] });
            detector.detect(canvas).then(function (codes) {
                if (codes && codes.length) {
                    for (var i = 0; i < codes.length; i++) {
                        var raw = (codes[i].rawValue || '').trim();
                        if (/BEGIN:VCARD/i.test(raw) || /^MECARD:/i.test(raw)) {
                            deferred.resolve(raw);
                            return;
                        }
                    }
                }
                deferred.resolve(null);
            }).catch(function () {
                deferred.resolve(null);
            });
        } catch (e) {
            deferred.resolve(null);
        }
        return deferred.promise();
    }

    /**
     * Reconstruct clean OCR text from Tesseract lines/words by dropping low-confidence edge/stamp noise
     * (e.g., colored seals on the right side of a card) while keeping genuine multi-column text.
     */
    function extractCleanTextFromOcrResult(res) {
        var raw = (res && res.data && res.data.text) ? res.data.text : '';
        var lines = (res && res.data && Array.isArray(res.data.lines)) ? res.data.lines : null;
        if (!lines || !lines.length) {
            return raw;
        }
        var outLines = [];
        $.each(lines, function (_, line) {
            var words = Array.isArray(line && line.words) ? line.words : null;
            if (!words || !words.length) {
                var lt = $.trim(line && line.text);
                if (lt) { outLines.push(lt); }
                return;
            }
            var kept = [];
            var prevX1 = null;
            var lineH = (line.bbox && typeof line.bbox.y1 === 'number' && typeof line.bbox.y0 === 'number')
                ? Math.max(20, line.bbox.y1 - line.bbox.y0)
                : 35;

            $.each(words, function (_, w) {
                var wt = $.trim(w && w.text);
                if (!wt) { return; }
                var conf = typeof w.confidence === 'number' ? w.confidence : 80;
                var x0 = (w.bbox && typeof w.bbox.x0 === 'number') ? w.bbox.x0 : 0;
                var x1 = (w.bbox && typeof w.bbox.x1 === 'number') ? w.bbox.x1 : x0;
                var gap = prevX1 !== null ? (x0 - prevX1) : 0;

                // Drop isolated stray symbol/low-confidence noise
                if (conf < 48 && wt.replace(/[^a-zA-Z0-9]/g, '').length <= 3) {
                    return;
                }
                // Drop trailing seal/stamp fragments separated by a horizontal gap
                if (kept.length > 0 && gap > Math.max(85, lineH * 1.35) && (conf < 82 || /^[a-zA-Z]{1,3}[?~|*]*$/.test(wt) || /^[^a-zA-Z0-9]+$/.test(wt))) {
                    return;
                }
                kept.push(wt);
                prevX1 = x1;
            });

            var joined = $.trim(kept.join(' ').replace(/\s+[~|?]+\s*$/, ''));
            if (joined && joined.replace(/[^a-zA-Z0-9]/g, '').length >= 1) {
                outLines.push(joined);
            }
        });

        return outLines.length ? outLines.join('\n') : raw;
    }

    /**
     * Score an OCR result so auto-orientation can choose the upright card angle.
     */
    function scoreOcrCandidate(text, confidence, parsed) {
        var score = Number(confidence) || 0;
        if (parsed.email) { score += 45; }
        if (parsed.mobile) { score += 45; }
        if (parsed.company) { score += 20; }
        if (parsed.name) { score += 15; }
        if (!$.trim(text)) { score -= 100; }
        return score;
    }

    /**
     * Run OCR across candidate angles on an arbitrary sourceImage and return the best upright candidate.
     */
    function recognizeBestOrientation(worker, srcImg, candidateAngles, onAngleProgress, ocrMode) {
        var deferred = $.Deferred();
        var offscreen = document.createElement('canvas');
        var bg = $('#vcsInvertCheck').is(':checked') ? '#111827' : '#ffffff';
        var best = null;
        var idx = 0;

        function next() {
            if (idx >= candidateAngles.length) {
                deferred.resolve(best);
                return;
            }
            var angle = candidateAngles[idx];
            idx++;
            var rendered = renderSourceAtAngle(srcImg, angle, offscreen, bg);
            if (!rendered) {
                next();
                return;
            }
            if (typeof onAngleProgress === 'function') {
                onAngleProgress(idx, candidateAngles.length, angle);
            }
            var ocrCanvas = buildOcrCanvas(rendered, ocrMode);
            worker.recognize(ocrCanvas).then(function (res) {
                var t = extractCleanTextFromOcrResult(res);
                var conf = (res && res.data && typeof res.data.confidence === 'number') ? res.data.confidence : 0;
                var words = (res && res.data && Array.isArray(res.data.words)) ? res.data.words : [];
                var parsed = parseCardText(t);
                var score = scoreOcrCandidate(t, conf, parsed);
                var cand = { rotation: angle, text: t, confidence: conf, words: words, parsed: parsed, score: score };
                if (!best || score > best.score) {
                    best = cand;
                }
                if (parsed.email && parsed.mobile && conf >= 65) {
                    deferred.resolve(best);
                } else {
                    setTimeout(next, 15);
                }
            }, function () {
                setTimeout(next, 15);
            });
        }

        setTimeout(next, 10);
        return deferred.promise();
    }

    /**
     * Run an extra OCR pass with explicit mode ('raw' or 'adaptive') at the chosen upright angle.
     */
    function runExtraOcrPass(worker, srcImg, uprightAngle, mode) {
        var deferred = $.Deferred();
        try {
            var offscreen = document.createElement('canvas');
            var bg = $('#vcsInvertCheck').is(':checked') ? '#111827' : '#ffffff';
            var rendered = renderSourceAtAngle(srcImg, uprightAngle, offscreen, bg);
            if (!rendered) {
                deferred.resolve(null);
                return deferred.promise();
            }
            var ocrCanvas = buildOcrCanvas(rendered, mode);
            worker.recognize(ocrCanvas).then(function (res) {
                var t = extractCleanTextFromOcrResult(res);
                var conf = (res && res.data && typeof res.data.confidence === 'number') ? res.data.confidence : 0;
                deferred.resolve({
                    mode: mode,
                    text: t,
                    confidence: conf,
                    words: (res && res.data && Array.isArray(res.data.words)) ? res.data.words : [],
                    parsed: parseCardText(t)
                });
            }, function () {
                deferred.resolve(null);
            });
        } catch (e) {
            deferred.resolve(null);
        }
        return deferred.promise();
    }

    /**
     * Run second independent verification pass (raw or enhanced) when Dual-Verify is enabled.
     */
    function runSecondVerificationPass(worker, srcImg, uprightAngle) {
        if (!$('#vcsDualVerifyCheck').is(':checked')) {
            return $.Deferred().resolve(null).promise();
        }
        var mode = $('#vcsEnhanceCheck').is(':checked') ? 'raw' : 'enhanced';
        return runExtraOcrPass(worker, srcImg, uprightAngle, mode);
    }

    /**
     * Read available ISD codes from the visitor form's #isdcode dropdown.
     */
    function getAvailableIsdCodes() {
        var codes = [];
        $('#isdcode option').each(function () {
            var val = $.trim($(this).val());
            if (val) {
                codes.push(val);
            }
        });
        codes.sort(function (a, b) {
            return b.length - a.length;
        });
        return codes;
    }

    /**
     * Split a phone string into { isd, mobile } matched against #isdcode options.
     */
    function normalizePhone(rawPhone, availableCodes) {
        var hadPlus = /^\s*\+/.test(rawPhone);
        var digits = String(rawPhone || '').replace(/\D/g, '');
        if (digits.length < 7 || digits.length > 15) {
            return null;
        }

        var defaultIsd = $('#isdcode').val() || '91';
        var isd = defaultIsd;
        var mobile = digits;

        if (hadPlus || digits.indexOf('00') === 0) {
            var clean = digits.indexOf('00') === 0 ? digits.slice(2) : digits;
            for (var i = 0; i < availableCodes.length; i++) {
                var codeDigits = availableCodes[i].replace(/\D/g, '');
                if (codeDigits && clean.indexOf(codeDigits) === 0 && (clean.length - codeDigits.length) >= 7) {
                    isd = availableCodes[i];
                    mobile = clean.slice(codeDigits.length).replace(/^0+/, '');
                    return { isd: isd, mobile: mobile };
                }
            }
            mobile = clean;
        } else if (digits.length === 12 && digits.indexOf('91') === 0 && /^[6-9]/.test(digits.slice(2))) {
            isd = '91';
            mobile = digits.slice(2);
        } else if (digits.length === 11 && digits.charAt(0) === '0' && /^[6-9]/.test(digits.slice(1))) {
            isd = '91';
            mobile = digits.slice(1);
        } else if (digits.length === 10 && /^[6-9]/.test(digits)) {
            isd = '91';
            mobile = digits;
        }

        return { isd: isd, mobile: mobile };
    }

    /**
     * Parse vCard or MeCard payloads into normalized visitor fields.
     */
    function parseStructuredCard(text, availableCodes) {
        var data = {
            name: '',
            company: '',
            isd: $('#isdcode').val() || '91',
            mobile: '',
            phones: [],
            email: '',
            notes: '',
            rawText: text
        };

        if (/BEGIN:VCARD/i.test(text)) {
            var unfolded = text.replace(/\r?\n[ \t]/g, '');
            var lines = unfolded.split(/\r?\n/);
            $.each(lines, function (_, line) {
                var idx = line.indexOf(':');
                if (idx === -1) {
                    return;
                }
                var keyPart = line.slice(0, idx).toUpperCase();
                var val = $.trim(line.slice(idx + 1)).replace(/\\,/g, ',').replace(/\\;/g, ';');
                var key = keyPart.split(';')[0];

                if (key === 'FN' && !data.name) {
                    data.name = val;
                } else if (key === 'N' && !data.name) {
                    var parts = val.split(';');
                    data.name = $.trim([parts[1] || '', parts[0] || ''].join(' '));
                } else if (key === 'ORG' && !data.company) {
                    data.company = val.split(';')[0];
                } else if (key === 'EMAIL' && !data.email) {
                    data.email = val;
                } else if (key === 'TEL') {
                    var norm = normalizePhone(val, availableCodes);
                    if (norm) {
                        var isCell = /CELL|MOBILE|IPHONE|WORK/i.test(keyPart) && !/FAX/i.test(keyPart);
                        norm.score = /FAX/i.test(keyPart) ? -100 : (isCell ? 50 : 10);
                        data.phones.push(norm);
                    }
                } else if ((key === 'TITLE' || key === 'URL') && val) {
                    data.notes = data.notes ? (data.notes + ' | ' + val) : val;
                }
            });
        } else if (/^MECARD:/i.test(text)) {
            var body = text.replace(/^MECARD:/i, '');
            $.each(body.split(';'), function (_, field) {
                var c = field.indexOf(':');
                if (c === -1) {
                    return;
                }
                var k = field.slice(0, c).toUpperCase();
                var v = $.trim(field.slice(c + 1));
                if (k === 'N' && !data.name) {
                    var nParts = v.split(',');
                    data.name = nParts.length > 1 ? $.trim(nParts[1] + ' ' + nParts[0]) : v;
                } else if (k === 'ORG' && !data.company) {
                    data.company = v;
                } else if (k === 'EMAIL' && !data.email) {
                    data.email = v;
                } else if (k === 'TEL') {
                    var p = normalizePhone(v, availableCodes);
                    if (p) {
                        p.score = 30;
                        data.phones.push(p);
                    }
                } else if (k === 'URL' && v) {
                    data.notes = data.notes ? (data.notes + ' | ' + v) : v;
                }
            });
        }

        if (data.phones.length) {
            data.phones.sort(function (a, b) { return b.score - a.score; });
            data.isd = data.phones[0].isd;
            data.mobile = data.phones[0].mobile;
        }

        return data;
    }

    /**
     * Parse raw OCR visiting card text into structured visitor fields.
     */
    function parseCardText(rawText) {
        var text = String(rawText || '').replace(/\r/g, '\n');
        var availableCodes = getAvailableIsdCodes();

        if (/BEGIN:VCARD/i.test(text) || /^MECARD:/i.test($.trim(text))) {
            return parseStructuredCard(text, availableCodes);
        }

        var result = {
            name: '',
            company: '',
            isd: $('#isdcode').val() || '91',
            mobile: '',
            phones: [],
            email: '',
            notes: '',
            rawText: text
        };

        var healedForEmail = text
            .replace(/\s*(?:@|\[\s*at\s*\]|\(\s*at\s*\))\s*/gi, '@')
            .replace(/@([a-zA-Z0-9\-]+)\s*[.,]\s*([a-zA-Z]{2,})/g, '@$1.$2');
        var emailMatches = healedForEmail.match(/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/g);
        if (emailMatches && emailMatches.length) {
            result.email = emailMatches[0].toLowerCase();
        }

        var urlMatches = text.match(/(?:https?:\/\/|www\.)[a-zA-Z0-9\-]+(?:\.[a-zA-Z0-9\-]+)+(?:\/[^\s,;]*)?/gi);
        var website = urlMatches && urlMatches.length ? urlMatches[0] : '';

        var lines = $.map(text.split('\n'), function (l) {
            var cleaned = $.trim(l.replace(/[|•·]+/g, '  '));
            if (!cleaned || /^---\s*SIDE\s*[12]\b.*---$/i.test(cleaned)) {
                return null;
            }
            return cleaned;
        });

        var seenMobiles = {};
        $.each(lines, function (_, line) {
            if (/\b(gst|gstin|cin|pan|tan|iso)\b/i.test(line) && !/\b(mob|mobile|tel|ph|phone|cell|whatsapp)\b/i.test(line)) {
                return;
            }
            var segments = line.split(/\s{2,}|[,;/]+(?=\s*(?:m|mob|mobile|t|tel|o|off|office|f|fax|ph|phone|w|whatsapp|\+?\d))/i);
            $.each(segments, function (_, seg) {
                var isFax = /\b(f|fax)\b\s*[:.\-]?/i.test(seg);
                var isMobileLabel = /\b(m|mob|mobile|cell|whatsapp|wa|hp)\b\s*[:.\-]?/i.test(seg);
                var isOfficeLabel = /\b(t|tel|o|off|office|landline|direct)\b\s*[:.\-]?/i.test(seg);

                // Heal damaged OCR digit confusions (O->0, I/l->1, S->5, B->8, Z->2) only inside labeled phone segments
                var phoneSeg = seg;
                if (isMobileLabel || isOfficeLabel || /\+\s*[\dOlI]{1,3}/.test(seg)) {
                    phoneSeg = seg.replace(/(?:m|mob|mobile|cell|whatsapp|wa|hp|t|tel|o|off|office|ph|phone)\s*[:.\-]?\s*(.+)$/i, function (all, rhs) {
                        var fixedRhs = rhs.replace(/[Oo]/g, '0').replace(/[Il|]/g, '1').replace(/B/g, '8').replace(/S/g, '5').replace(/Z/g, '2');
                        return all.replace(rhs, fixedRhs);
                    });
                }

                var phoneMatches = phoneSeg.match(/(?:\+|00)?[\d][\d\s\-().]{6,18}\d/g);
                if (!phoneMatches) {
                    return;
                }
                $.each(phoneMatches, function (_, match) {
                    var norm = normalizePhone(match, availableCodes);
                    if (!norm || seenMobiles[norm.mobile]) {
                        return;
                    }
                    if (norm.mobile.length < 8 && !isMobileLabel) {
                        return;
                    }
                    seenMobiles[norm.mobile] = true;
                    var score = 0;
                    if (isFax) { score -= 100; }
                    if (isMobileLabel) { score += 50; }
                    if (isOfficeLabel) { score -= 10; }
                    if (/^[6-9]\d{9}$/.test(norm.mobile)) { score += 30; }
                    if (/\+/.test(match)) { score += 10; }
                    norm.score = score;
                    result.phones.push(norm);
                });
            });
        });

        if (result.phones.length) {
            result.phones.sort(function (a, b) { return b.score - a.score; });
            result.isd = result.phones[0].isd;
            result.mobile = result.phones[0].mobile;
        }

        var emailLocalTokens = [];
        var emailDomainRoot = '';
        if (result.email) {
            var eParts = result.email.split('@');
            emailLocalTokens = $.grep(eParts[0].split(/[._\-0-9]+/), function (t) { return t.length >= 3; });
            var dom = (eParts[1] || '').split('.')[0];
            if (dom && !/^(gmail|yahoo|outlook|hotmail|icloud|live|rediffmail|protonmail|ymail)$/.test(dom)) {
                emailDomainRoot = dom;
            }
        }

        var companyRegex = /\b(pvt|private|ltd|limited|llp|inc|corp|corporation|llc|gmbh|company|solutions|technologies|technology|tech|systems|services|enterprises|enterprise|industries|industry|group|associates|consultants|consulting|studio|studios|agency|traders|trading|exports|imports|infra|logistics|pharma|healthcare|labs|designs|digital|media|works|manufacturers|builders|developers|motors|electricals|electronics|international|global|ventures|creation|creations|prints|printers|packaging|plastics|engineering|engineers|financial|finserv|advisory|capital|wealth|assets)\b/i;
        var serviceTaglineRegex = /\b(advisory|equity|forex|debt|ipo|pre-ipo|real\s*estate|taxation|audit|insurance|loans|mutual\s*funds|investments|portfolio|wealth\s*management|strategy|supply\s*chain|turnkey|bespoke)\b/i;
        var degreeRegex = /\b(m\.?\s*a\.?|b\.?\s*a\.?|ll\.?\s*b\.?|ll\.?\s*m\.?|b\.?\s*com\.?|m\.?\s*com\.?|b\.?\s*sc\.?|m\.?\s*sc\.?|b\.?\s*e\.?|b\.?\s*tech\.?|m\.?\s*tech\.?|m\.?\s*b\.?\s*a\.?|m\.?\s*b\.?\s*b\.?\s*s\.?|b\.?\s*d\.?\s*s\.?|ph\.?\s*d\.?|c\.?\s*a\.?|c\.?\s*s\.?|i\.?\s*c\.?\s*w\.?\s*a\.?)\b/i;
        var designationRegex = /\b(ceo|cto|cfo|coo|cmo|md|vp|director|founder|co-founder|partner|proprietor|owner|manager|head|lead|executive|engineer|architect|consultant|specialist|officer|president|chairman|secretary|coordinator|analyst|designer|developer|sales|marketing|business\s+development|general\s+manager|regional\s+manager|team\s+lead|advocate|notary|lawyer|attorney|solicitor|counsel|high\s+court|supreme\s+court|govt\.?\s*of\s*india|chartered\s+accountant|doctor|physician|surgeon)\b/i;
        var addressRegex = /\b(road|rd\.?|street|st\.?|avenue|ave\.?|floor|flr|plot|sector|phase|block|nagar|colony|park|tower|plaza|complex|bldg|building|opp\.?|near|behind|estate|industrial|midc|gidc|mumbai|delhi|new\s+delhi|bangalore|bengaluru|chennai|pune|hyderabad|ahmedabad|kolkata|surat|jaipur|noida|gurgaon|gurugram|thane|navi\s+mumbai|borivali|goregaon|andheri|bandra|dadar|india|usa|uk|uae|dubai|pin|zip|gst|gstin|cin|pan|res\.?|residence|chs|society|co-?op|mandir|hospital|maidan|lane|marg|chowk|time)\b|\b\d{3}\s?\d{3}\b/i;
        var strongAddressRegex = /^\s*(res\.?(?:\s*\/\s*office)?|residence|office|address|addr|time)\s*[:.\/-]?|\b(chs\s*(?:ltd\.?)?|co-?op\.?\s*society|plot\s*no\.?|near\s+|opp\.?\s+|\d{1,2}\s*[ap]\.?\s*m\.?)\b/i;

        var candidateLines = [];
        $.each(lines, function (idx, line) {
            if (/@/.test(line) || /www\.|https?:\/\//i.test(line)) {
                return;
            }
            var trimmedLine = $.trim(line.replace(/^[\s:|•·,*–—~]+|[\s:|•·,*–—~?]+$/g, ''));
            // Rescue a leading person name when OCR joins left/right columns on the same line (e.g. "AMITA GOYAL 507/508, De Elmas,")
            var splitLeadMatch = trimmedLine.match(/^([A-Za-z.]{2,}(?:\s+[A-Za-z.]{2,}){1,3})\s+\d+[\/,\-]/);
            if (splitLeadMatch && !companyRegex.test(splitLeadMatch[1]) && !addressRegex.test(splitLeadMatch[1]) && !serviceTaglineRegex.test(splitLeadMatch[1])) {
                candidateLines.push({
                    index: idx,
                    text: $.trim(splitLeadMatch[1]),
                    fromSplitColumn: true
                });
            }
            var digitCount = (line.match(/\d/g) || []).length;
            var letterCount = (line.match(/[a-zA-Z]/g) || []).length;
            if (letterCount < 2 || digitCount > letterCount * 0.5) {
                return;
            }
            if (strongAddressRegex.test(line) || (addressRegex.test(line) && !companyRegex.test(line))) {
                return;
            }
            candidateLines.push({
                index: idx,
                text: trimmedLine
            });
        });

        var bestCompany = { text: '', score: -999, index: -1 };
        var bestName = { text: '', score: -999, index: -1 };
        var designations = [];

        $.each(candidateLines, function (_, item) {
            var line = item.text;
            if (!line || line.length < 2) {
                return;
            }
            var lower = line.toLowerCase();
            var words = $.grep(line.split(/\s+/), Boolean);
            var isDegreeLine = degreeRegex.test(line) && words.length <= 5;
            var isDesigLine = designationRegex.test(line) && !companyRegex.test(line);
            var isServiceListLine = serviceTaglineRegex.test(line) || /\s{2,}/.test(line);

            var cScore = 0;
            if (!isDegreeLine && !strongAddressRegex.test(line) && !item.fromSplitColumn && !serviceTaglineRegex.test(line)) {
                if (companyRegex.test(line)) { cScore += 60; }
                if (emailDomainRoot && lower.replace(/[^a-z0-9]/g, '').indexOf(emailDomainRoot) !== -1) { cScore += 55; }
                if (/&|\bco\b/i.test(line) && !isDesigLine) { cScore += 20; }
                if (item.index <= 2) { cScore += 10; }
                if (isDesigLine) { cScore -= 40; }
            }

            if (cScore > bestCompany.score && cScore >= 20) {
                bestCompany = { text: line, score: cScore, index: item.index };
            }

            if ((isDesigLine || isDegreeLine) && words.length <= 7 && designations.length < 3) {
                designations.push(line);
            }

            var nScore = 0;
            // Strip stray trailing 1-char digit/symbol noise from nearby stamp (e.g. "H.L. GUPTA 3")
            var nameCandidateLine = $.trim(line.replace(/\s+[0-9|~?*•]+$/g, ''));
            var cleanName = nameCandidateLine.replace(/^(mr|mrs|ms|miss|dr|prof|er|adv|ca)\.?\s+/i, '');
            var nameWords = $.grep(cleanName.split(/\s+/), Boolean);
            if (!companyRegex.test(nameCandidateLine) && !designationRegex.test(nameCandidateLine) && !isDegreeLine && !addressRegex.test(nameCandidateLine) && !serviceTaglineRegex.test(nameCandidateLine)) {
                if (nameWords.length >= 2 && nameWords.length <= 4) {
                    nScore += 35;
                } else if (nameWords.length === 1 && nameWords[0].length >= 4) {
                    nScore += 10;
                } else {
                    nScore -= 20;
                }
                if (isServiceListLine && !item.fromSplitColumn) {
                    nScore -= 40;
                }
                var titleCaseWords = 0;
                var hasInitialsToken = false;
                var allShortUpper = nameWords.length >= 2;
                $.each(nameWords, function (_, w) {
                    if (/^[A-Z][a-zA-Z.']+$/.test(w)) {
                        titleCaseWords++;
                    }
                    if (/^(?:[A-Z]\.){1,3}$/.test(w)) {
                        hasInitialsToken = true;
                    }
                    if (!/^[A-Z]{1,2}$/.test(w)) {
                        allShortUpper = false;
                    }
                });
                if (allShortUpper) {
                    nScore -= 45;
                }
                if (hasInitialsToken && nameWords.length >= 2 && nameWords.length <= 3) {
                    nScore += 25;
                }
                if (titleCaseWords === nameWords.length && nameWords.length >= 2) {
                    nScore += 20;
                }
                if (/^(mr|mrs|ms|miss|dr|prof|er|adv|ca)\.?\s+/i.test(nameCandidateLine)) {
                    nScore += 20;
                }
                if (item.index <= 3) {
                    nScore += 10;
                }
                $.each(emailLocalTokens, function (_, tok) {
                    if (lower.indexOf(tok) !== -1) {
                        nScore += 55;
                    }
                });
                if (/[0-9|\/\\]/.test(nameCandidateLine)) {
                    nScore -= 40;
                }
            } else {
                nScore -= 50;
            }

            if (nScore > bestName.score && nScore >= 20) {
                bestName = { text: nameCandidateLine, score: nScore, index: item.index };
            }
        });

        // Prepend short brand line above company if it matches email domain root (e.g. "GLASBA" above "FINANCIAL SERVICES")
        if (bestCompany.index > 0) {
            var prevLineRaw = lines[bestCompany.index - 1] || '';
            var prevCompact = prevLineRaw.replace(/[^a-zA-Z0-9]/g, '').toLowerCase();
            if (prevCompact.length >= 3 && prevCompact.length <= 16 && prevCompact !== normAlphaNum(bestName.text).replace(/\s+/g, '') && emailDomainRoot && emailDomainRoot.indexOf(prevCompact) !== -1 && bestCompany.text.toLowerCase().indexOf(prevCompact) === -1) {
                var spacedCollapsed = /^([A-Z]\s+){2,}[A-Z]$/.test($.trim(prevLineRaw)) ? $.trim(prevLineRaw).replace(/\s+/g, '') : $.trim(prevLineRaw);
                bestCompany.text = spacedCollapsed + ' ' + bestCompany.text;
            }
        }

        if (bestName.index !== -1 && bestName.index === bestCompany.index) {
            if (bestCompany.score >= bestName.score) {
                bestName.text = '';
            } else {
                bestCompany.text = '';
            }
        }

        if (!bestCompany.text && emailDomainRoot) {
            bestCompany.text = emailDomainRoot.charAt(0).toUpperCase() + emailDomainRoot.slice(1);
        }

        result.name = bestName.text;
        result.company = bestCompany.text;

        var noteParts = [];
        if (designations.length) { noteParts.push(designations.join(' | ')); }
        if (website) { noteParts.push(website); }
        result.notes = noteParts.join(' | ');

        return result;
    }

    /**
     * Normalize text for resilient comparisons against what is written on the card.
     */
    function normAlphaNum(s) {
        return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').replace(/\s+/g, ' ').trim();
    }

    /**
     * Compute similarity (0..1) between two short strings via Levenshtein distance.
     */
    function stringSimilarity(a, b) {
        a = String(a || '');
        b = String(b || '');
        if (!a && !b) { return 1; }
        if (!a || !b) { return 0; }
        if (a === b) { return 1; }
        var m = a.length, n = b.length;
        var dp = [];
        var i, j;
        for (i = 0; i <= m; i++) { dp[i] = [i]; }
        for (j = 0; j <= n; j++) { dp[0][j] = j; }
        for (i = 1; i <= m; i++) {
            for (j = 1; j <= n; j++) {
                var cost = a.charAt(i - 1) === b.charAt(j - 1) ? 0 : 1;
                dp[i][j] = Math.min(dp[i - 1][j] + 1, dp[i][j - 1] + 1, dp[i - 1][j - 1] + cost);
            }
        }
        return 1 - dp[m][n] / Math.max(m, n);
    }

    /**
     * Reconcile fields across Pass 1, Pass 2, and optional Adaptive Pass 3 (damaged-card recovery).
     */
    function reconcileCardPasses(p1, p2, p3) {
        var passes = $.grep([p1, p2, p3], Boolean);
        if (!passes.length) {
            return { name: '', company: '', isd: $('#isdcode').val() || '91', mobile: '', email: '', notes: '', phones: [] };
        }
        var merged = {
            name: '',
            company: '',
            isd: $('#isdcode').val() || '91',
            mobile: '',
            email: '',
            notes: '',
            phones: []
        };

        // Prefer consensus or cleanest value (for name, reward tokens confirmed across passes rather than extra trailing noise)
        function pickBestText(key) {
            var counts = {};
            var tokenFreq = {};
            $.each(passes, function (_, p) {
                var val = $.trim(p && p[key]);
                if (!val) { return; }
                var norm = normAlphaNum(val);
                counts[norm] = (counts[norm] || 0) + 1;
                var seenTok = {};
                $.each(norm.split(' '), function (_, tk) {
                    if (tk && !seenTok[tk]) {
                        seenTok[tk] = true;
                        tokenFreq[tk] = (tokenFreq[tk] || 0) + 1;
                    }
                });
            });
            var best = '';
            var bestScore = -999;
            $.each(passes, function (_, p) {
                var val = $.trim(p && p[key]);
                if (!val) { return; }
                var norm = normAlphaNum(val);
                var passBonus = typeof p._weight === 'number' ? p._weight : 0;
                var sc = counts[norm] * 90 + passBonus;
                if (key === 'name') {
                    var toks = $.grep(norm.split(' '), Boolean);
                    var multiPassToks = 0, singlePassToks = 0;
                    $.each(toks, function (_, tk) {
                        if ((tokenFreq[tk] || 0) >= 2) { multiPassToks++; }
                        else { singlePassToks++; }
                    });
                    sc += multiPassToks * 35 - singlePassToks * 20;
                } else {
                    sc += Math.min(35, val.length);
                }
                if (key === 'company' && /\b(pvt|ltd|limited|llp|inc|corp|llc|solutions|industries|engineering|technologies|systems|services)\b/i.test(val)) {
                    sc += 45;
                }
                if (sc > bestScore) {
                    bestScore = sc;
                    best = val;
                }
            });
            return best;
        }

        merged.name = pickBestText('name');
        merged.company = pickBestText('company');
        // Combine unique designation/website notes cleanly across passes/sides
        var noteParts = [];
        var seenNotes = {};
        $.each(passes, function (_, p) {
            var rawNote = $.trim(p && p.notes);
            if (!rawNote) { return; }
            $.each(rawNote.split('|'), function (_, seg) {
                var cleanSeg = $.trim(seg);
                var normSeg = normAlphaNum(cleanSeg);
                if (cleanSeg && normSeg && !seenNotes[normSeg]) {
                    seenNotes[normSeg] = true;
                    noteParts.push(cleanSeg);
                }
            });
        });
        merged.notes = noteParts.slice(0, 4).join(' | ');

        // Merge phones & prefer consensus 10-digit/valid mobile
        var phoneMap = {};
        $.each(passes, function (_, p) {
            if (!p) { return; }
            var list = (p.phones && p.phones.length) ? p.phones : (p.mobile ? [{ isd: p.isd, mobile: p.mobile, score: 10 }] : []);
            $.each(list, function (_, ph) {
                var k = (ph.isd || '91') + ':' + ph.mobile;
                if (!phoneMap[k]) {
                    phoneMap[k] = { isd: ph.isd || '91', mobile: ph.mobile, score: (ph.score || 0), hits: 1 };
                } else {
                    phoneMap[k].hits++;
                    phoneMap[k].score = Math.max(phoneMap[k].score, ph.score || 0) + 40;
                }
            });
        });
        $.each(phoneMap, function (_, ph) { merged.phones.push(ph); });
        if (merged.phones.length) {
            merged.phones.sort(function (a, b) { return b.score - a.score; });
            merged.isd = merged.phones[0].isd;
            merged.mobile = merged.phones[0].mobile;
        }

        // Email consensus + cross-check with Name tokens (fixes e.g. tarig -> tariq)
        var emailCounts = {};
        var nameTokens = $.grep(normAlphaNum(merged.name).split(' '), function (t) { return t.length >= 3; });
        var bestEmail = '';
        var bestEmailScore = -1;
        $.each(passes, function (_, p) {
            var em = $.trim(p && p.email).toLowerCase();
            if (!em || !/^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/i.test(em)) { return; }
            emailCounts[em] = (emailCounts[em] || 0) + 1;
            var local = em.split('@')[0];
            var nameHits = 0;
            $.each(nameTokens, function (_, tok) {
                if (local.indexOf(tok) !== -1) { nameHits++; }
            });
            var passBonus = typeof p._weight === 'number' ? p._weight : 0;
            // Full local part (e.g. rohan.deshmukh) outscores single-letter damaged fragments (e.g. h@)
            var localQuality = local.length >= 4 ? Math.min(35, local.length * 2) : -30;
            var sc = emailCounts[em] * 90 + nameHits * 70 + localQuality + passBonus;
            if (sc > bestEmailScore) {
                bestEmailScore = sc;
                bestEmail = em;
            }
        });
        merged.email = bestEmail;
        return merged;
    }

    /**
     * Check whether the scanned image lacks valid visiting card structure (e.g. blank, selfie, meme, unrelated photo).
     */
    function isInvalidVisitingCard(fields, combinedText, ocrWords, isQr) {
        if (isQr) {
            return false;
        }
        var raw = $.trim(combinedText || '');
        var alphaWords = $.grep(raw.split(/\s+/), function (w) {
            var letters = w.replace(/[^a-zA-Z]/g, '');
            return letters.length >= 2;
        });
        var hasMobile = Boolean($.trim(fields.mobile) && String(fields.mobile).replace(/\D/g, '').length >= 7);
        var hasEmail = Boolean($.trim(fields.email) && /^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/i.test($.trim(fields.email)));
        var hasNameOrCompany = Boolean($.trim(fields.name) || $.trim(fields.company));

        var avgWordConf = 0;
        if (Array.isArray(ocrWords) && ocrWords.length) {
            var sum = 0;
            $.each(ocrWords, function (_, w) { sum += (typeof w.confidence === 'number' ? w.confidence : 0); });
            avgWordConf = sum / ocrWords.length;
        }

        // Not a valid visiting card if no phone AND no email were found, or text is essentially unreadable noise
        if (!hasMobile && !hasEmail) {
            return true;
        }
        if (alphaWords.length < 2 && !hasEmail && avgWordConf < 45) {
            return true;
        }
        if (!hasNameOrCompany && !hasEmail && avgWordConf < 40) {
            return true;
        }
        return false;
    }

    /**
     * Self-verify extracted fields against Pass 1, Pass 2, and optional Adaptive Pass 3 (damaged-card recovery).
     */
    function verifyCardDetails(fields, rawText1, pass2, ocrWords, isQr, pass3, canAddSide2) {
        var raw1 = String(rawText1 || '');
        var raw2 = pass2 && pass2.text ? String(pass2.text) : '';
        var raw3 = pass3 && pass3.text ? String(pass3.text) : '';
        var combinedRaw = [raw1, raw2, raw3].join('\n');
        var strippedCombined = combinedRaw.replace(/^---\s*SIDE\s*[12]\b.*---$/gmi, '');
        var p2 = pass2 && pass2.parsed ? pass2.parsed : null;
        var p3 = pass3 && pass3.parsed ? pass3.parsed : null;

        var hasMobileCheck = Boolean($.trim(fields.mobile) && String(fields.mobile).replace(/\D/g, '').length >= 7);
        var hasEmailCheck = Boolean($.trim(fields.email) && /^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/i.test($.trim(fields.email)));
        var alphaWordsCheck = $.grep($.trim(strippedCombined).split(/\s+/), function (w) {
            return w.replace(/[^a-zA-Z]/g, '').length >= 2;
        });
        var avgWordConfCheck = 0;
        if (Array.isArray(ocrWords) && ocrWords.length) {
            var csum = 0;
            $.each(ocrWords, function (_, w) { csum += (typeof w.confidence === 'number' ? w.confidence : 0); });
            avgWordConfCheck = csum / ocrWords.length;
        }
        var awaitingSide2 = Boolean(
            canAddSide2 &&
            !hasMobileCheck &&
            !hasEmailCheck &&
            $.trim(fields.name) &&
            $.trim(fields.company) &&
            alphaWordsCheck.length >= 3 &&
            avgWordConfCheck >= 55
        );

        if (!awaitingSide2 && isInvalidVisitingCard(fields, strippedCombined, ocrWords, isQr)) {
            return {
                overall: 'invalid',
                invalidMessage: 'Not a valid visiting card — please upload a valid visiting card.',
                okCount: 0,
                warnCount: 0,
                missingCount: 4,
                dualPassUsed: Boolean(raw2 || raw3),
                damagedRecovered: Boolean(raw3),
                checks: {
                    name: { status: 'missing', message: 'No valid visiting card detected', pass2Alt: '' },
                    company: { status: 'missing', message: 'No valid visiting card detected', pass2Alt: '' },
                    mobile: { status: 'missing', message: 'No valid phone number found', pass2Alt: '' },
                    email: { status: 'missing', message: 'No valid email found', pass2Alt: '' }
                }
            };
        }

        // Reconcile email across Pass 1/2/3 if another pass matches Name tokens better
        var altEmails = $.grep([p2 && p2.email, p3 && p3.email], Boolean);
        if (fields.email && altEmails.length && fields.name) {
            var nameClean = normAlphaNum(fields.name);
            var bestEm = fields.email;
            var bestHits = 0;
            $.each(nameClean.split(' '), function (_, tok) {
                if (tok.length >= 3 && fields.email.split('@')[0].indexOf(tok) !== -1) { bestHits++; }
            });
            $.each(altEmails, function (_, candEm) {
                var hits = 0;
                $.each(nameClean.split(' '), function (_, tok) {
                    if (tok.length >= 3 && candEm.split('@')[0].indexOf(tok) !== -1) { hits++; }
                });
                if (hits > bestHits) { bestHits = hits; bestEm = candEm; }
            });
            fields.email = bestEm;
        }

        var norm1 = ' ' + normAlphaNum(raw1) + ' ';
        var norm2 = raw2 ? (' ' + normAlphaNum(raw2) + ' ') : '';
        var norm3 = raw3 ? (' ' + normAlphaNum(raw3) + ' ') : '';
        var digits1 = raw1.replace(/\D/g, '');
        var digits2 = raw2.replace(/\D/g, '');
        var digits3 = raw3.replace(/\D/g, '');

        // Map word confidence from Tesseract
        var wordConfs = {};
        if (Array.isArray(ocrWords)) {
            $.each(ocrWords, function (_, w) {
                var key = normAlphaNum(w && w.text);
                if (key) {
                    wordConfs[key] = typeof w.confidence === 'number' ? w.confidence : 80;
                }
            });
        }

        function checkTextField(label, val, pass2Val, pass3Val, required) {
            var v = $.trim(val);
            if (!v) {
                return {
                    status: required ? 'missing' : 'ok',
                    message: required ? (label + ' is missing') : 'Optional',
                    pass2Alt: ''
                };
            }
            if (isQr) {
                return { status: 'ok', message: 'Exact from QR/vCard', pass2Alt: '' };
            }
            var nv = normAlphaNum(v);
            var in1 = nv && norm1.indexOf(' ' + nv + ' ') !== -1;
            var in2 = norm2 && nv && norm2.indexOf(' ' + nv + ' ') !== -1;
            var in3 = norm3 && nv && norm3.indexOf(' ' + nv + ' ') !== -1;
            var passCount = (in1 ? 1 : 0) + (in2 ? 1 : 0) + (in3 ? 1 : 0);

            var tokens = $.grep(nv.split(' '), function (t) { return t.length >= 2; });
            var matchedTokensCombined = 0;
            var normAll = norm1 + norm2 + norm3;
            var lowConfWords = [];
            $.each(tokens, function (_, tok) {
                if (normAll.indexOf(' ' + tok + ' ') !== -1) {
                    matchedTokensCombined++;
                }
                if (typeof wordConfs[tok] === 'number' && wordConfs[tok] < 65 && passCount < 2) {
                    lowConfWords.push(tok + ' (' + Math.round(wordConfs[tok]) + '%)');
                }
            });

            var altCandidate = $.trim(pass3Val || pass2Val || '');
            var pass2Diff = (altCandidate && normAlphaNum(altCandidate) !== nv) ? altCandidate : '';

            if (passCount >= 2 || (in1 && !norm2 && !norm3 && !lowConfWords.length)) {
                return {
                    status: 'ok',
                    message: in3 && !in1 ? 'Recovered & verified (damaged-card pass)' : 'Exact match verified across OCR passes',
                    pass2Alt: ''
                };
            }
            if (tokens.length && matchedTokensCombined === tokens.length && !lowConfWords.length) {
                return { status: 'ok', message: 'Words verified against card text', pass2Alt: '' };
            }
            if (in1 && norm2 && !in2 && !in3) {
                return {
                    status: 'warn',
                    message: pass2Diff ? ('2nd pass read "' + pass2Diff + '"') : 'Not confirmed in 2nd OCR pass — please verify',
                    pass2Alt: pass2Diff
                };
            }
            if (lowConfWords.length) {
                return { status: 'warn', message: 'Low OCR confidence on: ' + lowConfWords.join(', '), pass2Alt: pass2Diff };
            }
            return {
                status: 'warn',
                message: 'Edited or differs from raw card text — confirm spelling',
                pass2Alt: pass2Diff
            };
        }

        function checkMobileField(isd, mob, pass2Isd, pass2Mob, pass3Isd, pass3Mob) {
            var m = String(mob || '').replace(/\D/g, '');
            if (!m) {
                return { status: 'missing', message: 'Mobile number is missing', pass2Alt: '' };
            }
            if (isQr) {
                return { status: 'ok', message: 'Exact from QR/vCard', pass2Alt: '' };
            }
            var full = String(isd || '').replace(/\D/g, '') + m;
            var inD1 = digits1.indexOf(m) !== -1 || (full && digits1.indexOf(full) !== -1);
            var inD2 = digits2 && (digits2.indexOf(m) !== -1 || (full && digits2.indexOf(full) !== -1));
            var inD3 = digits3 && (digits3.indexOf(m) !== -1 || (full && digits3.indexOf(full) !== -1));
            var digitHits = (inD1 ? 1 : 0) + (inD2 ? 1 : 0) + (inD3 ? 1 : 0);
            var lenOk = (String(isd) === '91') ? (m.length === 10) : (m.length >= 7 && m.length <= 15);
            var altMob = String(pass3Mob || pass2Mob || '').replace(/\D/g, '');
            var altIsd = pass3Mob ? pass3Isd : pass2Isd;
            var diff2 = (altMob && altMob !== m) ? ((altIsd ? '+' + altIsd + ' ' : '') + altMob) : '';

            if (!lenOk) {
                return { status: 'warn', message: 'Check digit count (' + m.length + ' digits)', pass2Alt: diff2 };
            }
            if (digitHits >= 2 || (inD1 && !digits2 && !digits3)) {
                return { status: 'ok', message: inD3 && !inD1 ? 'Recovered & verified (damaged-card pass)' : 'Digits verified across OCR passes', pass2Alt: '' };
            }
            if (digitHits === 1 && lenOk) {
                return { status: 'ok', message: 'Digits match card text', pass2Alt: diff2 };
            }
            return { status: 'warn', message: 'Digits differ from OCR text — confirm number', pass2Alt: diff2 };
        }

        function checkEmailField(email, name, pass2Email, pass3Email) {
            var e = $.trim(email).toLowerCase();
            if (!e) {
                return { status: 'ok', message: 'No email on card (optional)', pass2Alt: '' };
            }
            if (!/^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/i.test(e)) {
                return { status: 'warn', message: 'Invalid email format', pass2Alt: pass3Email || pass2Email || '' };
            }
            if (isQr) {
                return { status: 'ok', message: 'Exact from QR/vCard', pass2Alt: '' };
            }
            var flat1 = raw1.toLowerCase().replace(/\s+/g, '');
            var flat2 = raw2.toLowerCase().replace(/\s+/g, '');
            var flat3 = raw3.toLowerCase().replace(/\s+/g, '');
            var in1 = flat1.indexOf(e) !== -1;
            var in2 = flat2 && flat2.indexOf(e) !== -1;
            var in3 = flat3 && flat3.indexOf(e) !== -1;
            var hits = (in1 ? 1 : 0) + (in2 ? 1 : 0) + (in3 ? 1 : 0);
            var altClean = $.trim(pass3Email || pass2Email || '').toLowerCase();
            var diff2 = (altClean && altClean !== e) ? altClean : '';

            var nameHint = '';
            if (name) {
                var localParts = e.split('@')[0].split(/[._\-0-9]+/);
                var nameParts = normAlphaNum(name).split(' ');
                $.each(localParts, function (_, lp) {
                    if (lp.length < 4) { return; }
                    $.each(nameParts, function (_, np) {
                        if (np.length < 4) { return; }
                        var sim = stringSimilarity(lp, np);
                        if (sim >= 0.72 && sim < 1.0) {
                            nameHint = 'Email "' + lp + '" almost matches Name "' + np + '" — verify spelling';
                        }
                    });
                });
            }

            if (nameHint) {
                return { status: 'warn', message: nameHint, pass2Alt: diff2 };
            }
            if (hits >= 2 || (in1 && !flat2 && !flat3)) {
                return { status: 'ok', message: in3 && !in1 ? 'Recovered & verified (damaged-card pass)' : 'Exact match verified across OCR passes', pass2Alt: '' };
            }
            if (hits === 1) {
                return { status: 'ok', message: 'Matches card text', pass2Alt: diff2 };
            }
            if (diff2) {
                return { status: 'warn', message: 'Another pass read "' + diff2 + '"', pass2Alt: diff2 };
            }
            return { status: 'warn', message: 'Differs from OCR text — confirm email', pass2Alt: '' };
        }

        var checks = {
            name: checkTextField('Visitor Name', fields.name, p2 && p2.name, p3 && p3.name, true),
            company: checkTextField('Company Name', fields.company, p2 && p2.company, p3 && p3.company, true),
            mobile: checkMobileField(fields.isd, fields.mobile, p2 && p2.isd, p2 && p2.mobile, p3 && p3.isd, p3 && p3.mobile),
            email: checkEmailField(fields.email, fields.name, p2 && p2.email, p3 && p3.email)
        };

        var warnCount = 0;
        var missingCount = 0;
        var okCount = 0;
        $.each(checks, function (_, c) {
            if (c.status === 'ok') { okCount++; }
            else if (c.status === 'warn') { warnCount++; }
            else { missingCount++; }
        });

        var overall = 'verified';
        if (missingCount > 0) {
            overall = 'missing';
        } else if (warnCount > 0) {
            overall = 'warning';
        }

        return {
            overall: overall,
            awaitingSide2: awaitingSide2,
            invalidMessage: '',
            okCount: okCount,
            warnCount: warnCount,
            missingCount: missingCount,
            dualPassUsed: Boolean(raw2 || raw3) || isQr,
            damagedRecovered: Boolean(raw3),
            checks: checks
        };
    }

    /**
     * Render a compact verification badge span.
     */
    function renderBadgeHtml(checkObj) {
        if (!checkObj) { return ''; }
        if (checkObj.status === 'ok') {
            return '<span class="vcs-vbadge vcs-vbadge-ok" title="' + escHtml(checkObj.message) + '">&#10003; Verified</span>';
        }
        if (checkObj.status === 'warn') {
            return '<span class="vcs-vbadge vcs-vbadge-warn" title="' + escHtml(checkObj.message) + '">&#9888; Check</span>';
        }
        return '<span class="vcs-vbadge vcs-vbadge-err" title="' + escHtml(checkObj.message) + '">&#10007; Missing</span>';
    }

    /**
     * Match best Business Category option value from the visitor form's #category dropdown.
     */
    function matchBusinessCategory($form, rawText) {
        var $cat = $form.find('#category');
        if (!$cat.length) {
            return '';
        }
        var haystack = ' ' + normAlphaNum(rawText) + ' ';
        var exactMatch = '';
        var bestKeywordVal = '';
        var bestKeywordScore = 0;
        var stopWords = { industry: 1, and: 1, the: 1, process: 1, others: 1 };

        $cat.find('option').each(function () {
            var val = $.trim($(this).val());
            var label = normAlphaNum($(this).text());
            if (!val || val === 'Others' || label.length < 4) {
                return;
            }
            if (haystack.indexOf(' ' + label + ' ') !== -1) {
                exactMatch = val;
                return false;
            }
            var words = $.grep(label.split(' '), function (w) { return w.length >= 4 && !stopWords[w]; });
            var hits = 0;
            $.each(words, function (_, w) {
                if (haystack.indexOf(' ' + w) !== -1) {
                    hits++;
                }
            });
            if (hits > 0 && hits >= bestKeywordScore) {
                bestKeywordScore = hits;
                bestKeywordVal = val;
            }
        });

        return exactMatch || bestKeywordVal || '';
    }

    /**
     * Generate a compact PNG thumbnail data URL from a canvas or image at given angle.
     */
    function makeThumbDataUrl(srcImg, angleDeg) {
        try {
            var tmp = document.createElement('canvas');
            var rendered = renderSourceAtAngle(srcImg, angleDeg || 0, tmp, '#ffffff');
            if (!rendered) { return ''; }
            var maxW = 480;
            if (rendered.width <= maxW) {
                return rendered.toDataURL('image/jpeg', 0.88);
            }
            var scale = maxW / rendered.width;
            var small = document.createElement('canvas');
            small.width = Math.round(rendered.width * scale);
            small.height = Math.round(rendered.height * scale);
            small.getContext('2d').drawImage(rendered, 0, 0, small.width, small.height);
            return small.toDataURL('image/jpeg', 0.88);
        } catch (e) {
            return '';
        }
    }

    /**
     * Get the active visitor form jQuery object (#add_visitorform or #add_guestvisitorform).
     */
    function getActiveForm() {
        return $('#add_visitorform, #add_guestvisitorform').first();
    }

    /**
     * Update the single-card verification summary UI.
     */
    function renderSingleVerification(verification) {
        if (!verification) {
            $('#vcsSingleOverallBadge, #vcsBadgeName, #vcsBadgeCompany, #vcsBadgeMobile, #vcsBadgeEmail, #vcsSingleVerifySummary').empty();
            $('#vcsSingleVerifyDetails').addClass('d-none').empty();
            $('#vcsApplyBtn').prop('disabled', false);
            return;
        }
        $('#vcsBadgeName').html(renderBadgeHtml(verification.checks.name));
        $('#vcsBadgeCompany').html(renderBadgeHtml(verification.checks.company));
        $('#vcsBadgeMobile').html(renderBadgeHtml(verification.checks.mobile));
        $('#vcsBadgeEmail').html(renderBadgeHtml(verification.checks.email));

        if (verification.overall === 'invalid') {
            $('#vcsSingleOverallBadge').html('<span class="badge bg-danger">&#10007; Not a Valid Card</span>');
            $('#vcsApplyBtn').prop('disabled', true);
            showAlert(verification.invalidMessage || 'Not a valid visiting card — please upload a valid visiting card.', 'danger');
            $('#vcsSingleVerifyDetails').removeClass('d-none').html('<div class="text-danger fw-semibold fs-12"><i class="ri-error-warning-line me-1"></i>Not a valid visiting card — please upload a valid visiting card.</div>');
            return;
        }

        $('#vcsApplyBtn').prop('disabled', false);
        if (verification.overall === 'verified') {
            $('#vcsSingleOverallBadge').html('<span class="badge bg-success">&#10003; Verified with Card</span>');
        } else if (verification.overall === 'warning') {
            $('#vcsSingleOverallBadge').html('<span class="badge bg-warning text-dark">&#9888; Review Flagged Field(s)</span>');
        } else if (verification.awaitingSide2) {
            $('#vcsSingleOverallBadge').html('<span class="badge bg-info text-dark">Side 1 Read &bull; Upload Side 2 (Back)</span>');
            showAlert('Side 1 scanned! Upload Side 2 (Back) to scan mobile number & email.', 'info');
        } else {
            $('#vcsSingleOverallBadge').html('<span class="badge bg-danger">&#10007; Required Fields Missing</span>');
        }

        var lines = [];
        var labels = { name: 'Name', company: 'Company', mobile: 'Mobile', email: 'Email' };
        $.each(['name', 'company', 'mobile', 'email'], function (_, key) {
            var c = verification.checks[key];
            var icon = c.status === 'ok' ? '<span class="text-success fw-bold">&#10003;</span>' : (c.status === 'warn' ? '<span class="text-warning fw-bold">&#9888;</span>' : '<span class="text-danger fw-bold">&#10007;</span>');
            var altBtn = c.pass2Alt
                ? ' <button type="button" class="btn btn-link btn-sm p-0 fs-11 vcs-use-pass2-single" data-field="' + key + '" data-val="' + escHtml(c.pass2Alt) + '">Use "' + escHtml(c.pass2Alt) + '"</button>'
                : '';
            lines.push('<div>' + icon + ' <strong>' + labels[key] + ':</strong> ' + escHtml(c.message) + altBtn + '</div>');
        });
        $('#vcsSingleVerifyDetails').removeClass('d-none').html('<div class="vcs-verify-list">' + lines.join('') + '</div>');
    }

    /**
     * Populate the single-card modal preview inputs and alternate phone pills.
     */
    function populatePreviewFields(parsed, verification) {
        parsed = parsed || {};
        state.lastParsed = parsed;
        $('#vcsOutName').val(parsed.name || '');
        $('#vcsOutCompany').val(parsed.company || '');
        $('#vcsOutIsd').val(parsed.isd || ($('#isdcode').val() || '91'));
        $('#vcsOutMobile').val(parsed.mobile || '');
        $('#vcsOutEmail').val(parsed.email || '');
        $('#vcsOutNotes').val(parsed.notes || '');

        var $altWrap = $('#vcsAlternatePhones').empty().addClass('d-none');
        if (parsed.phones && parsed.phones.length > 1) {
            $altWrap.removeClass('d-none');
            $('<span class="text-muted fs-11 me-1 align-self-center">Other numbers:</span>').appendTo($altWrap);
            $.each(parsed.phones, function (_, p) {
                $('<button>', {
                    type: 'button',
                    class: 'btn btn-outline-secondary btn-sm py-0 px-2 vcs-phone-pill',
                    text: '+' + p.isd + ' ' + p.mobile
                }).on('click', function () {
                    $('#vcsOutIsd').val(p.isd);
                    $('#vcsOutMobile').val(p.mobile);
                    reverifySingleFields();
                }).appendTo($altWrap);
            });
        }

        autoSizeRawText();
        renderSingleVerification(verification);
    }

    /**
     * Auto-resize Scanned / Pasted Card Text textarea so full card text stays visible without scrolling.
     */
    function autoSizeRawText() {
        var el = $('#vcsRawText').get(0);
        if (!el) { return; }
        el.style.height = 'auto';
        var nextH = Math.min(440, Math.max(165, (el.scrollHeight || 165) + 4));
        el.style.height = nextH + 'px';
    }

    /**
     * Re-run self-verification on the current single-card editor inputs.
     */
    function reverifySingleFields() {
        var active = findCardById(state.activeCardId);
        var fields = {
            name: $('#vcsOutName').val(),
            company: $('#vcsOutCompany').val(),
            isd: $('#vcsOutIsd').val(),
            mobile: $('#vcsOutMobile').val(),
            email: $('#vcsOutEmail').val(),
            notes: $('#vcsOutNotes').val()
        };
        var raw1 = $('#vcsRawText').val();
        if (!$.trim(raw1) && !fields.name && !fields.company && !fields.mobile && !fields.email) {
            renderSingleVerification(null);
            return;
        }
        if (active) {
            active.fields.name = fields.name;
            active.fields.company = fields.company;
            active.fields.isd = fields.isd;
            active.fields.mobile = fields.mobile;
            active.fields.email = fields.email;
            active.fields.notes = fields.notes;
            active.includeNotes = $('#vcsIncludeNotes').is(':checked');
            active.verification = verifyCardDetails(active.fields, raw1, active.combinedPass2 || active.pass2, active.ocrWords, active.isQr, active.combinedPass3 || active.pass3, !(active.side2 && active.side2.sourceImage));
            renderSingleVerification(active.verification);
            updateBatchHeaderStats();
        } else {
            var v = verifyCardDetails(fields, raw1, null, null, false, null);
            renderSingleVerification(v);
        }
    }

    function findCardById(id) {
        for (var i = 0; i < state.cards.length; i++) {
            if (state.cards[i].id === id) {
                return state.cards[i];
            }
        }
        return null;
    }

    /**
     * Switch between 'single' and 'batch' (one-page multi-card review) view modes.
     */
    function switchViewMode(mode) {
        state.viewMode = mode === 'batch' ? 'batch' : 'single';
        if (state.viewMode === 'batch') {
            $('#vcsModalDialog').addClass('vcs-modal-wide');
            $('#vcsSinglePane').addClass('d-none');
            $('#vcsBatchPane').removeClass('d-none');
            $('#vcsTabSingle').removeClass('active');
            $('#vcsTabBatch').addClass('active');
            $('#vcsRotateBtn').addClass('d-none');
            $('#vcsApplyBtn').addClass('d-none');
            $('#vcsApplyNextBtn').toggleClass('d-none', state.cards.length === 0);
            renderBatchCards();
        } else {
            $('#vcsModalDialog').addClass('vcs-modal-wide');
            $('#vcsBatchPane').addClass('d-none');
            $('#vcsSinglePane').removeClass('d-none');
            $('#vcsTabBatch').removeClass('active');
            $('#vcsTabSingle').addClass('active');
            $('#vcsApplyBtn').removeClass('d-none');
            $('#vcsApplyNextBtn').addClass('d-none');
            if (state.sourceImage) {
                $('#vcsRotateBtn').removeClass('d-none');
            }
        }
        updateBatchHeaderStats();
    }

    /**
     * Update header counters, tab visibility, and footer batch summary.
     */
    function updateBatchHeaderStats() {
        var total = state.cards.length;
        $('#vcsBatchCount').text(total);
        if (total > 0) {
            $('#vcsModeTabs').removeClass('d-none');
        } else {
            $('#vcsModeTabs').addClass('d-none');
        }

        var verified = 0, warn = 0, appliedOrSaved = 0;
        $.each(state.cards, function (_, c) {
            if (c.status === 'saved' || c.status === 'applied') { appliedOrSaved++; }
            if (c.verification) {
                if (c.verification.overall === 'verified') { verified++; }
                else { warn++; }
            }
        });

        if (total > 0) {
            $('#vcsHeaderStats').html(
                '<span class="badge bg-secondary-transparent text-dark">' + total + ' Card' + (total > 1 ? 's' : '') + '</span>' +
                '<span class="badge bg-success-transparent text-success">' + verified + ' Verified</span>' +
                (warn ? '<span class="badge bg-warning-transparent text-warning">' + warn + ' Check</span>' : '') +
                (appliedOrSaved ? '<span class="badge bg-primary-transparent text-primary">' + appliedOrSaved + ' Done</span>' : '')
            );
            $('#vcsFooterBatchNote').removeClass('d-none').text(total + ' card(s) in batch • ' + verified + ' verified');
        } else {
            $('#vcsHeaderStats').empty();
            $('#vcsFooterBatchNote').addClass('d-none').text('');
        }
        renderPageBatchBanner();
    }

    /**
     * Build category <option> HTML synced with the page's #category dropdown.
     */
    function buildCategoryOptionsHtml(selectedVal) {
        var $cat = getActiveForm().find('#category');
        var opts = ['<option value="">-- Select Business Category --</option>'];
        $cat.find('option').each(function () {
            var val = $(this).val();
            var text = $(this).text();
            if (!val || val === 'Others') {
                return;
            }
            var sel = (String(val) === String(selectedVal)) ? ' selected' : '';
            opts.push('<option value="' + escHtml(val) + '"' + sel + '>' + escHtml(text) + '</option>');
        });
        return opts.join('');
    }

    /**
     * Render all cards in the One-Page Multi-Card Review container (#vcsBatchList).
     */
    function renderBatchCards() {
        var $list = $('#vcsBatchList').empty();
        if (!state.cards.length) {
            $list.html('<div class="text-center text-muted py-4 border rounded">No cards uploaded yet. Click <strong>Add More Cards</strong> or drag &amp; drop images above.</div>');
            return;
        }

        $.each(state.cards, function (idx, card) {
            var v = card.verification;
            var cardClass = 'vcs-batch-card p-3';
            if (card.status === 'saved') { cardClass += ' vcs-card-saved'; }
            else if (v && v.overall === 'invalid') { cardClass += ' vcs-card-invalid'; }
            else if (v && v.overall === 'verified') { cardClass += ' vcs-card-verified'; }
            else if (v) { cardClass += ' vcs-card-warning'; }

            var isInvalidCard = Boolean(v && v.overall === 'invalid');
            var statusPill = '';
            if (card.status === 'scanning' || card.status === 'queued') {
                statusPill = '<span class="badge bg-info text-dark">' + (card.status === 'scanning' ? 'Scanning...' : 'Queued') + '</span>';
            } else if (card.status === 'saved') {
                statusPill = '<span class="badge bg-primary">&#10003; Saved to Exhibition</span>';
            } else if (isInvalidCard) {
                statusPill = '<span class="badge bg-danger">&#10007; Not Valid — Upload Valid Card</span>';
            } else if (card.status === 'applied') {
                statusPill = '<span class="badge bg-info text-dark">&#10003; Applied to Form</span>';
            } else if (v && v.overall === 'verified') {
                statusPill = '<span class="badge bg-success">&#10003; Verified — Matches Card</span>';
            } else if (v && v.overall === 'warning') {
                statusPill = '<span class="badge bg-warning text-dark">&#9888; Check Highlighted</span>';
            } else if (v && v.awaitingSide2) {
                statusPill = '<span class="badge bg-info text-dark">Side 1 Read &bull; Add Side 2</span>';
            } else if (v && v.overall === 'missing') {
                statusPill = '<span class="badge bg-danger">&#10007; Missing Required</span>';
            }

            var altPhonesHtml = '';
            if (card.parsed && card.parsed.phones && card.parsed.phones.length > 1) {
                var pills = $.map(card.parsed.phones, function (p) {
                    return '<button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 vcs-batch-phone-pill" data-card-id="' + card.id + '" data-isd="' + escHtml(p.isd) + '" data-mobile="' + escHtml(p.mobile) + '">+' + escHtml(p.isd) + ' ' + escHtml(p.mobile) + '</button>';
                });
                altPhonesHtml = '<div class="d-flex flex-wrap gap-1 mt-1"><span class="text-muted fs-11 align-self-center">Alt:</span>' + pills.join('') + '</div>';
            }

            var verifyReasonsHtml = '';
            if (v) {
                var rLines = [];
                var labels = { name: 'Name', company: 'Company', mobile: 'Mobile', email: 'Email' };
                $.each(['name', 'company', 'mobile', 'email'], function (_, k) {
                    var c = v.checks[k];
                    var ic = c.status === 'ok' ? '<span class="text-success">&#10003;</span>' : (c.status === 'warn' ? '<span class="text-warning">&#9888;</span>' : '<span class="text-danger">&#10007;</span>');
                    var useBtn = c.pass2Alt
                        ? ' <button type="button" class="btn btn-link btn-sm p-0 fs-11 vcs-batch-use-pass2" data-card-id="' + card.id + '" data-field="' + k + '" data-val="' + escHtml(c.pass2Alt) + '">Use "' + escHtml(c.pass2Alt) + '"</button>'
                        : '';
                    rLines.push('<div>' + ic + ' <strong>' + labels[k] + ':</strong> ' + escHtml(c.message) + useBtn + '</div>');
                });
                verifyReasonsHtml = isInvalidCard
                    ? '<div class="alert alert-danger py-1 px-2 mt-2 mb-0 fs-11 fw-semibold">Not a valid visiting card — please upload a valid visiting card.</div>'
                    : '<div class="vcs-verify-list mt-2 p-2 rounded bg-light border">' + rLines.join('') + '</div>';
            }

            var p2Show = card.combinedPass2 || card.pass2;
            var pass2Block = '';
            if (p2Show && p2Show.text) {
                pass2Block = [
                    '<div class="col-md-6">',
                    '  <div class="fs-11 fw-semibold text-muted mb-1">OCR Pass 1 (Main)</div>',
                    '  <div class="vcs-pass-box">' + escHtml(card.rawText || '') + '</div>',
                    '</div>',
                    '<div class="col-md-6">',
                    '  <div class="fs-11 fw-semibold text-muted mb-1">OCR Pass 2 (Self-Check)</div>',
                    '  <div class="vcs-pass-box">' + escHtml(p2Show.text) + '</div>',
                    '</div>'
                ].join('\n');
            } else {
                pass2Block = [
                    '<div class="col-12">',
                    '  <div class="fs-11 fw-semibold text-muted mb-1">Text Read From Card</div>',
                    '  <div class="vcs-pass-box">' + escHtml(card.rawText || '') + '</div>',
                    '</div>'
                ].join('\n');
            }

            var hasSide2Thumb = Boolean(card.side2 && card.side2.thumbUrl);
            var thumbsHtml = '';
            if (card.thumbUrl && hasSide2Thumb) {
                thumbsHtml = '<div class="vcs-thumb-pair"><img src="' + card.thumbUrl + '" alt="Side 1" title="Side 1 (Front)"><img src="' + card.side2.thumbUrl + '" alt="Side 2" title="Side 2 (Back)"></div>';
            } else if (card.thumbUrl) {
                thumbsHtml = '<img src="' + card.thumbUrl + '" alt="Side 1">';
            } else if (hasSide2Thumb) {
                thumbsHtml = '<img src="' + card.side2.thumbUrl + '" alt="Side 2">';
            } else {
                thumbsHtml = '<span class="text-light fs-12">Scanning...</span>';
            }

            var html = [
                '<div class="' + cardClass + '" data-card-id="' + card.id + '">',
                '  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-2 border-bottom">',
                '    <div class="d-flex align-items-center gap-2">',
                '      <span class="badge bg-dark">#' + (idx + 1) + '</span>',
                '      <strong class="fs-13">' + escHtml(card.fileName || ('Card ' + (idx + 1))) + '</strong>',
                (card.side2 && card.side2.sourceImage ? '<span class="badge bg-info text-dark">2-Sided</span>' : ''),
                '      ' + statusPill,
                (card.saveError ? '<span class="badge bg-danger-transparent text-danger">' + escHtml(card.saveError) + '</span>' : ''),
                '    </div>',
                '    <div class="d-flex flex-wrap gap-1">',
                '      <label class="btn btn-outline-primary btn-sm py-0 px-2 mb-0" title="Upload or replace Side 2 (Back) for this card">',
                '        <i class="ri-flip-horizontal-2-line me-1"></i>' + (card.side2 && card.side2.sourceImage ? 'Replace Side 2' : '+ Side 2'),
                '        <input type="file" class="d-none vcs-batch-side2-input" accept="image/*" data-card-id="' + card.id + '">',
                '      </label>',
                '      <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 vcs-batch-preview" data-card-id="' + card.id + '" title="Edit Side 1 &amp; Side 2"><i class="ri-layout-2-line me-1"></i>Sides</button>',
                '      <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 vcs-batch-rotate" data-card-id="' + card.id + '" title="Rotate Side 1 90&deg; &amp; re-scan"><i class="ri-refresh-line me-1"></i>Rotate</button>',
                '      <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 vcs-batch-rescan" data-card-id="' + card.id + '"><i class="ri-qr-scan-2-line me-1"></i>Re-scan</button>',
                '      <button type="button" class="btn btn-success btn-sm py-0 px-2 vcs-batch-apply" data-card-id="' + card.id + '"' + (isInvalidCard ? ' disabled title="Not a valid visiting card"' : '') + '><i class="ri-check-line me-1"></i>Apply to Form</button>',
                '      <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 vcs-batch-remove" data-card-id="' + card.id + '" title="Remove">&times;</button>',
                '    </div>',
                '  </div>',
                '  <div class="row g-3">',
                '    <div class="col-lg-3">',
                '      <div class="vcs-thumb-wrap">',
                '        ' + thumbsHtml,
                '      </div>',
                verifyReasonsHtml,
                '    </div>',
                '    <div class="col-lg-9">',
                '      <div class="row g-2">',
                '        <div class="col-md-4">',
                '          <label class="form-label fs-11 mb-1 d-flex justify-content-between"><span>Visitor Name *</span>' + (v ? renderBadgeHtml(v.checks.name) : '') + '</label>',
                '          <input type="text" class="form-control form-control-sm vcs-batch-input" data-card-id="' + card.id + '" data-field="name" value="' + escHtml(card.fields.name) + '">',
                '        </div>',
                '        <div class="col-md-4">',
                '          <label class="form-label fs-11 mb-1 d-flex justify-content-between"><span>Company Name *</span>' + (v ? renderBadgeHtml(v.checks.company) : '') + '</label>',
                '          <input type="text" class="form-control form-control-sm vcs-batch-input" data-card-id="' + card.id + '" data-field="company" value="' + escHtml(card.fields.company) + '">',
                '        </div>',
                '        <div class="col-md-4">',
                '          <label class="form-label fs-11 mb-1">Business Category *</label>',
                '          <select class="form-select form-select-sm vcs-batch-category" data-card-id="' + card.id + '">' + buildCategoryOptionsHtml(card.categoryVal) + '</select>',
                '        </div>',
                '        <div class="col-md-2">',
                '          <label class="form-label fs-11 mb-1">ISD *</label>',
                '          <input type="text" class="form-control form-control-sm vcs-batch-input" data-card-id="' + card.id + '" data-field="isd" value="' + escHtml(card.fields.isd) + '">',
                '        </div>',
                '        <div class="col-md-3">',
                '          <label class="form-label fs-11 mb-1 d-flex justify-content-between"><span>Mobile *</span>' + (v ? renderBadgeHtml(v.checks.mobile) : '') + '</label>',
                '          <input type="text" class="form-control form-control-sm vcs-batch-input" data-card-id="' + card.id + '" data-field="mobile" value="' + escHtml(card.fields.mobile) + '">',
                altPhonesHtml,
                '        </div>',
                '        <div class="col-md-4">',
                '          <label class="form-label fs-11 mb-1 d-flex justify-content-between"><span>Email Id</span>' + (v ? renderBadgeHtml(v.checks.email) : '') + '</label>',
                '          <input type="email" class="form-control form-control-sm vcs-batch-input" data-card-id="' + card.id + '" data-field="email" value="' + escHtml(card.fields.email) + '">',
                '        </div>',
                '        <div class="col-md-3">',
                '          <label class="form-label fs-11 mb-1">Designation / Website</label>',
                '          <input type="text" class="form-control form-control-sm vcs-batch-input" data-card-id="' + card.id + '" data-field="notes" value="' + escHtml(card.fields.notes) + '">',
                '        </div>',
                '        <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1">',
                '          <div class="form-check mb-0">',
                '            <input class="form-check-input vcs-batch-incnotes" type="checkbox" id="vcsIncNotes_' + card.id + '" data-card-id="' + card.id + '"' + (card.includeNotes ? ' checked' : '') + '>',
                '            <label class="form-check-label fs-11" for="vcsIncNotes_' + card.id + '">Include Designation/Website in Requirement</label>',
                '          </div>',
                '          <a class="fs-11 text-primary" data-bs-toggle="collapse" href="#vcsRawCollapse_' + card.id + '" role="button" aria-expanded="false">Compare with Written Card Text</a>',
                '        </div>',
                '        <div class="collapse col-12" id="vcsRawCollapse_' + card.id + '">',
                '          <div class="row g-2 mt-1">' + pass2Block + '</div>',
                '        </div>',
                '      </div>',
                '    </div>',
                '  </div>',
                '</div>'
            ].join('\n');

            $list.append(html);
        });
    }

    /**
     * Render a slim queue bar above the Visitor form when cards exist in batch.
     */
    function renderPageBatchBanner() {
        var $form = getActiveForm();
        if (!$form.length) { return; }
        var $banner = $('#vcsPageBatchBanner');
        if (state.cards.length <= 1) {
            $banner.remove();
            return;
        }
        if (!$banner.length) {
            $banner = $('<div id="vcsPageBatchBanner" class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"></div>');
            $form.before($banner);
        }
        var applied = 0, nextCard = null;
        $.each(state.cards, function (_, c) {
            if (c.status === 'applied' || c.status === 'saved') {
                applied++;
            } else if (!nextCard) {
                nextCard = c;
            }
        });
        var nextBtn = nextCard
            ? '<button type="button" class="btn btn-sm btn-success" id="vcsBannerApplyNext">Apply Next (' + escHtml(nextCard.fields.name || nextCard.fileName) + ')</button>'
            : '<span class="badge bg-success">All cards processed</span>';
        $banner.html(
            '<div><strong>Scanned Cards Batch:</strong> ' + state.cards.length + ' cards loaded (' + applied + ' applied/saved).</div>' +
            '<div class="d-flex gap-2">' +
            '  <button type="button" class="btn btn-sm btn-primary" id="vcsBannerOpenBatch">Review All on One Page</button>' +
            '  ' + nextBtn +
            '</div>'
        );
    }

    /**
     * Scan a single side object ({ sourceImage, rotation, ... }) with QR check,
     * any-angle auto-deskew, dual-pass verification, and damaged-card adaptive recovery.
     */
    function scanSideObject(worker, sideObj, forceExactAngle, sideLabel, progressBase, progressSpan) {
        var deferred = $.Deferred();
        if (!sideObj || !sideObj.sourceImage) {
            deferred.resolve(sideObj || null);
            return deferred.promise();
        }

        var tmpCanvas = document.createElement('canvas');
        var bg = $('#vcsInvertCheck').is(':checked') ? '#111827' : '#ffffff';
        renderSourceAtAngle(sideObj.sourceImage, sideObj.rotation || 0, tmpCanvas, bg);

        detectQrVCard(tmpCanvas).done(function (qrText) {
            if (qrText) {
                var parsedQr = parseCardText(qrText);
                sideObj.isQr = true;
                sideObj.rawText = qrText;
                sideObj.pass2 = null;
                sideObj.pass3 = null;
                sideObj.ocrWords = [];
                sideObj.score = 1000;
                sideObj.parsed = parsedQr;
                sideObj.thumbUrl = makeThumbDataUrl(sideObj.sourceImage, sideObj.rotation || 0);
                deferred.resolve(sideObj);
                return;
            }

            sideObj.isQr = false;
            var candidateAngles = forceExactAngle
                ? [((sideObj.rotation % 360) + 360) % 360]
                : estimateCandidateAngles(sideObj.sourceImage, sideObj.rotation || 0);

            recognizeBestOrientation(worker, sideObj.sourceImage, candidateAngles, function (i, total, ang) {
                var pct = progressBase + Math.round((i / Math.max(1, total)) * (progressSpan * 0.7));
                setProgress('Scanning ' + sideLabel + ' (' + Math.round(ang) + '\u00b0)...', pct);
            }).done(function (chosen) {
                if (!chosen) {
                    deferred.resolve(null);
                    return;
                }
                sideObj.rotation = chosen.rotation;
                sideObj.rawText = $.trim(chosen.text);
                sideObj.ocrWords = chosen.words || [];
                sideObj.parsed = chosen.parsed;
                sideObj.score = chosen.score;
                sideObj.thumbUrl = makeThumbDataUrl(sideObj.sourceImage, sideObj.rotation);

                setProgress('Self-verifying ' + sideLabel + '...', progressBase + Math.round(progressSpan * 0.8));
                runSecondVerificationPass(worker, sideObj.sourceImage, sideObj.rotation).done(function (pass2) {
                    sideObj.pass2 = pass2 || null;
                    var preReconciled = reconcileCardPasses(chosen.parsed, pass2 && pass2.parsed, null);
                    var needsDamagedRecovery = chosen.confidence < 72
                        || !preReconciled.name
                        || !preReconciled.company
                        || !preReconciled.mobile
                        || !preReconciled.email;

                    var finalizeSide = function (pass3) {
                        sideObj.pass3 = pass3 || null;
                        if (pass3 && scoreOcrCandidate(pass3.text, pass3.confidence, pass3.parsed) > chosen.score) {
                            sideObj.rawText = $.trim(pass3.text);
                            sideObj.score = scoreOcrCandidate(pass3.text, pass3.confidence, pass3.parsed);
                            if (pass3.words && pass3.words.length) {
                                sideObj.ocrWords = pass3.words;
                            }
                            if (typeof pass3.rotation === 'number' && pass3.rotation !== chosen.rotation) {
                                sideObj.rotation = pass3.rotation;
                                sideObj.thumbUrl = makeThumbDataUrl(sideObj.sourceImage, sideObj.rotation);
                                sideObj.pass2 = null;
                            }
                        }
                        deferred.resolve(sideObj);
                    };

                    if (needsDamagedRecovery) {
                        setProgress('Enhancing ' + sideLabel + '...', progressBase + Math.round(progressSpan * 0.92));
                        if (!forceExactAngle && (!preReconciled.email || !preReconciled.mobile || chosen.confidence < 55)) {
                            var adaptiveAngles = [chosen.rotation];
                            $.each(candidateAngles, function (_, a) {
                                if (adaptiveAngles.indexOf(a) === -1) { adaptiveAngles.push(a); }
                            });
                            recognizeBestOrientation(worker, sideObj.sourceImage, adaptiveAngles, null, 'adaptive').done(finalizeSide);
                        } else {
                            runExtraOcrPass(worker, sideObj.sourceImage, sideObj.rotation, 'adaptive').done(finalizeSide);
                        }
                    } else {
                        finalizeSide(null);
                    }
                });
            });
        });

        return deferred.promise();
    }

    /**
     * Combine Side 1 (Front) and optional Side 2 (Back) OCR outputs into one verified card entry.
     */
    function mergeCardSides($form, card) {
        var s1 = card.sourceImage ? card : null;
        var s2 = (card.side2 && card.side2.sourceImage) ? card.side2 : null;
        var s1Raw = (s1 && s1.rawText) ? $.trim(s1.rawText) : '';
        var s2Raw = (s2 && s2.rawText) ? $.trim(s2.rawText) : '';

        if (s1 && s2) {
            card.rawText = '--- SIDE 1 (FRONT) ---\n' + s1Raw + '\n\n--- SIDE 2 (BACK) ---\n' + s2Raw;
        } else {
            card.rawText = s1Raw || s2Raw;
        }

        var combinedPrimaryText = $.grep([s1Raw, s2Raw], Boolean).join('\n');
        var combinedPass2Text = $.grep([s1 && s1.pass2 && s1.pass2.text, s2 && s2.pass2 && s2.pass2.text], Boolean).join('\n');
        var hasPass3 = Boolean((s1 && s1.pass3 && s1.pass3.text) || (s2 && s2.pass3 && s2.pass3.text));
        var combinedPass3Text = hasPass3
            ? $.grep([(s1 && s1.pass3 && s1.pass3.text) || s1Raw, (s2 && s2.pass3 && s2.pass3.text) || s2Raw], Boolean).join('\n')
            : '';

        var p1Combined = combinedPrimaryText ? parseCardText(combinedPrimaryText) : null;
        var p2Combined = combinedPass2Text ? parseCardText(combinedPass2Text) : null;
        var p3Combined = combinedPass3Text ? parseCardText(combinedPass3Text) : null;
        var s1Single = (s1 && s1.parsed && s1Raw) ? s1.parsed : null;
        var s2Single = (s2 && s2.parsed && s2Raw) ? s2.parsed : null;

        if (p1Combined) { p1Combined._weight = 70; }
        if (p2Combined) { p2Combined._weight = 50; }
        if (p3Combined) { p3Combined._weight = 60; }
        if (s1Single) { s1Single._weight = 40; }
        if (s2Single) { s2Single._weight = 40; }

        // Reconcile primary combined parse + pass2/pass3 + individual sides (for single-side structured/QR boosts)
        var passList = $.grep([p1Combined, p2Combined, p3Combined, s1Single, s2Single], Boolean);
        var reconciled = reconcileCardPasses(p1Combined || s1Single || s2Single, p2Combined, p3Combined);
        if (s1Single || s2Single) {
            // Ensure alternate phones and notes from both individual sides are preserved cleanly
            var fullReconciled = reconcileCardPasses(
                reconcileCardPasses(p1Combined, s1Single, s2Single),
                p2Combined,
                p3Combined
            );
            reconciled.phones = fullReconciled.phones;
            if (!reconciled.notes) { reconciled.notes = fullReconciled.notes; }
            if (!reconciled.name) { reconciled.name = fullReconciled.name; }
            if (!reconciled.company) { reconciled.company = fullReconciled.company; }
            if (!reconciled.mobile) { reconciled.mobile = fullReconciled.mobile; reconciled.isd = fullReconciled.isd; }
            if (!reconciled.email) { reconciled.email = fullReconciled.email; }
        }

        card.parsed = reconciled;
        card.fields = {
            name: reconciled.name || '',
            company: reconciled.company || '',
            isd: reconciled.isd || ($('#isdcode').val() || '91'),
            mobile: reconciled.mobile || '',
            email: reconciled.email || '',
            notes: reconciled.notes || ''
        };

        var mergedWords = [];
        if (s1 && s1.ocrWords) { mergedWords = mergedWords.concat(s1.ocrWords); }
        if (s2 && s2.ocrWords) { mergedWords = mergedWords.concat(s2.ocrWords); }
        card.ocrWords = mergedWords;

        card.combinedPass2 = combinedPass2Text ? { text: combinedPass2Text, parsed: p2Combined } : null;
        card.combinedPass3 = combinedPass3Text ? { text: combinedPass3Text, parsed: p3Combined } : null;
        var mergedIsQr = Boolean((s1 && s1.isQr && !s2) || (s2 && s2.isQr && !s1) || (s1 && s1.isQr && s2 && s2.isQr));
        if (!s1 && s2) {
            card.isQr = Boolean(s2.isQr);
        } else {
            card.isQr = mergedIsQr;
        }

        var allText = $.grep([combinedPrimaryText, combinedPass2Text, combinedPass3Text], Boolean).join('\n');
        var matchedCat = matchBusinessCategory($form, allText);
        if (matchedCat) {
            card.categoryVal = matchedCat;
        }

        card.verification = verifyCardDetails(
            card.fields,
            combinedPrimaryText,
            card.combinedPass2 || card.pass2,
            card.ocrWords,
            card.isQr,
            card.combinedPass3 || card.pass3,
            Boolean(s1 && !s2)
        );
        card.status = (card.verification && card.verification.overall === 'invalid') ? 'invalid' : 'ready';
        return card;
    }

    /**
     * Process a single or two-sided card item (Side 1 Front + optional Side 2 Back).
     */
    function scanCardItem(worker, card, forceExactAngle, progressBase, progressSpan) {
        var deferred = $.Deferred();
        var $form = getActiveForm();
        card.status = 'scanning';

        var hasSide1 = Boolean(card.sourceImage);
        var hasSide2 = Boolean(card.side2 && card.side2.sourceImage);
        var skip1 = Boolean(card._skipScan1 && hasSide1 && card.rawText);
        var skip2 = Boolean(card._skipScan2 && hasSide2 && card.side2.rawText);
        card._skipScan1 = false;
        card._skipScan2 = false;

        if (!hasSide1 && !hasSide2) {
            card.status = 'queued';
            deferred.resolve(card);
            return deferred.promise();
        }

        var halfSpan = (hasSide1 && !skip1 && hasSide2 && !skip2) ? Math.round(progressSpan / 2) : progressSpan;
        var labelBase = card.fileName || 'card';

        var scanFirst = (hasSide1 && !skip1)
            ? scanSideObject(worker, card, forceExactAngle, labelBase + ' (Side 1)', progressBase, halfSpan)
            : $.Deferred().resolve(card).promise();

        scanFirst.done(function (res1) {
            if (hasSide1 && !skip1 && !res1 && !hasSide2) {
                card.status = 'error';
                deferred.resolve(card);
                return;
            }
            var scanSecond = (hasSide2 && !skip2)
                ? scanSideObject(worker, card.side2, forceExactAngle, (card.side2.fileName || labelBase) + ' (Side 2)', progressBase + ((hasSide1 && !skip1) ? halfSpan : 0), halfSpan)
                : $.Deferred().resolve(null).promise();

            scanSecond.done(function () {
                mergeCardSides($form, card);
                if (!card.rawText && card.status !== 'invalid') {
                    card.status = (hasSide1 || hasSide2) ? 'invalid' : 'error';
                }
                deferred.resolve(card);
            });
        });

        return deferred.promise();
    }

    /**
     * Load a single (possibly two-sided) card into the Single Preview editor controls.
     */
    function syncSinglePaneFromCard(card) {
        if (!card) { return; }
        state.activeCardId = card.id;
        state.sourceImage = card.sourceImage || null;
        state.rotation = card.rotation || 0;
        state.side2 = {
            sourceImage: (card.side2 && card.side2.sourceImage) ? card.side2.sourceImage : null,
            rotation: (card.side2 && card.side2.rotation) ? card.side2.rotation : 0
        };
        renderPreviewCanvas();
        $('#vcsRawText').val(card.rawText || '');
        autoSizeRawText();
        $('#vcsIncludeNotes').prop('checked', Boolean(card.includeNotes));
        populatePreviewFields({
            name: card.fields.name,
            company: card.fields.company,
            isd: card.fields.isd,
            mobile: card.fields.mobile,
            email: card.fields.email,
            notes: card.fields.notes,
            phones: card.parsed ? card.parsed.phones : []
        }, card.verification);
    }

    /**
     * Scan a single card (called for camera capture, single-card re-scan, or rotate).
     */
    function scanSingleCard(card, forceExactAngle) {
        if (state.isScanning || state.isBatchScanning) {
            return;
        }
        state.isScanning = true;
        showAlert('');
        setProgress('Initializing OCR...', 10);

        ensureWorker().done(function (worker) {
            scanCardItem(worker, card, forceExactAngle, 15, 80).done(function () {
                state.isScanning = false;
                syncSinglePaneFromCard(card);
                updateBatchHeaderStats();
                if (state.viewMode === 'batch') {
                    renderBatchCards();
                }
                setProgress('Scan & verification complete', 100);
                setTimeout(hideProgress, 800);
                if (card.verification && card.verification.overall === 'invalid') {
                    showAlert('Not a valid visiting card — please upload a valid visiting card.', 'danger');
                } else if (!$.trim(card.rawText)) {
                    showAlert('No readable text detected. Try Dark Card invert or a sharper photo.', 'warning');
                }
            });
        }).fail(function (err) {
            state.isScanning = false;
            hideProgress();
            showAlert(err && err.message ? err.message : 'Failed to initialize OCR engine.', 'danger');
        });
    }

    /**
     * Scan multiple newly added cards sequentially and show them on one page.
     */
    function processBatchQueue(newCards) {
        if (!newCards || !newCards.length) { return; }
        state.isBatchScanning = true;
        showAlert('');
        setProgress('Starting batch scan for ' + newCards.length + ' card(s)...', 5);

        ensureWorker().done(function (worker) {
            var i = 0;
            function next() {
                if (i >= newCards.length) {
                    state.isBatchScanning = false;
                    setProgress('All ' + newCards.length + ' card(s) scanned & self-verified!', 100);
                    setTimeout(hideProgress, 1000);
                    if (state.cards.length === 1) {
                        syncSinglePaneFromCard(state.cards[0]);
                        switchViewMode('single');
                    } else {
                        syncSinglePaneFromCard(newCards[0]);
                        switchViewMode('batch');
                    }
                    var invalidNew = $.grep(newCards, function (c) { return c.verification && c.verification.overall === 'invalid'; });
                    if (invalidNew.length === 1 && newCards.length === 1) {
                        showAlert('Not a valid visiting card — please upload a valid visiting card.', 'danger');
                    } else if (invalidNew.length > 0) {
                        showAlert(invalidNew.length + ' file(s) are not valid visiting cards — please upload valid visiting card(s).', 'danger');
                    }
                    updateBatchHeaderStats();
                    return;
                }
                var card = newCards[i];
                var base = Math.round((i / newCards.length) * 90) + 5;
                var span = Math.max(10, Math.round(90 / newCards.length));
                setProgress('Scanning card ' + (i + 1) + ' of ' + newCards.length + ' (' + card.fileName + ')...', base);
                i++;
                scanCardItem(worker, card, false, base, span).done(function () {
                    updateBatchHeaderStats();
                    if (state.viewMode === 'batch') {
                        renderBatchCards();
                    }
                    next();
                });
            }
            next();
        }).fail(function (err) {
            state.isBatchScanning = false;
            hideProgress();
            showAlert(err && err.message ? err.message : 'Failed to initialize OCR engine.', 'danger');
        });
    }

    /**
     * Apply a card's fields into the active visitor form (#add_visitorform or #add_guestvisitorform).
     */
    function applyFieldsToVisitorForm($form, fields, includeNotes, rawText, explicitCategoryVal) {
        var name = $.trim(fields.name);
        var company = $.trim(fields.company);
        var isd = $.trim(fields.isd);
        var mobile = $.trim(fields.mobile).replace(/\D/g, '');
        var email = $.trim(fields.email);
        var notes = $.trim(fields.notes);

        var filledFields = [];

        function setField(selector, value) {
            if (!value) {
                return;
            }
            var $el = $form.find(selector);
            if ($el.length) {
                $el.val(value).trigger('change');
                filledFields.push($el);
            }
        }

        setField('input[name="name"]', name);
        setField('input[name="companyname"]', company);
        setField('input[name="mobile"]', mobile);
        setField('input[name="email"]', email);

        if (isd) {
            var $isd = $form.find('#isdcode');
            var hasIsd = $isd.find('option').filter(function () {
                return $.trim($(this).val()) === isd;
            }).length > 0;
            if (hasIsd) {
                $isd.val(isd).trigger('change');
            }
        }

        if (includeNotes && notes) {
            var $req = $form.find('input[name="requirement"]');
            var existingReq = $.trim($req.val());
            var nextReq = existingReq ? (existingReq + ' | ' + notes) : notes;
            setField('input[name="requirement"]', nextReq);
        }

        var catVal = explicitCategoryVal || matchBusinessCategory($form, rawText);
        if (catVal) {
            var $cat = $form.find('#category');
            if ($cat.length) {
                $cat.val(catVal).trigger('change');
            }
        }

        $.each(filledFields, function (_, $el) {
            $el.addClass('vcs-field-flash');
            setTimeout(function () {
                $el.removeClass('vcs-field-flash');
            }, 2500);
        });

        var modalEl = $('#cardScannerModal').get(0);
        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
            var instance = window.bootstrap.Modal.getInstance(modalEl) || new window.bootstrap.Modal(modalEl);
            instance.hide();
        } else {
            $('#cardScannerModal').modal('hide');
        }
    }

    /**
     * Save all ready cards directly to the exhibition endpoint (/insertvisitor/:id or /insertguestvisitor/:id).
     */
    function saveAllBatchCards() {
        if (state.isBulkSaving || state.isBatchScanning) {
            return;
        }
        var $form = getActiveForm();
        var eid = $('#e_id').val();
        var isGuest = $form.attr('id') === 'add_guestvisitorform';
        var endpoint = (typeof base_url !== 'undefined' ? base_url : '/') + (isGuest ? 'insertguestvisitor/' : 'insertvisitor/') + eid;

        var targets = $.grep(state.cards, function (c) {
            return c.status !== 'saved' && !(c.verification && c.verification.overall === 'invalid');
        });
        if (!targets.length) {
            showAlert('No valid unsaved cards to save. Please upload a valid visiting card.', 'danger');
            return;
        }

        // Pre-validate required fields (Name, Company, Mobile, Business Category)
        var invalidNames = [];
        $.each(targets, function (idx, c) {
            c.saveError = '';
            if (!$.trim(c.fields.name) || !$.trim(c.fields.company) || !$.trim(c.fields.mobile) || !c.categoryVal) {
                var missing = [];
                if (!$.trim(c.fields.name)) { missing.push('Name'); }
                if (!$.trim(c.fields.company)) { missing.push('Company'); }
                if (!$.trim(c.fields.mobile)) { missing.push('Mobile'); }
                if (!c.categoryVal) { missing.push('Business Category'); }
                c.saveError = 'Missing: ' + missing.join(', ');
                invalidNames.push('#' + (idx + 1) + ' (' + missing.join(', ') + ')');
            }
        });

        if (invalidNames.length === targets.length) {
            renderBatchCards();
            showAlert('Please fill required fields (including Business Category) before saving: ' + invalidNames.join('; '), 'warning');
            return;
        }

        state.isBulkSaving = true;
        var savedCount = 0;
        var i = 0;

        function next() {
            if (i >= targets.length) {
                state.isBulkSaving = false;
                hideProgress();
                renderBatchCards();
                updateBatchHeaderStats();
                if (savedCount > 0) {
                    var listUrl = (typeof base_url !== 'undefined' ? base_url : '/') + (isGuest ? 'guestvisitors/' : 'viewvisitors/') + eid;
                    showAlert('Saved ' + savedCount + ' visitor(s) successfully! You can close this modal or open the Visitor List: ' + listUrl, 'success');
                } else {
                    showAlert('No cards could be saved. Check highlighted errors.', 'warning');
                }
                return;
            }

            var c = targets[i];
            i++;
            if (c.saveError) {
                next();
                return;
            }
            setProgress('Saving ' + (c.fields.name || c.fileName) + ' (' + i + '/' + targets.length + ')...', Math.round((i / targets.length) * 100));

            var payload = {
                name: $.trim(c.fields.name),
                bcid: c.categoryVal,
                others: '',
                isdcode: $.trim(c.fields.isd) || '91',
                mobile: $.trim(c.fields.mobile).replace(/\D/g, ''),
                email: $.trim(c.fields.email),
                companyname: $.trim(c.fields.company),
                chaptername: $.trim($form.find('input[name="chaptername"]').val() || ''),
                requirement: c.includeNotes && c.fields.notes ? c.fields.notes : '',
                vstatus: '1'
            };

            $.ajax({
                url: endpoint,
                type: 'POST',
                data: payload,
                dataType: 'JSON'
            }).done(function (res) {
                if (res && res.result === 'success') {
                    c.status = 'saved';
                    c.saveError = '';
                    savedCount++;
                } else if (res && typeof res === 'object') {
                    c.saveError = $.map(res, function (v) { return v; }).join(', ') || 'Validation failed';
                } else {
                    c.saveError = 'Save failed';
                }
                next();
            }).fail(function () {
                c.saveError = 'Network/server error';
                next();
            });
        }

        next();
    }

    function createEmptyCardObj(fileName, img, rotation) {
        return {
            id: 'card_' + (state.nextCardSeq++),
            fileName: fileName || ('Card ' + state.nextCardSeq),
            sourceImage: img || null,
            rotation: rotation || 0,
            thumbUrl: img ? makeThumbDataUrl(img, rotation || 0) : '',
            rawText: '',
            pass2: null,
            pass3: null,
            combinedPass2: null,
            combinedPass3: null,
            ocrWords: [],
            parsed: null,
            side2: null,
            fields: { name: '', company: '', isd: $('#isdcode').val() || '91', mobile: '', email: '', notes: '' },
            includeNotes: $('#vcsIncludeNotes').is(':checked'),
            categoryVal: '',
            verification: null,
            isQr: false,
            status: 'queued',
            saveError: ''
        };
    }

    /**
     * Assign a loaded image/canvas to Side 1 or Side 2 of the target (or active) card.
     * In Single Preview, waits until both Side 1 & Side 2 are uploaded before auto-scanning together
     * (unless adding Side 2 from Batch view or user clicks Scan Side 1/2 Only).
     */
    function applySourceToSide(sideNum, fileName, img, targetCard) {
        var card = targetCard || findCardById(state.activeCardId);
        if (!card) {
            card = createEmptyCardObj(fileName, null, 0);
            state.cards.push(card);
        }
        if (sideNum === 2) {
            card.side2 = {
                fileName: fileName || 'Side 2 (Back)',
                sourceImage: img,
                rotation: 0,
                thumbUrl: makeThumbDataUrl(img, 0),
                rawText: '',
                pass2: null,
                pass3: null,
                ocrWords: [],
                parsed: null,
                isQr: false
            };
            card._skipScan1 = Boolean(card.sourceImage && card.rawText);
            card._skipScan2 = false;
        } else {
            card.fileName = fileName || card.fileName || ('Card ' + state.cards.length);
            card.sourceImage = img;
            card.rotation = 0;
            card.thumbUrl = makeThumbDataUrl(img, 0);
            card.rawText = '';
            card.pass2 = null;
            card.pass3 = null;
            card.combinedPass2 = null;
            card.combinedPass3 = null;
            card.ocrWords = [];
            card.parsed = null;
            card.isQr = false;
            card._skipScan1 = false;
            card._skipScan2 = Boolean(card.side2 && card.side2.sourceImage && card.side2.rawText);
        }

        var bothSidesPresent = Boolean(card.sourceImage && card.side2 && card.side2.sourceImage);

        if (!targetCard) {
            // Reset extracted outputs until user clicks the Scan button
            card.fields = { name: '', company: '', isd: $('#isdcode').val() || '91', mobile: '', email: '', notes: '' };
            card.categoryVal = '';
            card.verification = null;
            card.combinedPass2 = null;
            card.combinedPass3 = null;
            card.status = 'queued';
        }

        if (!targetCard || state.activeCardId === card.id) {
            state.activeCardId = card.id;
            state.sourceImage = card.sourceImage;
            state.rotation = card.rotation || 0;
            state.side2 = {
                sourceImage: (card.side2 && card.side2.sourceImage) ? card.side2.sourceImage : null,
                rotation: (card.side2 && card.side2.rotation) ? card.side2.rotation : 0
            };
            if (!targetCard) {
                $('#vcsOutName, #vcsOutCompany, #vcsOutMobile, #vcsOutEmail, #vcsOutNotes, #vcsRawText').val('');
                $('#vcsOutIsd').val($('#isdcode').val() || '91');
                $('#vcsAlternatePhones').empty().addClass('d-none');
                autoSizeRawText();
                renderSingleVerification(null);
            }
            renderPreviewCanvas();
        }
        updateBatchHeaderStats();

        if (targetCard) {
            scanSingleCard(card, false);
        } else {
            var readyMsg = bothSidesPresent
                ? 'Front (Side 1) & Back (Side 2) uploaded. Click "Scan Both Sides" to extract details.'
                : (sideNum === 1
                    ? 'Front (Side 1) uploaded. Upload Back (Side 2) or click "Scan Side 1 Only" if single-sided.'
                    : 'Back (Side 2) uploaded. Upload Front (Side 1) or click "Scan Side 2 Only".');
            showAlert(readyMsg, 'info');
        }
    }

    var cropState = {
        sideNum: 1,
        fileName: '',
        rawSource: null,
        baseRot: 0,
        tilt: 0,
        box: { x: 0.06, y: 0.06, w: 0.88, h: 0.88 },
        dragMode: null,
        startX: 0,
        startY: 0,
        startBox: null
    };

    function drawCropStageCanvas() {
        var canvas = $('#vcsCropCanvas').get(0);
        if (!canvas || !cropState.rawSource) { return; }
        var totalAngle = cropState.baseRot + cropState.tilt;
        renderSourceAtAngle(cropState.rawSource, totalAngle, canvas, '#0f172a');
        syncCropBoxDom();
    }

    function syncCropBoxDom() {
        var $box = $('#vcsCropBox');
        var b = cropState.box;
        $box.css({
            left: (b.x * 100).toFixed(2) + '%',
            top: (b.y * 100).toFixed(2) + '%',
            width: (b.w * 100).toFixed(2) + '%',
            height: (b.h * 100).toFixed(2) + '%'
        });
    }

    function openCropper(sideNum, fileName, rawSrc, initRot) {
        cropState.sideNum = sideNum === 2 ? 2 : 1;
        cropState.fileName = fileName || ('Side ' + cropState.sideNum);
        cropState.rawSource = downscaleSourceToCanvas(rawSrc, 1400) || rawSrc;
        cropState.baseRot = ((initRot || 0) % 360 + 360) % 360;
        cropState.tilt = 0;
        cropState.box = { x: 0.05, y: 0.08, w: 0.90, h: 0.84 };
        $('#vcsCropSideLabel').text(cropState.sideNum === 2 ? 'Side 2 (Back)' : 'Side 1 (Front)');
        $('#vcsCropTilt').val(0);
        $('#vcsCropTiltVal').text('0\u00b0');
        $('#vcsSinglePane, #vcsBatchPane').addClass('d-none');
        $('#vcsCropPane').removeClass('d-none');
        drawCropStageCanvas();
    }

    function closeCropper() {
        $('#vcsCropPane').addClass('d-none');
        switchViewMode('single');
    }

    /**
     * Load a single image File onto Side 1 or Side 2 of the active (or specified) card.
     */
    function handleSingleSideFile(file, sideNum, targetCard, openCropAfter) {
        if (!file || (file.type && !/^image\//i.test(file.type) && !/\.(jpe?g|png|webp|bmp|gif|heic)$/i.test(file.name || ''))) {
            showAlert('Please choose a valid image file (JPG, PNG, WEBP).', 'warning');
            return;
        }
        stopCamera();
        showAlert('Preparing image...', 'info');
        loadScaledFileCanvas(file, function (scaledCanvas) {
            showAlert('');
            if (openCropAfter && !targetCard) {
                applySourceToSide(sideNum, file.name, scaledCanvas, null);
                openCropper(sideNum, file.name, scaledCanvas, 0);
            } else {
                applySourceToSide(sideNum, file.name, scaledCanvas, targetCard);
            }
        }, function () {
            showAlert('Could not read the selected image. Please try again.', 'warning');
        });
    }

    /**
     * Load one or multiple image Files into card objects and scan them.
     */
    function handleImageFiles(fileList) {
        var files = $.grep($.makeArray(fileList || []), function (f) {
            if (!f) { return false; }
            if (f.type) { return /^image\//i.test(f.type); }
            return /\.(jpe?g|png|webp|bmp|gif|heic)$/i.test(f.name || '');
        });
        if (!files.length) {
            showAlert('Please choose valid image file(s) (JPG, PNG, WEBP).', 'warning');
            return;
        }
        stopCamera();
        showAlert('');

        var loadedCards = new Array(files.length);
        var baseOffset = state.cards.length;
        state.cards.length += files.length;
        var pending = files.length;

        $.each(files, function (idx, file) {
            loadScaledFileCanvas(file, function (scaledCanvas) {
                var card = createEmptyCardObj(file.name || ('Card ' + state.nextCardSeq), scaledCanvas, 0);
                state.cards[baseOffset + idx] = card;
                loadedCards[idx] = card;
                pending--;
                if (pending === 0) {
                    state.cards = $.grep(state.cards, Boolean);
                    loadedCards = $.grep(loadedCards, Boolean);
                    updateBatchHeaderStats();
                    if (state.cards.length > 1) {
                        switchViewMode('batch');
                    }
                    processBatchQueue(loadedCards);
                }
            }, function () {
                pending--;
                if (pending === 0) {
                    state.cards = $.grep(state.cards, Boolean);
                    loadedCards = $.grep(loadedCards, Boolean);
                    if (loadedCards.length) {
                        updateBatchHeaderStats();
                        if (state.cards.length > 1) {
                            switchViewMode('batch');
                        }
                        processBatchQueue(loadedCards);
                    }
                }
            });
        });
    }

    /**
     * Reset modal fields, batch queue, and preview state.
     */
    function resetScannerModal() {
        stopCamera();
        if (state.rotateTimer) {
            clearTimeout(state.rotateTimer);
            state.rotateTimer = null;
        }
        state.sourceImage = null;
        state.rotation = 0;
        state.side2 = { sourceImage: null, rotation: 0 };
        state.cameraTargetSide = 1;
        state.lastParsed = null;
        state.cards = [];
        state.activeCardId = null;
        state.isScanning = false;
        state.isBatchScanning = false;
        $('#vcsCropPane').addClass('d-none');
        $('#vcsFileInput, #vcsSide1Input, #vcsSide1CameraInput, #vcsSide2Input, #vcsSide2CameraInput, #vcsCameraInput').val('');
        renderPreviewCanvas();
        $('#vcsOutName, #vcsOutCompany, #vcsOutIsd, #vcsOutMobile, #vcsOutEmail, #vcsOutNotes, #vcsRawText').val('');
        $('#vcsAlternatePhones').empty().addClass('d-none');
        autoSizeRawText();
        renderSingleVerification(null);
        hideProgress();
        showAlert('');
        switchViewMode('single');
        updateBatchHeaderStats();
    }

    /**
     * Open the Bootstrap modal for the active visitor form.
     */
    function openScannerModal(preferredMode) {
        var $modal = ensureModal();
        if (preferredMode) {
            switchViewMode(preferredMode);
        }
        var modalEl = $modal.get(0);
        if (window.bootstrap && window.bootstrap.Modal) {
            var instance = window.bootstrap.Modal.getOrCreateInstance(modalEl);
            instance.show();
        } else {
            $modal.modal('show');
        }
    }

    // Expose helpers for diagnostics/testing
    window.ExpoCardScanner = {
        parseCardText: parseCardText,
        verifyCardDetails: verifyCardDetails,
        open: openScannerModal
    };

    $(function () {
        var $form = getActiveForm();
        if (!$form.length) {
            return;
        }

        injectStyles();
        var $modal = ensureModal();

        $(document).on('click', '#openCardScannerBtn', function (e) {
            e.preventDefault();
            openScannerModal(state.cards.length > 1 ? 'batch' : 'single');
        });

        // Mode tabs
        $modal.on('click', '#vcsTabSingle', function () {
            if (state.cards.length && !state.activeCardId) {
                syncSinglePaneFromCard(state.cards[0]);
            }
            switchViewMode('single');
        });
        $modal.on('click', '#vcsTabBatch', function () {
            switchViewMode('batch');
        });

        // Camera controls
        $modal.on('click', '#vcsStartCameraBtn', function () {
            var nextTarget = (state.sourceImage && !(state.side2 && state.side2.sourceImage)) ? 2 : 1;
            startCamera(nextTarget);
        });
        $modal.on('click', '.vcs-side-camera', function () {
            var sideNum = parseInt($(this).data('side'), 10) === 2 ? 2 : 1;
            startCamera(sideNum);
        });
        $modal.on('click', '#vcsStopCameraBtn', stopCamera);
        $modal.on('click', '#vcsSwitchCameraBtn', function () {
            state.facingMode = (state.facingMode === 'environment') ? 'user' : 'environment';
            startCamera(state.cameraTargetSide || 1);
        });

        $modal.on('click', '#vcsCaptureBtn', function () {
            var videoEl = $('#vcsVideo').get(0);
            if (!videoEl || !videoEl.videoWidth) {
                showAlert('Camera is not ready yet.', 'warning');
                return;
            }
            var targetSide = state.cameraTargetSide === 2 ? 2 : 1;
            var snap = downscaleSourceToCanvas(videoEl, 1500);
            stopCamera();
            if (snap) {
                applySourceToSide(targetSide, 'Camera Side ' + targetSide, snap);
                openCropper(targetSide, 'Camera Side ' + targetSide, snap, 0);
            }
        });

        // Multi-file upload vs dedicated camera capture
        $modal.on('change', '#vcsFileInput', function () {
            if (this.files && this.files.length) {
                handleImageFiles(this.files);
                $(this).val('');
            }
        });
        $modal.on('change', '#vcsCameraInput', function () {
            if (this.files && this.files.length) {
                handleSingleSideFile(this.files[0], state.cameraTargetSide || 1, null, true);
                $(this).val('');
            }
        });

        // Dedicated Side 1 / Side 2 upload & native phone camera inputs
        $modal.on('change', '#vcsSide1Input', function () {
            if (this.files && this.files.length) {
                handleSingleSideFile(this.files[0], 1, null, false);
                $(this).val('');
            }
        });
        $modal.on('change', '#vcsSide1CameraInput', function () {
            if (this.files && this.files.length) {
                handleSingleSideFile(this.files[0], 1, null, true);
                $(this).val('');
            }
        });
        $modal.on('change', '#vcsSide2Input', function () {
            if (this.files && this.files.length) {
                handleSingleSideFile(this.files[0], 2, null, false);
                $(this).val('');
            }
        });
        $modal.on('change', '#vcsSide2CameraInput', function () {
            if (this.files && this.files.length) {
                handleSingleSideFile(this.files[0], 2, null, true);
                $(this).val('');
            }
        });

        // Crop / Rotate editor controls (supports both Touch & Mouse cleanly)
        $modal.on('click', '.vcs-side-crop', function () {
            var sideNum = ($(this).data('side') === 2 || $(this).data('side') === '2') ? 2 : 1;
            var card = findCardById(state.activeCardId);
            if (sideNum === 2 && state.side2 && state.side2.sourceImage) {
                openCropper(2, (card && card.side2 && card.side2.fileName) || 'Side 2 (Back)', state.side2.sourceImage, state.side2.rotation || 0);
            } else if (sideNum === 1 && state.sourceImage) {
                openCropper(1, (card && card.fileName) || 'Side 1 (Front)', state.sourceImage, state.rotation || 0);
            }
        });
        $modal.on('click', '#vcsCropRotLeft', function () {
            cropState.baseRot = (cropState.baseRot + 270) % 360;
            drawCropStageCanvas();
        });
        $modal.on('click', '#vcsCropRotRight', function () {
            cropState.baseRot = (cropState.baseRot + 90) % 360;
            drawCropStageCanvas();
        });
        $modal.on('input change', '#vcsCropTilt', function () {
            cropState.tilt = parseInt($(this).val(), 10) || 0;
            $('#vcsCropTiltVal').text(cropState.tilt + '\u00b0');
            drawCropStageCanvas();
        });
        $modal.on('click', '#vcsCropResetBox', function () {
            cropState.box = { x: 0.02, y: 0.02, w: 0.96, h: 0.96 };
            cropState.tilt = 0;
            $('#vcsCropTilt').val(0);
            $('#vcsCropTiltVal').text('0\u00b0');
            drawCropStageCanvas();
        });
        $modal.on('click', '#vcsCropCancelBtn', closeCropper);
        $modal.on('click', '#vcsCropApplyBtn', function () {
            var srcCanvas = $('#vcsCropCanvas').get(0);
            if (!srcCanvas || !srcCanvas.width || !srcCanvas.height) {
                closeCropper();
                return;
            }
            var b = cropState.box;
            var sx = Math.max(0, Math.round(b.x * srcCanvas.width));
            var sy = Math.max(0, Math.round(b.y * srcCanvas.height));
            var sw = Math.max(40, Math.round(b.w * srcCanvas.width));
            var sh = Math.max(40, Math.round(b.h * srcCanvas.height));
            sw = Math.min(sw, srcCanvas.width - sx);
            sh = Math.min(sh, srcCanvas.height - sy);

            var out = document.createElement('canvas');
            out.width = sw;
            out.height = sh;
            out.getContext('2d').drawImage(srcCanvas, sx, sy, sw, sh, 0, 0, sw, sh);
            var sideTarget = cropState.sideNum;
            var fName = cropState.fileName;
            closeCropper();
            applySourceToSide(sideTarget, fName, out, null);
        });

        function getClientXY(ev) {
            var oe = ev.originalEvent || ev;
            if (oe.touches && oe.touches.length) {
                return { x: oe.touches[0].clientX, y: oe.touches[0].clientY };
            }
            if (oe.changedTouches && oe.changedTouches.length) {
                return { x: oe.changedTouches[0].clientX, y: oe.changedTouches[0].clientY };
            }
            return { x: ev.clientX, y: ev.clientY };
        }

        $modal.on('mousedown touchstart', '#vcsCropBox, .vcs-crop-handle', function (e) {
            if ($('#vcsCropPane').hasClass('d-none')) { return; }
            e.preventDefault();
            e.stopPropagation();
            var pt = getClientXY(e);
            var dir = $(e.target).closest('.vcs-crop-handle').data('dir');
            cropState.dragMode = dir || 'move';
            cropState.startX = pt.x;
            cropState.startY = pt.y;
            cropState.startBox = $.extend({}, cropState.box);
        });

        $(document).on('mousemove.vcsCrop touchmove.vcsCrop', function (e) {
            if (!cropState.dragMode || $('#vcsCropPane').hasClass('d-none')) { return; }
            var wrapEl = $('#vcsCropCanvas').get(0);
            if (!wrapEl) { return; }
            var rect = wrapEl.getBoundingClientRect();
            if (!rect.width || !rect.height) { return; }
            if (e.cancelable) { e.preventDefault(); }
            var pt = getClientXY(e);
            var dx = (pt.x - cropState.startX) / rect.width;
            var dy = (pt.y - cropState.startY) / rect.height;
            var sb = cropState.startBox;
            var minSize = 0.12;
            var nx = sb.x, ny = sb.y, nw = sb.w, nh = sb.h;

            if (cropState.dragMode === 'move') {
                nx = Math.max(0, Math.min(1 - sb.w, sb.x + dx));
                ny = Math.max(0, Math.min(1 - sb.h, sb.y + dy));
            } else {
                var dir = String(cropState.dragMode);
                if (dir.indexOf('e') !== -1) {
                    nw = Math.max(minSize, Math.min(1 - sb.x, sb.w + dx));
                }
                if (dir.indexOf('s') !== -1) {
                    nh = Math.max(minSize, Math.min(1 - sb.y, sb.h + dy));
                }
                if (dir.indexOf('w') !== -1) {
                    var maxDxW = sb.w - minSize;
                    var clampedDx = Math.max(-sb.x, Math.min(maxDxW, dx));
                    nx = sb.x + clampedDx;
                    nw = sb.w - clampedDx;
                }
                if (dir.indexOf('n') !== -1) {
                    var maxDyN = sb.h - minSize;
                    var clampedDy = Math.max(-sb.y, Math.min(maxDyN, dy));
                    ny = sb.y + clampedDy;
                    nh = sb.h - clampedDy;
                }
            }
            cropState.box = { x: nx, y: ny, w: nw, h: nh };
            syncCropBoxDom();
        });

        $(document).on('mouseup.vcsCrop touchend.vcsCrop touchcancel.vcsCrop', function () {
            cropState.dragMode = null;
        });

        // Drag and drop on Side 1, Side 2, or batch drop zone
        $modal.on('dragover dragenter', '#vcsPreviewBox1, #vcsPreviewBox2, #vcsBatchDropZone', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('vcs-dragover');
        });
        $modal.on('dragleave drop', '#vcsPreviewBox1, #vcsPreviewBox2, #vcsBatchDropZone', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('vcs-dragover');
        });
        $modal.on('drop', '#vcsPreviewBox1', function (e) {
            var dt = e.originalEvent && e.originalEvent.dataTransfer;
            if (dt && dt.files && dt.files.length) {
                if (dt.files.length === 1) { handleSingleSideFile(dt.files[0], 1); }
                else { handleImageFiles(dt.files); }
            }
        });
        $modal.on('drop', '#vcsPreviewBox2', function (e) {
            var dt = e.originalEvent && e.originalEvent.dataTransfer;
            if (dt && dt.files && dt.files.length) {
                handleSingleSideFile(dt.files[0], 2);
            }
        });
        $modal.on('drop', '#vcsBatchDropZone', function (e) {
            var dt = e.originalEvent && e.originalEvent.dataTransfer;
            if (dt && dt.files && dt.files.length) {
                handleImageFiles(dt.files);
            }
        });

        // Side 1 / Side 2 rotate 90 deg
        $modal.on('click', '#vcsRotateBtn, .vcs-side-rotate', function () {
            var sideNum = ($(this).data('side') === 2 || $(this).data('side') === '2') ? 2 : 1;
            var card = findCardById(state.activeCardId);
            if (state.rotateTimer) {
                clearTimeout(state.rotateTimer);
                state.rotateTimer = null;
            }
            if (sideNum === 2) {
                if (!state.side2 || !state.side2.sourceImage) { return; }
                state.side2.rotation = (state.side2.rotation + 90) % 360;
                if (card && card.side2) {
                    card.side2.rotation = state.side2.rotation;
                    card.side2.rawText = '';
                    card.side2.pass2 = null;
                    card.side2.pass3 = null;
                    card._skipScan1 = Boolean(card.sourceImage && card.rawText);
                    card._skipScan2 = false;
                }
            } else {
                if (!state.sourceImage) { return; }
                state.rotation = (state.rotation + 90) % 360;
                if (card) {
                    card.rotation = state.rotation;
                    card.rawText = '';
                    card.pass2 = null;
                    card.pass3 = null;
                    card._skipScan1 = false;
                    card._skipScan2 = Boolean(card.side2 && card.side2.sourceImage && card.side2.rawText);
                }
            }
            renderPreviewCanvas();
            var deg = sideNum === 2 ? state.side2.rotation : state.rotation;
            var canAutoScanRotate = Boolean(card && (card.rawText || (card.side2 && card.side2.rawText)));
            if (!canAutoScanRotate) {
                showAlert('Rotated Side ' + sideNum + ' preview to ' + Math.round(deg) + '\u00b0. Click Scan when ready.', 'info');
                return;
            }
            showAlert('Rotated Side ' + sideNum + ' preview to ' + Math.round(deg) + '\u00b0 — scanning...', 'info');
            state.rotateTimer = setTimeout(function () {
                state.rotateTimer = null;
                if (card) {
                    scanSingleCard(card, false);
                }
            }, 500);
        });

        // Clear Side 1 or Side 2
        $modal.on('click', '.vcs-side-clear', function () {
            var sideNum = ($(this).data('side') === 2 || $(this).data('side') === '2') ? 2 : 1;
            var card = findCardById(state.activeCardId);
            if (sideNum === 2) {
                state.side2 = { sourceImage: null, rotation: 0 };
                if (card) { card.side2 = null; }
            } else {
                state.sourceImage = null;
                state.rotation = 0;
                if (card) {
                    card.sourceImage = null;
                    card.rotation = 0;
                    card.thumbUrl = '';
                    card.rawText = '';
                    card.pass2 = null;
                    card.pass3 = null;
                    card.ocrWords = [];
                    card.parsed = null;
                }
            }
            renderPreviewCanvas();
            if (card && (card.sourceImage || (card.side2 && card.side2.sourceImage))) {
                mergeCardSides(getActiveForm(), card);
                syncSinglePaneFromCard(card);
                updateBatchHeaderStats();
            } else if (card) {
                resetScannerModal();
            }
        });

        // Swap Side 1 <-> Side 2
        $modal.on('click', '#vcsSwapSidesBtn', function () {
            var card = findCardById(state.activeCardId);
            if (!card) { return; }
            var oldSide1 = {
                fileName: card.fileName,
                sourceImage: card.sourceImage,
                rotation: card.rotation,
                thumbUrl: card.thumbUrl,
                rawText: card.rawText,
                pass2: card.pass2,
                pass3: card.pass3,
                ocrWords: card.ocrWords,
                parsed: card.parsed,
                isQr: card.isQr
            };
            var oldSide2 = card.side2 || {
                fileName: '', sourceImage: null, rotation: 0, thumbUrl: '',
                rawText: '', pass2: null, pass3: null, ocrWords: [], parsed: null, isQr: false
            };
            card.fileName = oldSide2.fileName || card.fileName;
            card.sourceImage = oldSide2.sourceImage || null;
            card.rotation = oldSide2.rotation || 0;
            card.thumbUrl = oldSide2.thumbUrl || '';
            card.rawText = oldSide2.rawText || '';
            card.pass2 = oldSide2.pass2 || null;
            card.pass3 = oldSide2.pass3 || null;
            card.ocrWords = oldSide2.ocrWords || [];
            card.parsed = oldSide2.parsed || null;
            card.isQr = Boolean(oldSide2.isQr);
            card.side2 = oldSide1.sourceImage ? oldSide1 : null;
            mergeCardSides(getActiveForm(), card);
            syncSinglePaneFromCard(card);
            updateBatchHeaderStats();
            if (state.viewMode === 'batch') { renderBatchCards(); }
        });

        $modal.on('click', '#vcsRescanBtn', function () {
            if (state.rotateTimer) {
                clearTimeout(state.rotateTimer);
                state.rotateTimer = null;
            }
            var card = findCardById(state.activeCardId);
            if (card) {
                scanSingleCard(card, false);
            }
        });

        // Auto-resize scanned card text on user typing/pasting
        $modal.on('input', '#vcsRawText', autoSizeRawText);

        // Copy full scanned text or Side 2 text to clipboard
        function copyToClipboard(txt, label) {
            if (!$.trim(txt)) {
                showAlert('Nothing to copy yet.', 'warning');
                return;
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(txt).then(function () {
                    showAlert(label + ' copied to clipboard.', 'success');
                }).catch(function () {
                    showAlert('Select the text and press Ctrl+C to copy.', 'info');
                });
            } else {
                var el = $('#vcsRawText').get(0);
                if (el && label === 'Scanned text') {
                    el.select();
                    try { document.execCommand('copy'); } catch (e) { /* ignore */ }
                    showAlert(label + ' copied to clipboard.', 'success');
                }
            }
        }
        $modal.on('click', '#vcsCopyRawBtn', function () {
            copyToClipboard($('#vcsRawText').val(), 'Scanned card text');
        });

        // Live re-verification when user edits single-card fields
        $modal.on('input', '#vcsOutName, #vcsOutCompany, #vcsOutIsd, #vcsOutMobile, #vcsOutEmail, #vcsOutNotes', reverifySingleFields);
        $modal.on('change', '#vcsIncludeNotes', reverifySingleFields);

        // 1-click apply Pass 2 suggestion in single mode
        $modal.on('click', '.vcs-use-pass2-single', function () {
            var f = $(this).data('field');
            var val = $(this).data('val');
            if (f === 'name') { $('#vcsOutName').val(val); }
            else if (f === 'company') { $('#vcsOutCompany').val(val); }
            else if (f === 'email') { $('#vcsOutEmail').val(val); }
            else if (f === 'mobile') { $('#vcsOutMobile').val(String(val).replace(/^\+\d+\s*/, '')); }
            reverifySingleFields();
        });

        // Re-parse manually edited/pasted text
        $modal.on('click', '#vcsReparseTextBtn', function () {
            var raw = $('#vcsRawText').val();
            if (!$.trim(raw)) {
                showAlert('Paste or scan visiting card text first.', 'warning');
                return;
            }
            showAlert('');
            var parsed = parseCardText(raw);
            var active = findCardById(state.activeCardId);
            if (active) {
                active.rawText = raw;
                active.parsed = parsed;
                active.fields = {
                    name: parsed.name || '',
                    company: parsed.company || '',
                    isd: parsed.isd || ($('#isdcode').val() || '91'),
                    mobile: parsed.mobile || '',
                    email: parsed.email || '',
                    notes: parsed.notes || ''
                };
                active.verification = verifyCardDetails(active.fields, raw, active.combinedPass2 || active.pass2, active.ocrWords, false, active.combinedPass3 || active.pass3);
                active.status = (active.verification && active.verification.overall === 'invalid') ? 'invalid' : 'ready';
                populatePreviewFields(parsed, active.verification);
            } else {
                populatePreviewFields(parsed, verifyCardDetails(parsed, raw, null, null, false, null));
            }
        });

        // Batch row inline edits -> live self-verification
        $modal.on('input', '.vcs-batch-input', function () {
            var id = $(this).data('card-id');
            var field = $(this).data('field');
            var card = findCardById(id);
            if (!card) { return; }
            card.fields[field] = $(this).val();
            card.saveError = '';
            card.verification = verifyCardDetails(card.fields, card.rawText, card.combinedPass2 || card.pass2, card.ocrWords, card.isQr, card.combinedPass3 || card.pass3, !(card.side2 && card.side2.sourceImage));
            card.status = (card.verification && card.verification.overall === 'invalid') ? 'invalid' : 'ready';
            if (state.activeCardId === id) {
                syncSinglePaneFromCard(card);
            }
            // Update badges in this row without stealing input focus
            var $row = $(this).closest('.vcs-batch-card');
            var v = card.verification;
            $row.removeClass('vcs-card-verified vcs-card-warning vcs-card-invalid').addClass(v.overall === 'verified' ? 'vcs-card-verified' : (v.overall === 'invalid' ? 'vcs-card-invalid' : 'vcs-card-warning'));
            $row.find('label').each(function () {
                var txt = $(this).text();
                if (txt.indexOf('Visitor Name') !== -1) { $(this).find('.vcs-vbadge').replaceWith(renderBadgeHtml(v.checks.name)); }
                else if (txt.indexOf('Company Name') !== -1) { $(this).find('.vcs-vbadge').replaceWith(renderBadgeHtml(v.checks.company)); }
                else if (txt.indexOf('Mobile') !== -1) { $(this).find('.vcs-vbadge').replaceWith(renderBadgeHtml(v.checks.mobile)); }
                else if (txt.indexOf('Email Id') !== -1) { $(this).find('.vcs-vbadge').replaceWith(renderBadgeHtml(v.checks.email)); }
            });
            updateBatchHeaderStats();
        });

        $modal.on('change', '.vcs-batch-category', function () {
            var card = findCardById($(this).data('card-id'));
            if (card) {
                card.categoryVal = $(this).val();
                card.saveError = '';
            }
        });

        $modal.on('change', '.vcs-batch-incnotes', function () {
            var card = findCardById($(this).data('card-id'));
            if (card) { card.includeNotes = $(this).is(':checked'); }
        });

        $modal.on('click', '.vcs-batch-phone-pill', function () {
            var card = findCardById($(this).data('card-id'));
            if (!card) { return; }
            card.fields.isd = String($(this).data('isd'));
            card.fields.mobile = String($(this).data('mobile'));
            card.verification = verifyCardDetails(card.fields, card.rawText, card.combinedPass2 || card.pass2, card.ocrWords, card.isQr, card.combinedPass3 || card.pass3, !(card.side2 && card.side2.sourceImage));
            card.status = (card.verification && card.verification.overall === 'invalid') ? 'invalid' : 'ready';
            renderBatchCards();
            updateBatchHeaderStats();
        });

        $modal.on('click', '.vcs-batch-use-pass2', function () {
            var card = findCardById($(this).data('card-id'));
            if (!card) { return; }
            var f = $(this).data('field');
            var val = $(this).data('val');
            if (f === 'mobile') {
                card.fields.mobile = String(val).replace(/^\+\d+\s*/, '');
            } else {
                card.fields[f] = val;
            }
            card.verification = verifyCardDetails(card.fields, card.rawText, card.combinedPass2 || card.pass2, card.ocrWords, card.isQr, card.combinedPass3 || card.pass3, !(card.side2 && card.side2.sourceImage));
            card.status = (card.verification && card.verification.overall === 'invalid') ? 'invalid' : 'ready';
            renderBatchCards();
            updateBatchHeaderStats();
        });

        $modal.on('change', '.vcs-batch-side2-input', function () {
            var card = findCardById($(this).data('card-id'));
            if (!card || !this.files || !this.files.length) { return; }
            handleSingleSideFile(this.files[0], 2, card);
            $(this).val('');
        });

        $modal.on('click', '.vcs-batch-preview', function () {
            var card = findCardById($(this).data('card-id'));
            if (!card) { return; }
            syncSinglePaneFromCard(card);
            switchViewMode('single');
        });

        $modal.on('click', '.vcs-batch-rotate', function () {
            var card = findCardById($(this).data('card-id'));
            if (!card || state.isScanning || state.isBatchScanning) { return; }
            card.rotation = (card.rotation + 90) % 360;
            card.thumbUrl = makeThumbDataUrl(card.sourceImage, card.rotation);
            card._skipScan2 = Boolean(card.side2 && card.side2.sourceImage && card.side2.rawText);
            renderBatchCards();
            scanSingleCard(card, true);
        });

        $modal.on('click', '.vcs-batch-rescan', function () {
            var card = findCardById($(this).data('card-id'));
            if (!card || state.isScanning || state.isBatchScanning) { return; }
            scanSingleCard(card, false);
        });

        $modal.on('click', '.vcs-batch-apply', function () {
            var card = findCardById($(this).data('card-id'));
            if (!card) { return; }
            card.status = 'applied';
            applyFieldsToVisitorForm($form, card.fields, card.includeNotes, card.rawText, card.categoryVal);
            updateBatchHeaderStats();
        });

        $modal.on('click', '.vcs-batch-remove', function () {
            var id = $(this).data('card-id');
            state.cards = $.grep(state.cards, function (c) { return c.id !== id; });
            if (state.activeCardId === id) {
                state.activeCardId = state.cards.length ? state.cards[0].id : null;
            }
            renderBatchCards();
            updateBatchHeaderStats();
        });

        $modal.on('click', '#vcsReverifyAllBtn', function () {
            $.each(state.cards, function (_, card) {
                card.verification = verifyCardDetails(card.fields, card.rawText, card.combinedPass2 || card.pass2, card.ocrWords, card.isQr, card.combinedPass3 || card.pass3, !(card.side2 && card.side2.sourceImage));
                card.status = (card.verification && card.verification.overall === 'invalid') ? 'invalid' : (card.status === 'invalid' ? 'ready' : card.status);
            });
            renderBatchCards();
            updateBatchHeaderStats();
            showAlert('All cards re-verified against their written card text.', 'success');
        });

        $modal.on('click', '#vcsSaveAllBtn', saveAllBatchCards);

        $modal.on('click', '#vcsApplyNextBtn', function () {
            var nextCard = null;
            $.each(state.cards, function (_, c) {
                if (c.status !== 'applied' && c.status !== 'saved' && !(c.verification && c.verification.overall === 'invalid')) {
                    nextCard = c;
                    return false;
                }
            });
            if (!nextCard) {
                showAlert('No valid remaining cards to apply. Please upload a valid visiting card.', 'warning');
                return;
            }
            nextCard.status = 'applied';
            applyFieldsToVisitorForm($form, nextCard.fields, nextCard.includeNotes, nextCard.rawText, nextCard.categoryVal);
            updateBatchHeaderStats();
        });

        // Page-level batch banner actions
        $(document).on('click', '#vcsBannerOpenBatch', function () {
            openScannerModal('batch');
        });
        $(document).on('click', '#vcsBannerApplyNext', function () {
            $('#vcsApplyNextBtn').trigger('click');
        });

        $modal.on('click', '#vcsResetBtn', resetScannerModal);
        $modal.on('click', '#vcsApplyBtn', function () {
            var active = findCardById(state.activeCardId);
            if (active && active.verification && active.verification.overall === 'invalid') {
                showAlert('Not a valid visiting card — please upload a valid visiting card.', 'danger');
                return;
            }
            var fields = {
                name: $('#vcsOutName').val(),
                company: $('#vcsOutCompany').val(),
                isd: $('#vcsOutIsd').val(),
                mobile: $('#vcsOutMobile').val(),
                email: $('#vcsOutEmail').val(),
                notes: $('#vcsOutNotes').val()
            };
            var includeNotes = $('#vcsIncludeNotes').is(':checked');
            var rawText = $('#vcsRawText').val();
            if (active) {
                active.fields = fields;
                active.includeNotes = includeNotes;
                active.status = 'applied';
            }
            applyFieldsToVisitorForm($form, fields, includeNotes, rawText, active ? active.categoryVal : '');
            updateBatchHeaderStats();
        });

        $modal.on('hidden.bs.modal', function () {
            stopCamera();
        });

        if (window.location.search.indexOf('scan=1') !== -1) {
            openScannerModal('single');
        }
    });
})(jQuery);
