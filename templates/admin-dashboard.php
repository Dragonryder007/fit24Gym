<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require __DIR__ . '/../includes/seo-head.php'; ?>
    <?php require __DIR__ . '/../includes/favicon-links.php'; ?>
    <?php require __DIR__ . '/../includes/gtag.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= h_asset('/css/admin-dashboard.css') ?>">
</head>

<body>
    <script>
        var currentPreviewMemberIndex = -1;

        function mfEscapeHtml(s) {
            if (s == null || s === '') return '';
            return String(s)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        /** Display date as DD/MM/YYYY (storage remains Y-m-d). */
        function formatDateDMY(raw) {
            if (raw == null || raw === '') return '';
            var s = String(raw).split('T')[0].trim();
            var m = s.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (m) return m[3] + '/' + m[2] + '/' + m[1];
            return s;
        }

        function memberRegulationsAccepted(user) {
            var v = user && user.regulationsAccepted;
            return v === true || v === 1 || v === '1';
        }

        function memberFormFilledDisplay(user) {
            if (!user || user.formFilledDate == null || user.formFilledDate === '') return '—';
            var d = formatDateDMY(user.formFilledDate);
            return d ? mfEscapeHtml(d) : '—';
        }

        function getClubRegulationsBodyHtml() {
            return '<p class="mf-reg-intro">Below rules are formulated to ensure safe &amp; optimum use of facilities. Request all members to co-operate.</p>' +
                '<ul class="mf-reg-list">' +
                '<li><strong>Working hours:</strong> 5.00 am to 11.00 pm</li>' +
                '<li><strong>Biometric access:</strong> Members are requested to place the palm on the machine to capture attendance on a daily basis.</li>' +
                '<li><strong>Club usage:</strong> You will be eligible to use the club facility only after complete payment.</li>' +
                '<li><strong>Valuables:</strong> The club holds no responsibility for theft and loss of valuables.</li>' +
                '<li><strong>Hygiene and cleanliness:</strong> We request you to carry a separate pair of shoes to workout in the club and avoid damage to equipment by dust.</li>' +
                '<li><strong>Offers:</strong> Prices and offers are subjected to change at any time as per business requirements at the sole discretion of Fit24 JP Nagar.</li>' +
                '<li><strong>Fitness assessments:</strong> Shall be offered on appointments only.</li>' +
                '<li><strong>Injury clause:</strong> In the event of injury while on Fit24 JP Nagar premises or during a Fit24 JP Nagar sponsored event, management will not hold anybody responsible and the club will not provide any form of damage or relief, including claims.</li>' +
                '<li><strong>Medical clearance:</strong> Members with medical conditions are requested to carry a Doctor\'s clearance certificate before taking up any exercise program. Members below 16 years should be accompanied by an adult above 18 years.</li>' +
                '<li><strong>Membership cancellation:</strong> No refunds will be given in the event of membership cancellation.</li>' +
                '<li><strong>Membership transfer:</strong> Cannot be transferred.</li>' +
                '<li><strong>Upgrade option:</strong> A membership benefit that allows an eligible member to upgrade to a longer duration or higher time slot by paying the difference within 10 days of enrollment date.</li>' +
                '<li><strong>Queries/feedback:</strong> For any queries, feedback or suggestions, write to contact@fit24.fitness</li>' +
                '</ul>' +
                '<h4 class="mf-reg-guidelines-h">Member guidelines</h4>' +
                '<ul class="mf-reg-list">' +
                '<li>Members enjoy one check-in per day for an exclusive and focused experience.</li>' +
                '<li>To ensure the highest standards of training and safety, sessions are conducted only by our in-house certified trainers.</li>' +
                '<li>We request you to kindly re-rack all weights after use and place them in their designated areas.</li>' +
                '<li>For the comfort and safety of all members, dropping weights is not permitted.</li>' +
                '<li>Memberships are non-refundable.</li>' +
                '<li>All guidelines are curated by the management to maintain a premium training environment.</li>' +
                '</ul>' +
                '<h4 class="mf-reg-guidelines-h">Guidelines to start your workout plan</h4>' +
                '<ul class="mf-reg-list">' +
                '<li>Please ask for a 3-day orientation plan.</li>' +
                '<li>Fix an appointment with a fitness trainer to understand your fitness level.</li>' +
                '<li>Carry your workout clothes &amp; shoes when you come for assessment.</li>' +
                '<li>Maintain a meal gap of 2–3 hours for accurate fitness test results. Do not come on an empty stomach.</li>' +
                '<li>Collect your exercise prescription from the trainers.</li>' +
                '</ul>';
        }

        function getMemberAcceptanceHtml(user) {
            if (memberRegulationsAccepted(user)) {
                return '<div class="mf-accept-row mf-accept-yes">' +
                    '<input type="checkbox" class="mf-accept-cb" checked disabled aria-checked="true">' +
                    '<span class="mf-accept-label-text">I have read and accept the club regulations and workout guidelines.</span></div>';
            }
            return '<div class="mf-accept-row mf-accept-legacy">' +
                '<input type="checkbox" class="mf-accept-cb" disabled aria-checked="false">' +
                '<span class="mf-accept-label-text">Acceptance not stored for this record (legacy registration).</span></div>';
        }

        function pdfSectionTitle(text) {
            return '<div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.75px;color:#e8c84a;margin:10px 0 6px;padding:6px 10px;background:rgba(232,200,74,0.08);border-radius:3px;border-left:3px solid #e8c84a;">' + text + '</div>';
        }

        function pdfDetailRow(label, value) {
            return '<div style="display:grid;grid-template-columns:138px 1fr;column-gap:14px;row-gap:2px;padding:6px 0;border-bottom:1px solid #2a2a2a;align-items:start;box-sizing:border-box;">' +
                '<div style="color:#a8a8a8;font-size:8.5px;font-weight:600;text-transform:uppercase;letter-spacing:0.3px;line-height:1.35;">' + label + '</div>' +
                '<div style="color:#f0f0f0;font-size:9.5px;font-weight:500;line-height:1.4;word-wrap:break-word;">' + value + '</div></div>';
        }

        function getClubRegulationsPdfContentHtml() {
            var ul = 'margin:4px 0 0;padding:0 0 0 15px;list-style-type:disc;font-size:8.5px;line-height:1.36;color:#d6d6d6;';
            var li = 'margin:0 0 2.5px 0;padding:0;color:#e4e4e4;';
            var strong = 'color:#e8c84a;font-weight:700;';
            var intro = '<p style="margin:0 0 6px;color:#9a9a9a;font-size:8.5px;line-height:1.42;">Below rules are formulated to ensure safe &amp; optimum use of facilities. Request all members to co-operate.</p>';
            var hReg = '<div style="font-size:9.5px;font-weight:700;color:#f5f5f5;margin:6px 0 4px;">Club regulation</div>';
            var hGuide = '<div style="font-size:8.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.65px;color:#e8c84a;margin:7px 0 5px;padding:6px 10px;background:rgba(232,200,74,0.08);border-radius:3px;border-left:3px solid #e8c84a;">Guidelines to start your workout plan</div>';
            var list1 = '<ul style="' + ul + '">' +
                '<li style="' + li + '"><strong style="' + strong + '">Working hours:</strong> 5.00 am to 11.00 pm</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Biometric access:</strong> Members are requested to place the palm on the machine to capture attendance on a daily basis.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Club usage:</strong> You will be eligible to use the club facility only after complete payment.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Valuables:</strong> The club holds no responsibility for theft and loss of valuables.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Hygiene and cleanliness:</strong> We request you to carry a separate pair of shoes to workout in the club and avoid damage to equipment by dust.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Offers:</strong> Prices and offers are subjected to change at any time as per business requirements at the sole discretion of Fit24 JP Nagar.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Fitness assessments:</strong> Shall be offered on appointments only.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Injury clause:</strong> In the event of injury while on Fit24 JP Nagar premises or during a Fit24 JP Nagar sponsored event, management will not hold anybody responsible and the club will not provide any form of damage or relief, including claims.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Medical clearance:</strong> Members with medical conditions are requested to carry a Doctor\'s clearance certificate before taking up any exercise program. Members below 16 years should be accompanied by an adult above 18 years.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Membership cancellation:</strong> No refunds will be given in the event of membership cancellation.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Membership transfer:</strong> Cannot be transferred.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Upgrade option:</strong> A membership benefit that allows an eligible member to upgrade to a longer duration or higher time slot by paying the difference within 10 days of enrollment date.</li>' +
                '<li style="' + li + '"><strong style="' + strong + '">Queries/feedback:</strong> For any queries, feedback or suggestions, write to contact@fit24.fitness</li></ul>';
            var hMember = '<div style="font-size:8.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.65px;color:#e8c84a;margin:7px 0 5px;padding:6px 10px;background:rgba(232,200,74,0.08);border-radius:3px;border-left:3px solid #e8c84a;">Member guidelines</div>';
            var listMember = '<ul style="' + ul + '">' +
                '<li style="' + li + '">Members enjoy one check-in per day for an exclusive and focused experience.</li>' +
                '<li style="' + li + '">To ensure the highest standards of training and safety, sessions are conducted only by our in-house certified trainers.</li>' +
                '<li style="' + li + '">We request you to kindly re-rack all weights after use and place them in their designated areas.</li>' +
                '<li style="' + li + '">For the comfort and safety of all members, dropping weights is not permitted.</li>' +
                '<li style="' + li + '">Memberships are non-refundable.</li>' +
                '<li style="' + li + '">All guidelines are curated by the management to maintain a premium training environment.</li></ul>';
            var list2 = '<ul style="' + ul + '">' +
                '<li style="' + li + '">Please ask for a 3-day orientation plan.</li>' +
                '<li style="' + li + '">Fix an appointment with a fitness trainer to understand your fitness level.</li>' +
                '<li style="' + li + '">Carry your workout clothes &amp; shoes when you come for assessment.</li>' +
                '<li style="' + li + '">Maintain a meal gap of 2–3 hours for accurate fitness test results. Do not come on an empty stomach.</li>' +
                '<li style="' + li + '">Collect your exercise prescription from the trainers.</li></ul>';
            return intro + hReg + list1 + hMember + listMember + hGuide + list2;
        }

        function getPdfAcceptanceBlock(user) {
            var ok = memberRegulationsAccepted(user);
            var boxOk = 'margin-top:8px;margin-bottom:0;padding:8px 12px;border:1px solid rgba(232,200,74,0.45);background:rgba(232,200,74,0.06);border-radius:4px;font-size:8.5px;line-height:1.45;color:#e8e4dc;';
            var boxLegacy = 'margin-top:8px;margin-bottom:0;padding:8px 12px;border:1px solid #3a3a3a;background:rgba(0,0,0,0.25);border-radius:4px;font-size:8.5px;line-height:1.45;color:#888;';
            if (ok) {
                return '<div style="' + boxOk + '"><span style="font-size:12px;line-height:1;vertical-align:middle;margin-right:6px;color:#e8c84a;">&#9745;</span>' +
                    '<strong style="color:#e8c84a;">Accepted</strong><span style="color:#cfcfcf;"> — I have read and accept the club regulations and workout guidelines.</span></div>';
            }
            return '<div style="' + boxLegacy + '"><span style="font-size:12px;line-height:1;vertical-align:middle;margin-right:6px;color:#666;">&#9744;</span>' +
                '<span style="color:#999;">Acceptance not stored for this record (legacy registration).</span></div>';
        }

        function getMemberFormHtml(user) {
            var enrollDate = user.registrationDate ? (formatDateDMY(user.registrationDate) || '-') : '-';
            var dobDisplay = user.dob ? (formatDateDMY(user.dob) || user.dob) : '-';
            var sec = user.secondaryNo ? '<div class="mf-row"><div class="mf-label">Emergency Contact</div><div class="mf-value">' + mfEscapeHtml(user.secondaryNo) + '</div></div>' : '';
            return '<img src="/img/logo.png" alt="FIT24" class="mf-logo">' +
                '<div class="mf-title">MEMBERSHIP ENROLLMENT</div>' +
                '<div class="mf-enroll-sub">Member details &amp; regulations (same as public form)</div>' +
                '<div class="mf-row"><div class="mf-label">Full Name</div><div class="mf-value">' + mfEscapeHtml(user.name || '-') + '</div></div>' +
                '<div class="mf-row"><div class="mf-label">Residential Address</div><div class="mf-value">' + mfEscapeHtml(user.address || '-') + '</div></div>' +
                '<div class="mf-row"><div class="mf-label">Primary Contact</div><div class="mf-value">' + mfEscapeHtml(user.primaryNo || '-') + '</div></div>' +
                sec +
                '<div class="mf-row"><div class="mf-label">Email Address</div><div class="mf-value">' + mfEscapeHtml(user.email || '-') + '</div></div>' +
                '<div class="mf-row"><div class="mf-label">Date of Birth</div><div class="mf-value">' + mfEscapeHtml(dobDisplay) + '</div></div>' +
                '<div class="mf-row"><div class="mf-label">Date</div><div class="mf-value">' + memberFormFilledDisplay(user) + '</div></div>' +
                '<div class="mf-row"><div class="mf-label">Enrollment date</div><div class="mf-value">' + mfEscapeHtml(enrollDate) + '</div></div>' +
                '<div class="mf-reg-section">' +
                '<div class="mf-label">Club regulations</div>' +
                '<details class="mf-reg-details" open>' +
                '<summary>Expand to read club regulations &amp; workout guidelines</summary>' +
                '<div class="mf-reg-scroll">' +
                '<h3 class="mf-reg-h3">Club regulation</h3>' +
                getClubRegulationsBodyHtml() +
                '</div></details>' +
                getMemberAcceptanceHtml(user) +
                '</div>' +
                '<div class="mf-sig"><div class="mf-label">Authorization Signature</div>' +
                (user.signature ? '<img src="' + user.signature + '" alt="Signature">' : '<span>-</span>') + '</div>';
        }

        function getMemberFormHtmlForPdf(user) {
            var enrollDate = user.registrationDate ? (formatDateDMY(user.registrationDate) || '—') : '—';
            var dobPdf = user.dob ? (formatDateDMY(user.dob) || user.dob) : '—';
            var root = 'box-sizing:border-box;width:100%;max-width:900px;margin:0 auto;background:#121212;color:#e8e8e8;font-family:Barlow, \'Segoe UI\', Arial, sans-serif;padding:16px 20px 18px;border:1px solid #2d2d2d;border-radius:4px;';
            var head = '<div style="text-align:center;padding-bottom:12px;margin-bottom:4px;border-bottom:1px solid #2a2a2a;">' +
                '<img src="/img/logo.png" alt="FIT24" style="height:36px;width:auto;display:block;margin:0 auto 8px;" />' +
                '<div style="font-size:12px;font-weight:700;letter-spacing:1px;color:#e8c84a;">MEMBERSHIP ENROLLMENT</div>' +
                '<div style="font-size:8.5px;color:#888;margin-top:4px;letter-spacing:0.2px;">Member details &amp; regulations · FIT24 JP Nagar</div></div>';

            var rows = pdfDetailRow('Full name', mfEscapeHtml(user.name || '—')) +
                pdfDetailRow('Residential address', mfEscapeHtml(user.address || '—')) +
                pdfDetailRow('Primary contact', mfEscapeHtml(user.primaryNo || '—')) +
                (user.secondaryNo ? pdfDetailRow('Emergency contact', mfEscapeHtml(user.secondaryNo)) : '') +
                pdfDetailRow('Email address', mfEscapeHtml(user.email || '—')) +
                pdfDetailRow('Date of birth', mfEscapeHtml(dobPdf)) +
                pdfDetailRow('Date', memberFormFilledDisplay(user)) +
                pdfDetailRow('Enrollment date', mfEscapeHtml(enrollDate));

            var detailsBlock = '<div style="margin:0;padding:0 0 2px;">' + rows + '</div>';

            var regsWrap = '<div style="margin:2px 0 0;padding:0 0 4px;">';
            var regsIntro = '<div style="font-size:8.5px;color:#9a9a9a;margin:0 0 6px;line-height:1.42;">Complete club regulations and workout guidelines as acknowledged at enrollment.</div>';
            var regsClose = '</div>';

            var closingBlock = '<div style="margin-top:10px;padding-top:12px;border-top:1px solid #2a2a2a;">' +
                getPdfAcceptanceBlock(user) +
                '<div style="margin-top:12px;">' +
                '<div style="font-size:8.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.55px;color:#a8a8a8;margin-bottom:4px;">Authorization signature</div>' +
                '<div style="border:1px solid #3d3d3d;border-radius:4px;background:rgba(0,0,0,0.35);padding:6px 10px 4px;">' +
                (user.signature
                    ? '<img src="' + user.signature + '" alt="" style="max-height:34px;max-width:200px;display:block;" />'
                    : '<span style="color:#666;font-size:8px;display:block;padding:2px 0 0;">No signature on file</span>') +
                '<div style="margin-top:3px;border-bottom:1px solid #4a4a4a;"></div>' +
                '</div></div>' +
                '<div style="margin-top:12px;padding-top:10px;border-top:1px solid #2a2a2a;font-size:7.5px;color:#666;text-align:center;line-height:1.45;">This document was generated electronically from the FIT24 membership system.<br />For queries: contact@fit24.fitness</div>' +
                '</div>';

            return '<div class="mf-pdf-print-root" style="' + root + '">' + head +
                pdfSectionTitle('Applicant details') + detailsBlock +
                pdfSectionTitle('Club regulations &amp; workout guidelines') + regsWrap + regsIntro + getClubRegulationsPdfContentHtml() + regsClose +
                closingBlock + '</div>';
        }

        function openMemberPreview(idx) {
            var users = window.membersData;
            if (!users || !users[idx]) return;
            currentPreviewMemberIndex = idx;
            var user = users[idx];
            document.getElementById('memberFormContent').innerHTML = getMemberFormHtml(user);
            document.getElementById('memberPreviewOverlay').classList.add('active');
        }

        function closeMemberPreview() {
            document.getElementById('memberPreviewOverlay').classList.remove('active');
            currentPreviewMemberIndex = -1;
        }

        function saveMemberAsPdf(element, filename, closeModal) {
            // Higher scale + PNG: raster PDFs from html2canvas look blurry with JPEG and scale:2 — more pixels + lossless keeps text sharper when scaled to A4.
            var captureScale = Math.min(4, Math.max(2.5, (typeof window.devicePixelRatio === 'number' ? window.devicePixelRatio : 1) * 2.5));
            html2canvas(element, { scale: captureScale, backgroundColor: '#121212', useCORS: true, logging: false }).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');
                var pdf = new (window.jspdf || jspdf).jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait' });
                var pdfW = pdf.internal.pageSize.getWidth();
                var pdfH = pdf.internal.pageSize.getHeight();
                pdf.setFillColor(18, 18, 18);
                pdf.rect(0, 0, pdfW, pdfH, 'F');
                var margin = 4;
                var innerW = pdfW - 2 * margin;
                var innerH = pdfH - 2 * margin;
                var imgW = innerW;
                var imgH = (canvas.height * imgW) / canvas.width;
                if (imgH > innerH) {
                    var fitScale = innerH / imgH;
                    imgH = innerH;
                    imgW = imgW * fitScale;
                }
                var x = margin + (innerW - imgW) / 2;
                var y = margin + (innerH - imgH) / 2;
                pdf.addImage(imgData, 'PNG', x, y, imgW, imgH);
                pdf.save(filename);
                if (closeModal) closeMemberPreview();
            }).catch(function(err) {
                console.error(err);
                alert('Could not create PDF. Try again or use another browser.');
            });
        }

        function downloadMemberPDF(idx) {
            var users = window.membersData;
            if (!users || !users[idx]) return;
            var user = users[idx];
            var temp = document.createElement('div');
            temp.style.cssText = 'position:absolute;left:-9999px;top:0;width:920px;background:#121212;padding:0;';
            temp.innerHTML = getMemberFormHtmlForPdf(user);
            document.body.appendChild(temp);
            var el = temp.firstElementChild;
            saveMemberAsPdf(el, 'FIT24_Member_' + (user.name || 'Member').replace(/\s+/g, '_') + '.pdf', false);
            setTimeout(function() { if (temp.parentNode) document.body.removeChild(temp); }, 4000);
        }

        function downloadMemberPDFFromModal() {
            var users = window.membersData;
            var idx = currentPreviewMemberIndex;
            if (!users || idx < 0 || !users[idx]) return;
            var user = users[idx];
            var temp = document.createElement('div');
            temp.style.cssText = 'position:absolute;left:-9999px;top:0;width:920px;background:#121212;padding:0;';
            temp.innerHTML = getMemberFormHtmlForPdf(user);
            document.body.appendChild(temp);
            var el = temp.firstElementChild;
            saveMemberAsPdf(el, 'FIT24_Member_' + (user.name || 'Member').replace(/\s+/g, '_') + '.pdf', true);
            setTimeout(function() { if (temp.parentNode) document.body.removeChild(temp); }, 4000);
        }

        function switchPanel(panelId) {
            document.querySelectorAll('.content-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
            var panel = document.getElementById(panelId + 'Panel');
            if (panel) panel.classList.add('active');
            var navEl = document.querySelector('.nav-item[data-panel="' + panelId + '"]');
            if (navEl) navEl.classList.add('active');
            var titles = { dashboard: 'ANALYTICS', registrations: 'REGISTERED MEMBERS', leads: 'WHATSAPP LEADS', membershipForm: 'SHARE MEMBERSHIP FORM', activity: 'WEBSITE ACTIVITY' };
            document.getElementById('panelTitle').textContent = titles[panelId] || 'DASHBOARD';
            if (panelId === 'membershipForm') initMembershipShareHub();
        }
        function getMembershipFormUrl() {
            return window.location.origin + '/membership-form.php';
        }
        function initMembershipShareHub() {
            var url = getMembershipFormUrl();
            var urlInput = document.getElementById('membershipFormUrl');
            var qrImg = document.getElementById('membershipFormQr');
            var qrDownload = document.getElementById('qrDownloadLink');
            var waBtn = document.getElementById('whatsappShareBtn');
            var openBtn = document.getElementById('openFormBtn');
            if (urlInput) urlInput.value = url;
            if (qrImg) qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(url);
            if (qrDownload) qrDownload.setAttribute('data-qr-url', 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' + encodeURIComponent(url));
            if (waBtn) waBtn.href = 'https://wa.me/?text=' + encodeURIComponent(url + '\n\nJoin FIT24 Fitness Club! Register here.');
            if (openBtn) openBtn.href = url;
        }
        function shareWhatsApp(e) {
            var url = getMembershipFormUrl();
            if (navigator.share) {
                e.preventDefault();
                navigator.share({
                    title: 'Join FIT24 Fitness Club',
                    text: 'Register here',
                    url: url
                }).then(function() { }).catch(function() {
                    window.open('https://wa.me/?text=' + encodeURIComponent(url + '\n\nJoin FIT24 Fitness Club! Register here.'), '_blank');
                });
            }
        }
        function downloadQrCode(e) {
            e.preventDefault();
            var link = document.getElementById('qrDownloadLink');
            var qrUrl = link && link.getAttribute('data-qr-url');
            if (!qrUrl) return;
            fetch(qrUrl).then(function(r) { return r.blob(); }).then(function(blob) {
                var a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = 'FIT24-Membership-Form-QR.png';
                a.click();
                URL.revokeObjectURL(a.href);
            }).catch(function() {
                window.open(qrUrl, '_blank');
            });
        }
        function copyMembershipLink() {
            var url = getMembershipFormUrl();
            navigator.clipboard.writeText(url).then(function() {
                var toast = document.getElementById('copyToast');
                if (toast) { toast.classList.add('show'); setTimeout(function() { toast.classList.remove('show'); }, 2000); }
            }).catch(function() {
                var input = document.getElementById('membershipFormUrl');
                if (input) { input.select(); document.execCommand('copy'); }
            });
        }
    </script>
    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>
    <aside class="sidebar" id="adminSidebar" aria-label="Admin navigation">
        <div class="sidebar-scroll">
            <img src="/img/logo.png" alt="FIT24" class="logo" width="108" height="36" decoding="async">
        <div class="nav-section-label">MAIN</div>
        <ul class="nav-list">
            <li class="nav-item active" data-panel="dashboard"><i class="fa-solid fa-chart-line"></i> Dashboard</li>
            <li class="nav-item" data-panel="registrations"><i class="fa-solid fa-users"></i> Members</li>
            <li class="nav-item" data-panel="leads"><i class="fa-solid fa-comments"></i> Leads</li>
            <li class="nav-item" data-panel="membershipForm"><i class="fa-solid fa-share-nodes"></i> Membership Form</li>
        </ul>
        <div class="nav-section-label">ANALYTICS</div>
        <ul class="nav-list">
            <li class="nav-item" data-panel="activity"><i class="fa-solid fa-globe"></i> Activity</li>
        </ul>
        </div>
        <div class="sidebar-footer">
            <div class="profile-chip">
                <div class="profile-chip-avatar">A</div>
                <div>
                    <div class="profile-chip-name">Admin</div>
                    <div class="profile-chip-role">FIT24 Manager</div>
                </div>
            </div>
        </div>
    </aside>
    <main class="main-content" id="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button type="button" class="hamburger-btn" id="adminHamburger" aria-label="Open menu" aria-expanded="false" aria-controls="adminSidebar">
                    <span></span><span></span><span></span>
                </button>
            <h1 id="panelTitle" class="topbar-title">ANALYTICS</h1>
            </div>
            <div class="topbar-right">
                <span class="live-badge">LIVE</span>
                <span class="topbar-date" id="currentDate"></span>
                <button type="button" class="logout-btn logout-topbar" id="adminLogoutBtn">Logout</button>
            </div>
        </div>

        <div id="dashboardFetchError" class="dashboard-fetch-error" role="alert" hidden></div>

        <div class="content-area">
        <div id="dashboardPanel" class="content-panel active">
            <div class="section-title">Overview</div>
            <div class="stats-grid">
                <div class="stat-card stat-gold" data-panel="registrations">
                    <span class="stat-emoji">👥</span>
                    <div class="stat-value" id="totalMembers">0</div>
                    <div class="stat-label">Registered Members</div>
                    <div class="stat-subtext"><span class="dot" style="background:var(--gold)"></span> Active members</div>
                </div>
                <div class="stat-card stat-red" data-panel="leads">
                    <span class="stat-emoji">💬</span>
                    <div class="stat-value" id="totalLeads">0</div>
                    <div class="stat-label">Total Leads (Chat)</div>
                    <div class="stat-subtext"><span class="dot" style="background:var(--red)"></span> WhatsApp enquiries</div>
                </div>
                <div class="stat-card stat-purple" data-panel="activity">
                    <span class="stat-emoji">🌐</span>
                    <div class="stat-value" id="totalVisits">0</div>
                    <div class="stat-label">Website Visits</div>
                    <div class="stat-subtext"><span class="dot" style="background:var(--purple)"></span> Total page views</div>
                </div>
                <div class="stat-card stat-green" data-panel="activity">
                    <span class="stat-emoji">👤</span>
                    <div class="stat-value" id="uniqueVisitors">0</div>
                    <div class="stat-label">Unique Visitors</div>
                    <div class="stat-subtext"><span class="dot" style="background:var(--green)"></span> Distinct users</div>
                </div>
            </div>
            <div class="dashboard-middle-grid">
                <div class="card">
                    <div class="section-title">Recent Activity</div>
                    <div id="recentActivityPreview"></div>
                </div>
                <div class="recent-leads-card">
                    <div class="section-title">Recent Leads</div>
                    <div id="recentLeadsList"></div>
                </div>
            </div>
        </div>

        <div id="registrationsPanel" class="content-panel">
            <div class="section-title">Members</div>
            <div class="stats-grid stats-grid--single">
                <div class="stat-card stat-gold">
                    <div class="stat-value" id="totalMembersReg">0</div>
                    <div class="stat-label">Total Registered Members</div>
                </div>
            </div>
            <div id="registrationsSection">
            <div class="section-title">Member List</div>
            <div class="data-table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Email</th>
                        <th>Regs ✓</th>
                        <th>Signature</th>
                        <th>Date</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <!-- Data will be injected here -->
                </tbody>
            </table>
            </div>
        </div>
        </div>

        <div id="leadsPanel" class="content-panel">
            <div class="section-title">Leads</div>
            <div class="stats-grid stats-grid--single">
                <div class="stat-card stat-red">
                    <div class="stat-value" id="totalLeadsPanel">0</div>
                    <div class="stat-label">Total WhatsApp Leads</div>
                </div>
            </div>
            <div id="leadsSection">
            <div class="section-title">Lead List</div>
            <div class="data-table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Enquirer</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody id="leadTableBody">
                    <!-- Data will be injected here -->
                </tbody>
            </table>
            </div>
        </div>
        </div>

        <div id="membershipFormPanel" class="content-panel">
            <div class="section-title">Share Membership Form</div>
            <p style="color:var(--muted); font-size:0.95rem; margin-bottom:32px; max-width:560px;">Share this link with customers to collect membership registrations. New signups will appear in the Members section.</p>
            <div class="share-hub">
                <div class="share-hub-cards">
                <div class="share-card">
                    <div class="share-card-header">
                        <i class="fa-solid fa-link"></i>
                        <span>Form Link</span>
                    </div>
                    <div class="share-url-row">
                        <input type="text" id="membershipFormUrl" readonly value="" class="share-url-input">
                        <button type="button" class="share-copy-btn" onclick="copyMembershipLink()" title="Copy link">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                    </div>
                    <div id="copyToast" class="copy-toast">Link copied!</div>
                </div>
                <div class="share-card share-qr-card">
                    <div class="share-card-header">
                        <i class="fa-solid fa-qrcode"></i>
                        <span>QR Code</span>
                    </div>
                    <div class="qr-container">
                        <img id="membershipFormQr" src="" alt="QR Code" class="qr-image">
                    </div>
                    <a id="qrDownloadLink" href="#" class="share-download-qr" onclick="downloadQrCode(event)">
                        <i class="fa-solid fa-download"></i> Download QR
                    </a>
                </div>
                </div>
                <div class="share-actions-row">
                    <a id="whatsappShareBtn" href="" target="_blank" class="share-action-btn share-whatsapp" onclick="shareWhatsApp(event)">
                        <i class="fa-brands fa-whatsapp"></i> Share on WhatsApp
                    </a>
                    <a id="openFormBtn" href="/membership-form.php" target="_blank" class="share-action-btn share-preview">
                        <i class="fa-solid fa-external-link"></i> Open Form
                    </a>
                </div>
            </div>
        </div>

        <div id="activityPanel" class="content-panel">
            <div class="section-title">Activity</div>
            <div class="stats-grid stats-grid--two">
                <div class="stat-card stat-purple">
                    <div class="stat-value" id="totalVisitsActivity">0</div>
                    <div class="stat-label">Total Visits</div>
                </div>
                <div class="stat-card stat-green">
                    <div class="stat-value" id="uniqueVisitorsActivity">0</div>
                    <div class="stat-label">Unique Visitors</div>
                </div>
            </div>
            <div id="activitySection">
                <div class="section-title">Recent Website Activity</div>
                <div class="data-table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="min-width: 180px;">Device</th>
                                <th style="min-width: 120px;">Time</th>
                            </tr>
                        </thead>
                        <tbody id="activityTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
        </div>
    </main>

    <div id="memberPreviewOverlay" class="member-modal-overlay" onclick="if(event.target===this) closeMemberPreview()">
        <div class="member-modal" id="memberModal">
            <div class="member-form-content" id="memberFormContent">
                <!-- Filled by JS -->
            </div>
            <div class="member-modal-actions">
                <button type="button" class="btn-close" onclick="closeMemberPreview()">Close</button>
                <button type="button" class="btn-download" id="btnDownloadMember" onclick="downloadMemberPDFFromModal()">Download PDF</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        async function fetchData() {
            try {
                // Fetch Registered Users
                const fetchOpts = { credentials: 'same-origin' };
                /* Direct .php paths — work when Apache rewrite for /api/admin/* is off */
                const userRes = await fetch('api/users.php', fetchOpts);
                if (userRes.status === 401) { window.location.href = 'admin-login.php'; return; }
                if (!userRes.ok) throw new Error('Members API HTTP ' + userRes.status);
                var usersJson = await userRes.json();
                var users = Array.isArray(usersJson) ? usersJson : [];

                const leadRes = await fetch('api/leads.php', fetchOpts);
                if (leadRes.status === 401) { window.location.href = 'admin-login.php'; return; }
                if (!leadRes.ok) throw new Error('Leads API HTTP ' + leadRes.status);
                var leadsJson = await leadRes.json();
                var leads = Array.isArray(leadsJson) ? leadsJson : [];

                const analyticsRes = await fetch('api/analytics.php', fetchOpts);
                if (analyticsRes.status === 401) { window.location.href = 'admin-login.php'; return; }
                if (!analyticsRes.ok) throw new Error('Analytics API HTTP ' + analyticsRes.status);
                var analytics = await analyticsRes.json();
                if (!analytics || typeof analytics !== 'object' || Array.isArray(analytics)) {
                    analytics = {};
                }
                if (typeof analytics.totalVisits !== 'number') analytics.totalVisits = 0;
                if (typeof analytics.uniqueVisitors !== 'number') analytics.uniqueVisitors = 0;
                if (!Array.isArray(analytics.recentVisits)) analytics.recentVisits = [];

                // Update Analytics Cards
                document.getElementById('totalMembers').textContent = users.length;
                document.getElementById('totalLeads').textContent = leads.length;
                var totalMembersEl = document.getElementById('totalMembersReg');
                var totalLeadsEl = document.getElementById('totalLeadsPanel');
                if (totalMembersEl) totalMembersEl.textContent = users.length;
                if (totalLeadsEl) totalLeadsEl.textContent = leads.length;
                document.getElementById('totalVisits').textContent = analytics.totalVisits;
                document.getElementById('uniqueVisitors').textContent = analytics.uniqueVisitors;
                var totalVisitsActivityEl = document.getElementById('totalVisitsActivity');
                var uniqueVisitorsActivityEl = document.getElementById('uniqueVisitorsActivity');
                if (totalVisitsActivityEl) totalVisitsActivityEl.textContent = analytics.totalVisits;
                if (uniqueVisitorsActivityEl) uniqueVisitorsActivityEl.textContent = analytics.uniqueVisitors;

                // Recent Leads (first 3)
                var recentLeadsEl = document.getElementById('recentLeadsList');
                if (recentLeadsEl) {
                    var recent3 = leads.slice(0, 3);
                    if (recent3.length === 0) {
                        recentLeadsEl.innerHTML = '<p style="color:var(--muted); font-size:0.9rem; padding:20px 0;">No leads yet</p>';
                    } else {
                        recentLeadsEl.innerHTML = recent3.map(function(lead) {
                            var initials = (lead.name || '?').split(' ').map(function(n) { return n[0]; }).join('').substring(0, 2).toUpperCase();
                            return '<div class="lead-row"><div class="lead-avatar">' + initials + '</div><div class="lead-info"><div class="lead-name">' + (lead.name || 'Unknown') + '</div><div class="lead-email">' + (lead.email || '') + '</div></div></div>';
                        }).join('');
                    }
                }

                // Recent Activity (first 3)
                function parseDeviceFromUA(ua) {
                    if (!ua) return 'Unknown';
                    var u = ua.toLowerCase();
                    var os = '';
                    if (u.indexOf('windows') !== -1) os = 'Windows';
                    else if (u.indexOf('mac os') !== -1) os = 'Mac';
                    else if (u.indexOf('android') !== -1) os = 'Android';
                    else if (u.indexOf('iphone') !== -1 || u.indexOf('ipad') !== -1) os = u.indexOf('ipad') !== -1 ? 'iPad' : 'iPhone';
                    else if (u.indexOf('linux') !== -1) os = 'Linux';
                    else os = 'Device';
                    var browser = '';
                    if (u.indexOf('edg/') !== -1) browser = 'Edge';
                    else if (u.indexOf('chrome') !== -1 && u.indexOf('edg') === -1) browser = 'Chrome';
                    else if (u.indexOf('firefox') !== -1) browser = 'Firefox';
                    else if (u.indexOf('safari') !== -1 && u.indexOf('chrome') === -1) browser = 'Safari';
                    else browser = '';
                    if (os === 'Android' || os === 'iPhone' || os === 'iPad') return 'Mobile • ' + os;
                    if (browser && (os === 'Windows' || os === 'Mac')) return browser + ' on ' + os;
                    return browser ? browser + ' on ' + os : os;
                }
                var recentActivityEl = document.getElementById('recentActivityPreview');
                if (recentActivityEl && analytics.recentVisits) {
                    var recent3visits = analytics.recentVisits.slice(0, 3);
                    if (recent3visits.length === 0) {
                        recentActivityEl.innerHTML = '<p style="color:var(--muted); font-size:0.9rem; padding:20px 0;">No activity yet</p>';
                    } else {
                        recentActivityEl.innerHTML = recent3visits.map(function(v) {
                            var t = new Date(v.visitTime).toLocaleTimeString();
                            var device = parseDeviceFromUA(v.userAgent || '');
                            return '<div class="lead-row"><span class="dot" style="background:var(--purple); flex-shrink:0;"></span><div class="lead-info" style="flex:1;"><div class="lead-name">' + device + '</div><div class="lead-email">' + t + '</div></div></div>';
                        }).join('');
                    }
                }

                // Update Users Table
                const userTable = document.getElementById('userTableBody');
                if (users.length === 0) {
                    window.membersData = users;
                    userTable.innerHTML = '<tr><td colspan="9" style="text-align:center; color:var(--muted); padding:30px;">No registered members yet</td></tr>';
                } else {
                    window.membersData = users;
                    userTable.innerHTML = users.map(function(user, idx) {
                        var date = user.registrationDate ? formatDateDMY(user.registrationDate) : '-';
                        var formFilled = user.formFilledDate ? formatDateDMY(user.formFilledDate) : '—';
                        var addr = (user.address || '').replace(/"/g, '&quot;');
                        var regMark = user.regulationsAccepted ? '<span class="regs-ok" title="Club regulations accepted">✓</span>' : '<span class="regs-na" title="Not on file">—</span>';
                        var em = (user.email || '').replace(/</g, '');
                        return '<tr><td><strong>' + (user.name || '') + '</strong></td><td>' + (user.primaryNo || '') + '</td><td style="font-size: 0.8rem; max-width: 140px; overflow: hidden; text-overflow: ellipsis;" title="' + addr + '">' + (user.address || '') + '</td><td style="font-size:0.78rem;max-width:120px;overflow:hidden;text-overflow:ellipsis;" title="' + em.replace(/"/g, '&quot;') + '">' + em + '</td><td style="text-align:center">' + regMark + '</td><td><img src="' + (user.signature || '') + '" style="height:30px; border-radius:4px; border:1px solid var(--border)"></td><td style="white-space:nowrap;font-size:0.85rem;color:var(--muted)">' + formFilled + '</td><td>' + date + '</td><td><button type="button" class="member-action-btn" onclick="openMemberPreview(' + idx + ')" title="Preview"><i class="fa-solid fa-eye"></i></button><button type="button" class="member-action-btn" onclick="downloadMemberPDF(' + idx + ')" title="Download PDF"><i class="fa-solid fa-download"></i></button></td></tr>';
                    }).join('');
                }

                // Update Leads Table
                const leadTable = document.getElementById('leadTableBody');
                if (leads.length === 0) {
                    leadTable.innerHTML = '<tr><td colspan="4" style="text-align:center; color:var(--muted); padding:30px;">No WhatsApp enquiries yet</td></tr>';
                } else {
                    leadTable.innerHTML = leads.map(lead => {
                        const time = lead.registrationDate ? new String(lead.registrationDate).split('T')[1].substring(0, 5) : '-';
                        return `
                            <tr>
                                <td><strong>${lead.name}</strong></td>
                                <td>${lead.email}</td>
                                <td><a href="https://wa.me/${lead.phone}" target="_blank" style="color:#25D366; text-decoration:none"><i class="fa-brands fa-whatsapp"></i> ${lead.phone}</a></td>
                                <td style="color: var(--muted)">Today ${time}</td>
                            </tr>
                        `;
                    }).join('');
                }

                // Update Activity Table
                const activityTable = document.getElementById('activityTableBody');
                if (analytics.recentVisits.length === 0) {
                    activityTable.innerHTML = '<tr><td colspan="2" style="text-align:center; color:var(--muted); padding:30px;">No visit activity logged yet</td></tr>';
                } else {
                    activityTable.innerHTML = analytics.recentVisits.map(visit => {
                        const d = new Date(visit.visitTime);
                        const now = new Date();
                        const isToday = d.toDateString() === now.toDateString();
                        const timeStr = d.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
                        const dateStr = isToday ? 'Today' : d.toLocaleDateString('en-IN', { day: 'numeric', month: 'short' });
                        const device = parseDeviceFromUA(visit.userAgent || '');
                        const fullUA = (visit.userAgent || '').replace(/"/g, '&quot;');
                        return `
                            <tr>
                                <td style="font-size: 0.9rem; color: var(--text); font-weight: 500;" title="${fullUA}">${device}</td>
                                <td style="font-size: 0.9rem; color: var(--muted); white-space: nowrap;">${dateStr}, ${timeStr}</td>
                            </tr>
                        `;
                    }).join('');
                }

            } catch (err) {
                console.error('Dashboard fetch error:', err);
                var banner = document.getElementById('dashboardFetchError');
                if (banner) {
                    banner.textContent = 'Could not load dashboard data. Check that PHP and MySQL are running, then refresh. (' + (err.message || err) + ')';
                    banner.hidden = false;
                }
            }
        }

        function closeAdminDrawer() {
            var sidebar = document.getElementById('adminSidebar');
            var overlay = document.getElementById('sidebarOverlay');
            var btn = document.getElementById('adminHamburger');
            if (sidebar) sidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('active');
            if (btn) btn.setAttribute('aria-expanded', 'false');
            if (overlay) overlay.setAttribute('aria-hidden', 'true');
        }

        function openAdminDrawer() {
            var sidebar = document.getElementById('adminSidebar');
            var overlay = document.getElementById('sidebarOverlay');
            var btn = document.getElementById('adminHamburger');
            if (sidebar) sidebar.classList.add('open');
            if (overlay) overlay.classList.add('active');
            if (btn) btn.setAttribute('aria-expanded', 'true');
            if (overlay) overlay.setAttribute('aria-hidden', 'false');
        }

        function toggleAdminDrawer() {
            var sidebar = document.getElementById('adminSidebar');
            if (sidebar && sidebar.classList.contains('open')) closeAdminDrawer();
            else openAdminDrawer();
        }

        document.addEventListener('DOMContentLoaded', function() {
            var hamburger = document.getElementById('adminHamburger');
            var overlay = document.getElementById('sidebarOverlay');
            if (hamburger && overlay) {
                hamburger.addEventListener('click', function() { toggleAdminDrawer(); });
                overlay.addEventListener('click', function() { closeAdminDrawer(); });
            }
            window.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeAdminDrawer();
            });
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) closeAdminDrawer();
            });

            var logoutBtn = document.getElementById('adminLogoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function() {
                    fetch('api/admin/logout.php', { method: 'POST', credentials: 'same-origin' })
                        .finally(function() { window.location.href = 'admin-login.php'; });
                });
            }
            var d = new Date();
            var dateEl = document.getElementById('currentDate');
            if (dateEl) dateEl.textContent = d.toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
            fetchData();
            document.querySelectorAll('.nav-item[data-panel]').forEach(function(el) {
                el.addEventListener('click', function() {
                    switchPanel(this.getAttribute('data-panel'));
                    if (window.matchMedia('(max-width: 1023px)').matches) closeAdminDrawer();
                });
            });
            document.querySelectorAll('.stat-card[data-panel]').forEach(function(el) {
                el.style.cursor = 'pointer';
                el.addEventListener('click', function() { switchPanel(this.getAttribute('data-panel')); });
            });
        });
    </script>
</body>

</html>
