/* CivicPatrol: loads one report into the slide-over drawer.

   Usage:   window.cpLoadReport(123)      // 123 = reports.id (the map popup button calls this)
   Backend: GET /map/reports/{id}         // ReportDetailController@show

   The drawer markup (resources/views/components/detail-drawer.blade.php) opts in with data
   attributes, so this script never depends on your class names:

     data-cp-field="reference_code | status_label | category_label | barangay | landmark |
                    location_details | asset_tag | assigned_unit | reported_at | resolved_at"
     data-cp-photo="before"  /  data-cp-photo="after"      (a container; gets an <img> or a placeholder)
     data-cp-timeline                                      (an <ol>/<ul>; gets one <li> per update)
     data-cp-error                                         (optional element shown when loading fails)

   Extra hooks added to the elements automatically:
     [data-state="empty|pending|ready"] on each photo container, class .is-current on the newest
     timeline item while the report is still open, and class .is-loading on #cpDrawer while fetching. */
(function () {
    'use strict';

    var URL_TEMPLATE = window.CP_REPORT_URL || '/map/reports/:id';
    var TZ = 'Asia/Manila';
    var lastRequest = 0;
    var controller = null;

    function fmtDate(iso) {
        if (!iso) return '';
        var d = new Date(iso);
        if (isNaN(d)) return '';
        return new Intl.DateTimeFormat('en-PH', {
            timeZone: TZ, month: 'short', day: 'numeric', year: 'numeric',
            hour: 'numeric', minute: '2-digit', hour12: true
        }).format(d);
    }
    function fmtShort(iso) {
        if (!iso) return '';
        var d = new Date(iso);
        if (isNaN(d)) return '';
        return new Intl.DateTimeFormat('en-PH', {
            timeZone: TZ, month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit', hour12: true
        }).format(d);
    }
    function el(tag, cls, text) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (text != null) e.textContent = text;   // textContent only: report text is user-supplied
        return e;
    }

    function setFields(data) {
        var values = {
            reference_code: data.reference_code,
            status_label: data.status_label,
            category_label: data.category_label,
            barangay: data.barangay || 'Not specified',
            landmark: data.landmark,
            location_details: data.location_details,
            asset_tag: data.asset_tag,
            assigned_unit: data.assigned_unit || 'Not yet assigned',
            reported_at: fmtDate(data.reported_at),
            resolved_at: fmtDate(data.resolved_at)
        };
        document.querySelectorAll('[data-cp-field]').forEach(function (node) {
            var v = values[node.getAttribute('data-cp-field')];
            node.textContent = v == null ? '' : v;
        });
    }

    function setPhoto(kind, url, data, isOpen) {
        document.querySelectorAll('[data-cp-photo="' + kind + '"]').forEach(function (box) {
            box.textContent = '';
            if (url) {
                var img = document.createElement('img');
                img.src = url;
                img.alt = kind === 'before' ? 'Photo submitted with the report' : 'Proof of repair';
                img.loading = 'lazy';
                img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;cursor:zoom-in';
                img.addEventListener('click', function () { window.open(url, '_blank', 'noopener'); });
                img.addEventListener('error', function () {      // file missing or unreadable
                    box.textContent = '';
                    box.setAttribute('data-state', 'empty');
                    box.appendChild(el('span', 'cp-photo-note', 'Photo unavailable'));
                });
                box.appendChild(img);
                box.setAttribute('data-state', 'ready');
            } else {
                var pending = kind === 'after' && isOpen;
                box.setAttribute('data-state', pending ? 'pending' : 'empty');
                box.appendChild(el('span', 'cp-photo-note',
                    pending ? 'Pending repair' : (kind === 'before' ? 'No photo submitted' : 'No photo')));
            }
        });
    }

    function setTimeline(data, isOpen) {
        document.querySelectorAll('[data-cp-timeline]').forEach(function (list) {
            list.textContent = '';
            var items = data.timeline || [];
            items.forEach(function (u, i) {
                var li = el('li', 'cp-tl-item' + (i === items.length - 1 && isOpen ? ' is-current' : ''));
                li.appendChild(el('div', 'cp-tl-title', u.title));
                var meta = fmtShort(u.created_at) + (u.note ? ' \u2014 ' + u.note : '');
                li.appendChild(el('div', 'cp-tl-meta', meta));
                list.appendChild(li);
            });
        });
    }

    function render(data) {
        var isOpen = data.status !== 'resolved' && data.status !== 'rejected';
        setFields(data);
        setPhoto('before', data.photos && data.photos.before, data, isOpen);
        setPhoto('after', data.photos && data.photos.after, data, isOpen);
        setTimeline(data, isOpen);
        document.querySelectorAll('[data-cp-error]').forEach(function (n) { n.hidden = true; });
    }

        function setPhoto(kind, url, data, isOpen) {
        document.querySelectorAll('[data-cp-photo="' + kind + '"]').forEach(function (box) {
            box.textContent = '';
            if (url) {
                var img = document.createElement('img');
                img.src = url;
                img.alt = kind === 'before' ? 'Photo submitted with the report' : 'Proof of repair';
                img.loading = 'lazy';
                img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;cursor:zoom-in';
                img.addEventListener('click', function () { window.open(url, '_blank', 'noopener'); });
                img.addEventListener('error', function () {      // file missing or unreadable
                    box.textContent = '';
                    box.setAttribute('data-state', 'empty');
                    box.appendChild(el('span', 'cp-photo-note', 'Photo unavailable'));
                });
                box.appendChild(img);
                box.setAttribute('data-state', 'ready');
            } else {
                var awaiting = kind === 'after' && data.after_state === 'awaiting_verification';
                var pending = kind === 'after' && (awaiting || isOpen);
                var text = kind === 'before' ? 'No photo submitted'
                    : (awaiting ? 'Pending verification' : (isOpen ? 'Pending repair' : 'No photo'));
                box.setAttribute('data-state', pending ? 'pending' : 'empty');
                box.appendChild(el('span', 'cp-photo-note', text));
            }
        });
    }

    function showError(message) {
        var nodes = document.querySelectorAll('[data-cp-error]');
        nodes.forEach(function (n) { n.textContent = message; n.hidden = false; });
        if (!nodes.length) console.error('Report details failed to load:', message);
    }

    window.cpLoadReport = function (id) {
        id = parseInt(id, 10);
        if (!id) return;
        var drawer = document.getElementById('cpDrawer');
        if (typeof window.cpOpenDrawer === 'function') window.cpOpenDrawer();
        if (drawer) drawer.classList.add('is-loading');

        if (controller) controller.abort();             // a newer click supersedes an older request
        controller = window.AbortController ? new AbortController() : null;
        var mine = ++lastRequest;

        fetch(URL_TEMPLATE.replace(':id', id), {
            headers: { 'Accept': 'application/json' },
            signal: controller ? controller.signal : undefined
        })
            .then(function (res) {
                if (res.status === 404) throw new Error('This report is no longer available.');
                if (!res.ok) throw new Error('Could not load this report (HTTP ' + res.status + ').');
                return res.json();
            })
            .then(function (data) { if (mine === lastRequest) render(data); })
            .catch(function (err) {
                if (err.name === 'AbortError' || mine !== lastRequest) return;
                showError(err.message);
            })
            .finally(function () {
                if (mine === lastRequest && drawer) drawer.classList.remove('is-loading');
            });
    };
})();