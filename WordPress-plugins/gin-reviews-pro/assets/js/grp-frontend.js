document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('gin-reviews-pro');
    if (!root || typeof grpData === 'undefined') return;

    // Generate lightweight deterministic device fingerprint
    function getDeviceFp() {
        const raw = [
            navigator.userAgent || '',
            screen.width + 'x' + screen.height,
            Intl.DateTimeFormat().resolvedOptions().timeZone || '',
            navigator.language || ''
        ].join('|');
        let hash = 0;
        for (let i = 0; i < raw.length; i++) {
            hash = ((hash << 5) - hash) + raw.charCodeAt(i);
            hash |= 0;
        }
        return 'fp_' + Math.abs(hash).toString(36);
    }
    const deviceFp = getDeviceFp();

    // Mark active vote/reaction buttons from localStorage (clickable to toggle or switch)
    function syncVotedState() {
        root.querySelectorAll('.grp-vote-btn').forEach(function (btn) {
            const cid = btn.getAttribute('data-id');
            const v = localStorage.getItem('grp_v_' + cid) || '';
            btn.disabled = false;
            btn.classList.remove('grp-dimmed');
            btn.classList.toggle('grp-voted', v === btn.getAttribute('data-type'));
        });
        root.querySelectorAll('.grp-react-btn').forEach(function (btn) {
            const cid = btn.getAttribute('data-id');
            const r = localStorage.getItem('grp_r_' + cid) || '';
            btn.disabled = false;
            btn.classList.remove('grp-dimmed');
            btn.classList.toggle('grp-voted', r === btn.getAttribute('data-react'));
        });
    }
    syncVotedState();

    // 1. Interactive Star Pickers (overall + multi-criteria)
    root.querySelectorAll('.grp-star-picker').forEach(function (picker) {
        const targetId = picker.getAttribute('data-target');
        const hiddenInput = document.getElementById(targetId);
        const btns = picker.querySelectorAll('.grp-star-btn');

        function paint(val, cls) {
            btns.forEach(function (b) {
                const v = parseInt(b.getAttribute('data-val'), 10);
                b.classList.toggle(cls, v <= val);
            });
        }

        btns.forEach(function (btn) {
            const val = parseInt(btn.getAttribute('data-val'), 10);
            btn.addEventListener('mouseenter', function () { paint(val, 'hover'); });
            btn.addEventListener('mouseleave', function () { paint(0, 'hover'); });
            btn.addEventListener('click', function () {
                if (hiddenInput) hiddenInput.value = String(val);
                paint(val, 'active');
            });
        });
    });

    // 2. Collapsible Form Toggle
    const toggleBtn = root.querySelector('.grp-btn-toggle-form');
    const form = document.getElementById('grp-review-form');
    if (toggleBtn && form) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = form.style.display === 'none';
            form.style.display = isHidden ? 'block' : 'none';
        });
    }

    // 3. Photo upload filename preview
    const photoInput = document.getElementById('grp-photo-input');
    const photoName = document.getElementById('grp-photo-name');
    if (photoInput && photoName) {
        photoInput.addEventListener('change', function () {
            const f = photoInput.files && photoInput.files[0];
            if (!f) {
                photoName.textContent = '';
                return;
            }
            if (f.size > 3 * 1024 * 1024) {
                alert(grpData.i18n.file_too_large);
                photoInput.value = '';
                photoName.textContent = '';
                return;
            }
            photoName.textContent = f.name;
        });
    }

    // 4. Reply button handling
    const parentInput = document.getElementById('grp-parent-id');
    const replyBanner = document.getElementById('grp-reply-banner');
    const replyText = document.getElementById('grp-reply-text');
    const cancelReply = document.getElementById('grp-cancel-reply');

    root.addEventListener('click', function (e) {
        const replyBtn = e.target.closest('.grp-reply-btn');
        if (replyBtn && form && parentInput) {
            const cid = replyBtn.getAttribute('data-id');
            const author = replyBtn.getAttribute('data-author');
            parentInput.value = cid;
            if (replyText) replyText.textContent = grpData.i18n.reply_to + ' ' + author;
            if (replyBanner) replyBanner.style.display = 'flex';
            form.style.display = 'block';
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    if (cancelReply && parentInput && replyBanner) {
        cancelReply.addEventListener('click', function () {
            parentInput.value = '0';
            replyBanner.style.display = 'none';
        });
    }

    // 5. AJAX Review Submit
    const submitBtn = document.getElementById('grp-submit-btn');
    const formMsg = document.getElementById('grp-form-msg');
    const listEl = document.getElementById('grp-reviews-list');

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = grpData.i18n.submitting;
            }
            if (formMsg) {
                formMsg.textContent = '';
                formMsg.className = 'grp-form-msg';
            }

            const fd = new FormData(form);
            fd.append('action', 'grp_submit_review');
            fd.append('nonce', grpData.nonce);
            fd.append('device_fp', deviceFp);

            fetch(grpData.ajaxUrl, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.success) {
                        if (formMsg) {
                            formMsg.textContent = res.data.message;
                            formMsg.classList.add('ok');
                        }
                        if (res.data.html && listEl) {
                            const empty = listEl.querySelector('.grp-empty');
                            if (empty) empty.remove();
                            if (res.data.parentId > 0) {
                                const parentCard = document.getElementById('grp-comment-' + res.data.parentId);
                                if (parentCard) {
                                    let children = parentCard.querySelector('.grp-children');
                                    if (!children) {
                                        children = document.createElement('div');
                                        children.className = 'grp-children';
                                        parentCard.appendChild(children);
                                    }
                                    children.insertAdjacentHTML('beforeend', res.data.html);
                                }
                            } else {
                                listEl.insertAdjacentHTML('afterbegin', res.data.html);
                            }
                        }
                        form.reset();
                        root.querySelectorAll('.grp-star-btn').forEach(function (b) { b.classList.remove('active'); });
                        if (parentInput) parentInput.value = '0';
                        if (replyBanner) replyBanner.style.display = 'none';
                        if (photoName) photoName.textContent = '';
                        if (window.turnstile) { try { window.turnstile.reset(); } catch (err) {} }
                    } else {
                        if (formMsg) {
                            formMsg.textContent = (res.data && res.data.message) ? res.data.message : grpData.i18n.error_generic;
                            formMsg.classList.add('err');
                        }
                    }
                })
                .catch(function () {
                    if (formMsg) {
                        formMsg.textContent = grpData.i18n.error_generic;
                        formMsg.classList.add('err');
                    }
                })
                .finally(function () {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = grpData.i18n.submit_btn;
                    }
                });
        });
    }

    // 6. Filtering, Sorting, Search & Load More
    const sortEl = document.getElementById('grp-sort-select');
    const starEl = document.getElementById('grp-star-filter');
    const searchEl = document.getElementById('grp-search-input');
    const loadMoreBtn = document.getElementById('grp-load-more');

    function fetchReviews(page, append) {
        const fd = new FormData();
        fd.append('action', 'grp_load_reviews');
        fd.append('nonce', grpData.nonce);
        fd.append('post_id', root.getAttribute('data-post-id'));
        fd.append('page', String(page));
        fd.append('sort', sortEl ? sortEl.value : 'newest');
        fd.append('star', starEl ? starEl.value : '0');
        fd.append('search', searchEl ? searchEl.value.trim() : '');

        fetch(grpData.ajaxUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success && listEl) {
                    if (append) {
                        listEl.insertAdjacentHTML('beforeend', res.data.html);
                    } else {
                        listEl.innerHTML = res.data.html;
                    }
                    if (loadMoreBtn) {
                        loadMoreBtn.setAttribute('data-page', String(page));
                        loadMoreBtn.style.display = res.data.has_more ? 'inline-block' : 'none';
                    }
                }
            });
    }

    if (sortEl) sortEl.addEventListener('change', function () { fetchReviews(1, false); });
    if (starEl) starEl.addEventListener('change', function () { fetchReviews(1, false); });

    let searchTimer = null;
    if (searchEl) {
        searchEl.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () { fetchReviews(1, false); }, 350);
        });
    }

    root.querySelectorAll('.grp-bar-row').forEach(function (bar) {
        bar.addEventListener('click', function () {
            const star = bar.getAttribute('data-filter-star');
            if (starEl) {
                starEl.value = star;
                fetchReviews(1, false);
            }
        });
    });

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            const next = parseInt(loadMoreBtn.getAttribute('data-page') || '1', 10) + 1;
            fetchReviews(next, true);
        });
    }

    // 7. Votes & Emoji Reactions (Toggle / Switch supported; 1 active per IP/device)
    root.addEventListener('click', function (e) {
        const voteBtn = e.target.closest('.grp-vote-btn');
        if (voteBtn) {
            const cid = voteBtn.getAttribute('data-id');
            const type = voteBtn.getAttribute('data-type');
            if (voteBtn.dataset.busy === '1') {
                return;
            }
            voteBtn.dataset.busy = '1';
            const fd = new FormData();
            fd.append('action', 'grp_vote_review');
            fd.append('nonce', grpData.nonce);
            fd.append('comment_id', cid);
            fd.append('type', type);
            fd.append('device_fp', deviceFp);
            const cfInput = root.querySelector('input[name="cf-turnstile-response"]');
            if (cfInput && cfInput.value) {
                fd.append('cf_token', cfInput.value);
            }
            fetch(grpData.ajaxUrl, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.success) {
                        const card = document.getElementById('grp-comment-' + cid);
                        if (card) {
                            const likeCnt = card.querySelector('.grp-vote-btn[data-type="like"] .grp-cnt');
                            const disCnt = card.querySelector('.grp-vote-btn[data-type="dislike"] .grp-cnt');
                            if (likeCnt) likeCnt.textContent = String(res.data.like);
                            if (disCnt) disCnt.textContent = String(res.data.dislike);
                        }
                        if (res.data.active) {
                            localStorage.setItem('grp_v_' + cid, res.data.active);
                        } else {
                            localStorage.removeItem('grp_v_' + cid);
                        }
                        syncVotedState();
                    }
                })
                .finally(function () { delete voteBtn.dataset.busy; });
        }

        const reactBtn = e.target.closest('.grp-react-btn');
        if (reactBtn) {
            const cid = reactBtn.getAttribute('data-id');
            const react = reactBtn.getAttribute('data-react');
            if (reactBtn.dataset.busy === '1') {
                return;
            }
            reactBtn.dataset.busy = '1';
            const fd = new FormData();
            fd.append('action', 'grp_react_review');
            fd.append('nonce', grpData.nonce);
            fd.append('comment_id', cid);
            fd.append('react', react);
            fd.append('device_fp', deviceFp);
            fetch(grpData.ajaxUrl, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.success) {
                        const card = document.getElementById('grp-comment-' + cid);
                        if (card && res.data.reactions) {
                            card.querySelectorAll('.grp-react-btn').forEach(function (b) {
                                const rk = b.getAttribute('data-react');
                                const cnt = b.querySelector('.grp-cnt');
                                if (cnt) cnt.textContent = String(res.data.reactions[rk] || 0);
                            });
                        }
                        if (res.data.active) {
                            localStorage.setItem('grp_r_' + cid, res.data.active);
                        } else {
                            localStorage.removeItem('grp_r_' + cid);
                        }
                        syncVotedState();
                    }
                })
                .finally(function () { delete reactBtn.dataset.busy; });
        }
    });
});
