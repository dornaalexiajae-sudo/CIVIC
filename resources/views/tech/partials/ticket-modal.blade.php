{{-- Ticket popup: quick view, completion form and escalation form. Opened by any button carrying TechJob::modalAttributes(). --}}
@php $blockReasons = \App\Models\WorkOrder::BLOCK_REASONS; @endphp
<!-- ================= ACTION MODAL: quick view / completion / escalation ================= -->
<div class="modal fade" id="ticketModal" tabindex="-1" aria-label="Ticket actions" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header tp-mq-head">
                <p class="tp-meta mb-0"><span id="mqTicketId">#</span><span class="tp-tag" id="mqUrgency" hidden></span></p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">

                <!-- VIEW 1: TICKET QUICK VIEW -->
                <div id="viewQuick" class="tp-mq">
                    <h2 class="tp-job-title mt-0" id="mqHazard">—<span class="tp-asset" id="mqAsset"></span></h2>
                    <p class="tp-where"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span id="mqLocation">—</span></p>

                    <dl class="tp-facts">
                        <div class="tp-fact" id="mqVisitFact">
                            <dt>Visit</dt>
                            <dd><i class="bi bi-calendar-event" aria-hidden="true"></i><span id="mqVisit">—</span></dd>
                        </div>
                    </dl>
                    <div class="tp-instructions" id="mqInstructions" hidden>
                        <span class="tp-label"><i class="bi bi-clipboard-check me-1" aria-hidden="true"></i>Instructions</span>
                        <p id="mqRemarks"></p>
                    </div>

                    <div class="tp-report">
                        <a href="#" target="_blank" rel="noopener" class="tp-shot" id="mqPhotoLink" aria-label="Open the resident's photo">
                            <img src="" alt="" width="88" height="88" id="mqPhoto">
                        </a>
                        <div>
                            <span class="tp-label">Resident said</span>
                            <p class="tp-quote" id="mqDescription">—</p>
                        </div>
                    </div>

                    <div class="tp-actions mt-4">
                        <button type="button" class="btn btn-theme-green btn-lg tp-primary js-goto-view" data-view-target="complete">
                            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Mark as complete
                        </button>
                        <a href="#" target="_blank" rel="noopener" class="btn btn-outline-dark tp-secondary" id="mqMapsLink" aria-label="Navigate with Google Maps">
                            <i class="bi bi-sign-turn-right-fill me-2" aria-hidden="true"></i>Navigate
                        </a>
                        <a href="#" target="_blank" rel="noopener" class="btn btn-outline-dark tp-secondary" id="mqStreetViewLink" aria-label="See the spot in Google Street View">
                            <i class="bi bi-person-walking me-2" aria-hidden="true"></i>Street View
                        </a>
                        <button type="button" class="btn tp-blocker js-goto-view" data-view-target="blocked" id="mqBlockerBtn">
                            <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>Can't finish? Report a blocker
                        </button>
                        <p class="tp-hint" id="mqHint">An admin checks your proof photo, then closes the ticket.</p>
                        <p class="tp-hint" id="mqBlockedHint" hidden>The admin has your blocker and will reassign, unblock or escalate it. You can still finish the job if the problem clears.</p>
                    </div>
                </div>

                                    <!-- VIEW 2: COMPLETION FORM -->
                <div id="viewComplete" hidden>
                    <button type="button" class="btn btn-link btn-sm text-theme-green text-decoration-none p-0 mb-3 js-back-quick">
                        <i class="bi bi-arrow-left me-1"></i>Back to ticket details
                    </button>
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-check-circle-fill text-theme-green me-1"></i>Mark as complete</h6>
                    <p class="small text-muted mb-3">Submitting sets this ticket to <strong>awaiting admin verification</strong>. An admin reviews your proof photo before closure.</p>

                    <form id="completeForm" action="#" method="POST" enctype="multipart/form-data"
                        data-url-template="{{ route('tech.proof', ['workOrder' => '__ID__']) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="actionTaken" class="form-label small fw-bold text-dark">Action Taken / Material Used <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="actionTaken" name="action_taken" rows="3" minlength="5" maxlength="1000" placeholder="Describe actions taken..." required></textarea>
                        </div>

                        <div class="mb-1">
                            <label class="form-label small fw-bold text-dark">Proof Completion Photo <span class="text-danger">*</span></label>
                            <div class="p-3 text-center upload-area">
                                <div class="d-flex justify-content-center gap-2 mb-2">
                                    <label class="btn btn-sm btn-theme-green fw-bold mb-0" for="completePhotoInput">
                                        <i class="bi bi-camera-fill me-1"></i>Take after-repair photo
                                    </label>
                                    <label class="btn btn-sm btn-outline-secondary fw-semibold mb-0" for="completePhotoInput">
                                        <i class="bi bi-folder2-open me-1"></i>Choose File
                                    </label>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success p-2 small d-none" id="completePhotoBadge">
                                    <i class="bi bi-check-circle-fill me-1"></i><span id="completePhotoName"></span> (<span id="completePhotoSize"></span>)
                                </span>
                                <div>
                                    <button type="button" class="btn btn-link btn-sm text-danger p-0 small d-none" id="completePhotoRemove">
                                        <i class="bi bi-trash3 me-1"></i>Remove photo
                                    </button>
                                </div>
                                <input type="file" class="modal-file-input" id="completePhotoInput" name="proof_photo" accept="image/jpeg,image/png,image/webp" capture="environment" required>
                            </div>
                            <div class="small text-muted mt-1" style="font-size: 0.74rem;">JPG, PNG, or WEBP · Up to 10 MB · Required before admin verification.</div>
                        </div>
                    </form>
                </div>

                <!-- VIEW 3: BLOCKED / ESCALATION FORM -->
                <div id="viewBlocked" hidden>
                    <button type="button" class="btn btn-link btn-sm text-theme-green text-decoration-none p-0 mb-3 js-back-quick">
                        <i class="bi bi-arrow-left me-1"></i>Back to ticket details
                    </button>
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>Report Blocker / Escalate</h6>
                    <p class="small text-muted mb-3">The admin will see a Blocked flag on this ticket in their Reports list and can reassign, unblock, or escalate it.</p>

                    <form id="blockedForm" action="#" method="POST"
                        data-url-template="{{ route('tech.block', ['workOrder' => '__ID__']) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="blockReason" class="form-label small fw-bold text-dark">Reason <span class="text-danger">*</span></label>
                            <select class="form-select" id="blockReason" name="block_reason" required>
                                <option value="" selected disabled>Select a reason</option>
                                @foreach ($blockReasons as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-1">
                            <label for="blockNote" class="form-label small fw-bold text-dark">Details <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea class="form-control" id="blockNote" name="block_note" rows="3" maxlength="500" placeholder="Add any details that help the admin act on this..."></textarea>
                        </div>
                    </form>
                </div>

            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary fw-semibold" data-bs-dismiss="modal" id="modalCancelBtn">Close</button>
                <button type="submit" form="completeForm" class="btn btn-theme-green fw-bold px-4 modal-submit-btn" id="completeSubmitBtn" hidden>
                    <i class="bi bi-cloud-upload-fill me-2"></i>Submit for admin verification
                </button>
                <button type="submit" form="blockedForm" class="btn btn-danger fw-bold px-4 modal-submit-btn" id="blockedSubmitBtn" hidden>
                    <i class="bi bi-send-fill me-2"></i>Escalate ticket
                </button>
            </div>
        </div>
    </div>
</div>
