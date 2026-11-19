{{-- Fills and drives the ticket popup (tech.partials.ticket-modal). --}}
<script>
    (function () {
        'use strict';

        /* ---------- modal views ---------- */
        const ticketModalEl = document.getElementById('ticketModal');
        const views = {
            quick: document.getElementById('viewQuick'),
            complete: document.getElementById('viewComplete'),
            blocked: document.getElementById('viewBlocked')
        };
        const cancelBtn = document.getElementById('modalCancelBtn');
        const completeSubmitBtn = document.getElementById('completeSubmitBtn');
        const blockedSubmitBtn = document.getElementById('blockedSubmitBtn');
        const completeForm = document.getElementById('completeForm');
        const blockedForm = document.getElementById('blockedForm');

        function showView(name) {
            Object.keys(views).forEach(function (key) {
                views[key].hidden = key !== name;
            });
            completeSubmitBtn.hidden = name !== 'complete';
            blockedSubmitBtn.hidden = name !== 'blocked';
            cancelBtn.textContent = 'Cancel';
            cancelBtn.closest('.modal-footer').hidden = name === 'quick';
        }

        function urgencyClass(level) {
            if (level === 'Urgent') return 'is-urgent';
            if (level === 'High') return 'is-high';
            return '';
        }

        // Each opener button carries its job data + the starting view.
        function fillTicketModal(button) {
            const id = button.dataset.id;
            completeForm.action = completeForm.dataset.urlTemplate.replace('__ID__', id);
            blockedForm.action = blockedForm.dataset.urlTemplate.replace('__ID__', id);

            document.getElementById('mqTicketId').textContent = '#' + (button.dataset.ticket || '');
            document.getElementById('mqHazard').firstChild.textContent = button.dataset.hazard || '—';
            document.getElementById('mqAsset').textContent = button.dataset.asset || '';
            document.getElementById('mqLocation').textContent = button.dataset.location || '—';

            document.getElementById('mqVisit').textContent = button.dataset.visit || 'No day set';
            document.getElementById('mqVisitFact').className = 'tp-fact is-' + (button.dataset.visitTone || 'none');
            const remarks = button.dataset.remarks || '';
            document.getElementById('mqInstructions').hidden = !remarks;
            document.getElementById('mqRemarks').textContent = remarks;

            const coords = (button.dataset.coords || '').replace(/\s/g, '');
            const hasCoords = coords.split(',').length === 2;
            const mapsLink = document.getElementById('mqMapsLink');
            mapsLink.href = 'https://www.google.com/maps?q=' + encodeURIComponent(coords);
            mapsLink.title = hasCoords ? 'Lat/Lng ' + coords : '';
            const streetView = document.getElementById('mqStreetViewLink');
            streetView.hidden = !hasCoords;
            streetView.href = 'https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=' + encodeURIComponent(coords);

            document.getElementById('mqDescription').textContent = '“' + (button.dataset.description || '—') + '”';
            const photoLink = document.getElementById('mqPhotoLink');
            photoLink.hidden = !button.dataset.photo;
            photoLink.href = button.dataset.photo || '#';
            document.getElementById('mqPhoto').src = button.dataset.photo || '';

            // Normal priority needs no tag; only High and Urgent are worth a glance.
            const urgency = document.getElementById('mqUrgency');
            const level = button.dataset.urgency || '';
            urgency.hidden = !level || level === 'Normal';
            urgency.textContent = level;
            urgency.className = 'tp-tag ' + urgencyClass(level);

            // Already escalated: no second blocker report (it would overwrite the first).
            const isBlocked = button.dataset.blocked === '1';
            document.getElementById('mqBlockerBtn').hidden = isBlocked;
            document.getElementById('mqHint').hidden = isBlocked;
            document.getElementById('mqBlockedHint').hidden = !isBlocked;
        }

        document.querySelectorAll('[data-ticket][data-view]').forEach(function (button) {
            button.addEventListener('click', function () {
                fillTicketModal(button);
                showView(button.dataset.view);
            });
        });

        document.querySelectorAll('.js-goto-view').forEach(function (button) {
            button.addEventListener('click', function () {
                showView(button.dataset.viewTarget);
            });
        });
        document.querySelectorAll('.js-back-quick').forEach(function (button) {
            button.addEventListener('click', function () {
                showView('quick');
            });
        });

        /* ---------- proof photo picker ---------- */
        const completePhotoInput = document.getElementById('completePhotoInput');
        const completePhotoBadge = document.getElementById('completePhotoBadge');
        const completePhotoRemove = document.getElementById('completePhotoRemove');

        function showCompletePhoto(file) {
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 10 * 1024 * 1024) {
                completePhotoInput.value = '';
                alert('Choose a JPG, PNG, or WEBP image under 10 MB.');
                return;
            }
            document.getElementById('completePhotoName').textContent = file.name;
            document.getElementById('completePhotoSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
            completePhotoBadge.classList.remove('d-none');
            completePhotoRemove.classList.remove('d-none');
        }
        completePhotoInput.addEventListener('change', function () {
            showCompletePhoto(completePhotoInput.files[0]);
        });
        completePhotoRemove.addEventListener('click', function () {
            completePhotoInput.value = '';
            completePhotoBadge.classList.add('d-none');
            completePhotoRemove.classList.add('d-none');
        });

        /* ---------- dirty-guard on modal close ---------- */
        function isDirty() {
            return document.getElementById('actionTaken').value.trim() !== ''
                || completePhotoInput.files.length > 0
                || document.getElementById('blockReason').value !== ''
                || document.getElementById('blockNote').value.trim() !== '';
        }
        ticketModalEl.addEventListener('hide.bs.modal', function (event) {
            if (ticketModalEl.dataset.submitted === '1') return;
            if (isDirty() && !window.confirm('Discard unsaved changes?')) {
                event.preventDefault();
            }
        });
        ticketModalEl.addEventListener('hidden.bs.modal', function () {
            if (ticketModalEl.dataset.submitted === '1') return;
            completeForm.reset();
            blockedForm.reset();
            completePhotoBadge.classList.add('d-none');
            completePhotoRemove.classList.add('d-none');
        });

        /* ---------- real submissions (posted to Laravel) ---------- */
        [[completeForm, completeSubmitBtn], [blockedForm, blockedSubmitBtn]].forEach(function (pair) {
            const form = pair[0];
            const button = pair[1];
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                    return;
                }
                ticketModalEl.dataset.submitted = '1';   // skip the discard prompt
                // interactions.js marks the button busy (spinner + no second press); only the label changes here.
                button.textContent = 'Sending…';
                cancelBtn.disabled = true;
            });
        });
    })();
</script>
