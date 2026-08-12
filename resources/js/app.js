import './bootstrap';

function debounce(fn, ms) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), ms);
    };
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function simpleMarkdown(text) {
    let html = escapeHtml(text);
    html = html.replace(/###### (.+)/g, '<h6>$1</h6>');
    html = html.replace(/##### (.+)/g, '<h5>$1</h5>');
    html = html.replace(/#### (.+)/g, '<h4>$1</h4>');
    html = html.replace(/### (.+)/g, '<h3>$1</h3>');
    html = html.replace(/## (.+)/g, '<h2>$1</h2>');
    html = html.replace(/^# (.+)/gm, '<h1>$1</h1>');
    html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
    html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
    html = html.replace(/~~(.+?)~~/g, '<del>$1</del>');
    html = html.replace(/`(.+?)`/g, '<code>$1</code>');
    html = html.replace(/```(\w*)\n([\s\S]*?)```/g, '<pre><code>$2</code></pre>');
    html = html.replace(/!\[([^\]]*)\]\(([^)]+)\)/g, '<img src="$2" alt="$1">');
    html = html.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2">$1</a>');
    html = html.replace(/^> (.+)/gm, '<blockquote>$1</blockquote>');
    html = html.replace(/\n\n/g, '</p><p>');
    html = '<p>' + html + '</p>';
    html = html.replace(/<\/blockquote><p><blockquote>/g, '\n');
    html = html.replace(/<p><\/p>/g, '');
    return html;
}

document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // ========== Sidebar Toggle ==========
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const userMenuTrigger = document.getElementById('userMenuTrigger');
    const userMenuDropdown = document.getElementById('userMenuDropdown');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    }

    if (userMenuTrigger && userMenuDropdown) {
        userMenuTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !userMenuDropdown.hasAttribute('hidden');
            userMenuDropdown.toggleAttribute('hidden', isOpen);
        });
        document.addEventListener('click', (e) => {
            if (!userMenuTrigger.contains(e.target) && !userMenuDropdown.contains(e.target)) {
                userMenuDropdown.setAttribute('hidden', '');
            }
        });
    }

    // ========== Like / Report (shared) ==========
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const type = btn.dataset.type;
            const id = btn.dataset.id;
            try {
                const res = await fetch('/likes/toggle', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ likeable_type: type, likeable_id: parseInt(id) })
                });
                const data = await res.json();
                btn.dataset.liked = data.liked ? 'true' : 'false';
                const countEl = btn.querySelector('.like-count');
                if (countEl) countEl.textContent = data.likes_count;
                btn.classList.toggle('liked', data.liked);
            } catch (e) { }
        });
    });

    // ========== Infinite Scroll ==========
    const topicsList = document.getElementById('topicsList');
    if (topicsList) {
        const loader = document.getElementById('infiniteScrollLoader');
        const endMarker = document.getElementById('infiniteScrollEnd');
        let loading = false;

        const observer = new IntersectionObserver(async (entries) => {
            const entry = entries[0];
            if (!entry.isIntersecting) return;
            if (loading) return;
            if (topicsList.dataset.hasMore !== 'true') return;

            loading = true;
            if (loader) loader.hidden = false;

            const slug = topicsList.dataset.categorySlug;
            const page = topicsList.dataset.nextPage;

            try {
                const res = await fetch(`/c/${slug}/topics.json?page=${page}`);
                const data = await res.json();

                const frag = document.createDocumentFragment();
                const temp = document.createElement('div');
                temp.innerHTML = data.html;
                while (temp.firstChild) frag.appendChild(temp.firstChild);

                topicsList.appendChild(frag);
                topicsList.dataset.nextPage = data.nextPage;
                topicsList.dataset.hasMore = data.hasMore ? 'true' : 'false';

                if (!data.hasMore && endMarker) {
                    endMarker.hidden = false;
                }
            } catch (e) {
            } finally {
                loading = false;
                if (loader) loader.hidden = true;
            }
        }, { rootMargin: '200px' });

        const sentinel = document.createElement('div');
        sentinel.className = 'infinite-scroll-sentinel';
        topicsList.after(sentinel);
        observer.observe(sentinel);
    }

    // ========== Real-time Markdown Preview ==========
    document.querySelectorAll('.editor-textarea').forEach(textarea => {
        const container = textarea.closest('.editor-container');
        if (!container) return;
        const preview = container.querySelector('.editor-preview');
        if (!preview) return;

        if (preview.dataset.realtime !== 'true') {
            preview.dataset.realtime = 'true';
            const updatePreview = debounce(() => {
                if (!preview.hidden) {
                    preview.innerHTML = simpleMarkdown(textarea.value);
                }
            }, 200);
            textarea.addEventListener('input', updatePreview);
        }
    });

    // ========== Editor Toolbar Buttons ==========
    document.querySelectorAll('.editor-btn:not(.editor-btn--preview)').forEach(btn => {
        btn.addEventListener('click', () => {
            const container = btn.closest('.editor-toolbar');
            if (!container) return;
            const editorContainer = container.nextElementSibling;
            if (!editorContainer) return;
            const textarea = editorContainer.querySelector('.editor-textarea');
            if (!textarea) return;

            const md = btn.dataset.md;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            let before, after, insert;

            if (md === 'link') {
                before = text.substring(0, start);
                after = text.substring(end);
                insert = '[link text](url)';
                textarea.value = before + insert + after;
                textarea.selectionStart = start + 1;
                textarea.selectionEnd = start + 10;
            } else if (md === 'ul') {
                before = text.substring(0, start);
                after = text.substring(end);
                insert = '\n- item';
                textarea.value = before + insert + after;
                textarea.selectionStart = start + 3;
                textarea.selectionEnd = start + 7;
            } else if (md === 'ol') {
                before = text.substring(0, start);
                after = text.substring(end);
                insert = '\n1. item';
                textarea.value = before + insert + after;
                textarea.selectionStart = start + 4;
                textarea.selectionEnd = start + 8;
            } else if (md === 'quote') {
                before = text.substring(0, start);
                after = text.substring(end);
                insert = '\n> ';
                textarea.value = before + insert + after;
                textarea.selectionStart = start + 3;
                textarea.selectionEnd = start + 3;
            } else if (md === 'h2') {
                before = text.substring(0, start);
                after = text.substring(end);
                insert = '\n## ';
                textarea.value = before + insert + after;
                textarea.selectionStart = start + 4;
                textarea.selectionEnd = start + 4;
            } else {
                const selected = text.substring(start, end) || 'text';
                before = text.substring(0, start);
                after = text.substring(end);
                insert = md + selected + md;
                textarea.value = before + insert + after;
                textarea.selectionStart = start + md.length;
                textarea.selectionEnd = start + md.length + selected.length;
            }
            textarea.focus();
        });
    });

    // ========== Preview Toggle ==========
    document.querySelectorAll('.editor-btn--preview').forEach(btn => {
        btn.addEventListener('click', () => {
            const container = btn.closest('.editor-toolbar');
            if (!container) return;
            const editorContainer = container.nextElementSibling;
            if (!editorContainer) return;
            const textarea = editorContainer.querySelector('.editor-textarea');
            const preview = editorContainer.querySelector('.editor-preview');
            if (!textarea || !preview) return;

            if (preview.hidden) {
                preview.innerHTML = simpleMarkdown(textarea.value);
                preview.hidden = false;
                textarea.hidden = true;
                btn.textContent = 'Edit';
            } else {
                preview.hidden = true;
                textarea.hidden = false;
                btn.textContent = 'Preview';
            }
        });
    });

    // ========== Modal Reply ==========
    const topicBody = document.querySelector('.topic-body[data-topic-slug]');
    if (topicBody) {
        const slug = topicBody.dataset.topicSlug;
        const isClosed = topicBody.dataset.isClosed === 'true';

        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.hidden = true;
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Quick Reply</h3>
                    <button type="button" class="modal-close-btn" aria-label="Close">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="editor-toolbar">
                        <button type="button" class="editor-btn" data-md="**" title="Bold"><strong>B</strong></button>
                        <button type="button" class="editor-btn" data-md="*" title="Italic"><em>I</em></button>
                        <button type="button" class="editor-btn" data-md="\`" title="Code"><code>&lt;/&gt;</code></button>
                        <button type="button" class="editor-btn" data-md="link" title="Link">🔗</button>
                        <button type="button" class="editor-btn" data-md="ul" title="List">•</button>
                        <button type="button" class="editor-btn" data-md="quote" title="Quote">"</button>
                        <span class="editor-spacer"></span>
                        <button type="button" class="editor-btn editor-btn--preview" title="Preview">Preview</button>
                    </div>
                    <div class="editor-container">
                        <textarea class="editor-textarea" rows="8" placeholder="Write your reply in Markdown..." required></textarea>
                        <div class="editor-preview" hidden></div>
                    </div>
                    <div class="modal-error" hidden></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--ghost modal-cancel-btn">Cancel</button>
                    <button type="button" class="btn btn--primary modal-submit-btn">Post Reply</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        const closeBtn = modal.querySelector('.modal-close-btn');
        const cancelBtn = modal.querySelector('.modal-cancel-btn');
        const submitBtn = modal.querySelector('.modal-submit-btn');
        const modalTextarea = modal.querySelector('.editor-textarea');
        const modalError = modal.querySelector('.modal-error');

        function openModal() {
            if (isClosed) return;
            modal.hidden = false;
            modalTextarea.value = '';
            modalError.hidden = true;
            modalTextarea.focus();
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.hidden = true;
            document.body.style.overflow = '';
        }

        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        submitBtn.addEventListener('click', async () => {
            const body = modalTextarea.value.trim();
            if (!body) {
                modalError.textContent = 'Please write a reply.';
                modalError.hidden = false;
                return;
            }
            modalError.hidden = true;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Posting...';

            try {
                const res = await fetch(`/t/${slug}/posts`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ body })
                });
                if (res.redirected) {
                    window.location.href = res.url;
                } else {
                    const data = await res.json();
                    if (data.error) {
                        modalError.textContent = data.error;
                        modalError.hidden = false;
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Post Reply';
                    } else {
                        window.location.reload();
                    }
                }
            } catch (e) {
                modalError.textContent = 'An error occurred. Please try again.';
                modalError.hidden = false;
                submitBtn.disabled = false;
                submitBtn.textContent = 'Post Reply';
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });

        const replyBtn = document.createElement('button');
        replyBtn.className = 'btn btn--primary floating-reply-btn';
        replyBtn.innerHTML = `
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            Reply
        `;
        replyBtn.setAttribute('title', 'Reply (r)');
        replyBtn.addEventListener('click', openModal);

        if (!isClosed) {
            document.body.appendChild(replyBtn);
        }

        const replySection = topicBody.querySelector('.reply-section');
        if (replySection) {
            const existingReplyBtn = document.createElement('button');
            existingReplyBtn.type = 'button';
            existingReplyBtn.className = 'btn btn--primary btn--block';
            existingReplyBtn.innerHTML = `
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                Quick Reply
            `;
            existingReplyBtn.addEventListener('click', openModal);
            const footer = replySection.querySelector('.reply-form-footer');
            if (footer) {
                footer.insertBefore(existingReplyBtn, footer.firstChild);
            }
        }
    }

    // ========== Inline Post Edit ==========
    document.querySelectorAll('.edit-post-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const postId = btn.dataset.postId;
            const postEl = document.getElementById(`post-${postId}`);
            if (!postEl) return;
            const bodyEl = postEl.querySelector('.post-body');
            if (!bodyEl) return;
            const currentHtml = bodyEl.innerHTML;
            const currentText = bodyEl.textContent;

            if (postEl.dataset.editing === 'true') return;
            postEl.dataset.editing = 'true';

            const editContainer = document.createElement('div');
            editContainer.className = 'inline-edit';
            editContainer.innerHTML = `
                <div class="editor-toolbar" style="margin-top:8px">
                    <button type="button" class="editor-btn" data-md="**" title="Bold"><strong>B</strong></button>
                    <button type="button" class="editor-btn" data-md="*" title="Italic"><em>I</em></button>
                    <button type="button" class="editor-btn" data-md="\`" title="Code"><code>&lt;/&gt;</code></button>
                    <button type="button" class="editor-btn" data-md="link" title="Link">🔗</button>
                    <span class="editor-spacer"></span>
                    <button type="button" class="editor-btn editor-btn--preview" title="Preview">Preview</button>
                </div>
                <div class="editor-container">
                    <textarea class="editor-textarea inline-edit-textarea" rows="5">${escapeHtml(currentText.trim())}</textarea>
                    <div class="editor-preview" hidden></div>
                </div>
                <div class="inline-edit-actions">
                    <button type="button" class="btn btn--ghost inline-edit-cancel">Cancel</button>
                    <button type="button" class="btn btn--primary inline-edit-save">Save</button>
                </div>
                <div class="inline-edit-error" hidden></div>
            `;

            bodyEl.style.display = 'none';
            bodyEl.after(editContainer);

            const textarea = editContainer.querySelector('.inline-edit-textarea');
            const saveBtn = editContainer.querySelector('.inline-edit-save');
            const cancelBtn = editContainer.querySelector('.inline-edit-cancel');
            const errorEl = editContainer.querySelector('.inline-edit-error');

            saveBtn.addEventListener('click', async () => {
                const body = textarea.value.trim();
                if (!body) {
                    errorEl.textContent = 'Post body cannot be empty.';
                    errorEl.hidden = false;
                    return;
                }
                saveBtn.disabled = true;
                saveBtn.textContent = 'Saving...';

                try {
                    const res = await fetch(`/posts/${postId}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ body })
                    });
                    if (res.redirected) {
                        window.location.href = res.url;
                    } else {
                        bodyEl.innerHTML = simpleMarkdown(body);
                        bodyEl.style.display = '';
                        editContainer.remove();
                        delete postEl.dataset.editing;
                    }
                } catch (e) {
                    errorEl.textContent = 'Failed to save. Please try again.';
                    errorEl.hidden = false;
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Save';
                }
            });

            cancelBtn.addEventListener('click', () => {
                bodyEl.style.display = '';
                editContainer.remove();
                delete postEl.dataset.editing;
            });
        });
    });

    // ========== Keyboard Shortcuts ==========
    const shortcutsHelp = document.createElement('div');
    shortcutsHelp.className = 'modal-overlay';
    shortcutsHelp.id = 'shortcutsHelpModal';
    shortcutsHelp.hidden = true;
    shortcutsHelp.innerHTML = `
        <div class="modal-content modal-content--sm">
            <div class="modal-header">
                <h3 class="modal-title">Keyboard Shortcuts</h3>
                <button type="button" class="modal-close-btn" id="shortcutsCloseBtn" aria-label="Close">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="shortcuts-grid">
                    <div class="shortcut-row"><kbd>j</kbd><span>Next topic / post</span></div>
                    <div class="shortcut-row"><kbd>k</kbd><span>Previous topic / post</span></div>
                    <div class="shortcut-row"><kbd>/</kbd><span>Focus search</span></div>
                    <div class="shortcut-row"><kbd>c</kbd><span>Create new topic</span></div>
                    <div class="shortcut-row"><kbd>r</kbd><span>Reply to topic</span></div>
                    <div class="shortcut-row"><kbd>l</kbd><span>Like / Unlike</span></div>
                    <div class="shortcut-row"><kbd>?</kbd><span>Toggle this help</span></div>
                    <div class="shortcut-row"><kbd>Esc</kbd><span>Close modal / Cancel</span></div>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(shortcutsHelp);

    document.getElementById('shortcutsCloseBtn')?.addEventListener('click', () => {
        shortcutsHelp.hidden = true;
    });
    shortcutsHelp.addEventListener('click', (e) => {
        if (e.target === shortcutsHelp) shortcutsHelp.hidden = true;
    });

    document.addEventListener('keydown', (e) => {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) return;

        switch (e.key) {
            case '?':
                e.preventDefault();
                shortcutsHelp.hidden = !shortcutsHelp.hidden;
                break;

            case '/':
                e.preventDefault();
                const searchInput = document.querySelector('.search-box-input');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.select();
                }
                break;

            case 'c':
                if (e.ctrlKey || e.metaKey) break;
                e.preventDefault();
                const newTopicBtn = document.querySelector('a[href*="/new"]');
                if (newTopicBtn) newTopicBtn.click();
                break;

            case 'r':
                e.preventDefault();
                const floatingReply = document.querySelector('.floating-reply-btn');
                if (floatingReply) {
                    floatingReply.click();
                } else {
                    const replySection = document.querySelector('.reply-section');
                    if (replySection) replySection.scrollIntoView({ behavior: 'smooth' });
                }
                break;

            case 'j':
                e.preventDefault();
                if (topicBody) {
                    const posts = topicBody.querySelectorAll('.post');
                    const current = document.activeElement?.closest('.post');
                    let next = null;
                    if (current) {
                        const idx = Array.from(posts).indexOf(current);
                        next = posts[idx + 1];
                    } else {
                        next = posts[0];
                    }
                    if (next) {
                        next.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        next.style.outline = '2px solid var(--color-primary)';
                        setTimeout(() => next.style.outline = '', 2000);
                    }
                }
                break;

            case 'k':
                e.preventDefault();
                if (topicBody) {
                    const posts = topicBody.querySelectorAll('.post');
                    const current = document.activeElement?.closest('.post');
                    let prev = null;
                    if (current) {
                        const idx = Array.from(posts).indexOf(current);
                        prev = posts[idx - 1];
                    } else {
                        prev = posts[posts.length - 1];
                    }
                    if (prev) {
                        prev.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        prev.style.outline = '2px solid var(--color-primary)';
                        setTimeout(() => prev.style.outline = '', 2000);
                    }
                }
                break;

            case 'l':
                e.preventDefault();
                const likeBtn = document.querySelector('.like-btn');
                if (likeBtn) likeBtn.click();
                break;
        }
    });

    // ========== Drag and Drop (Admin category reorder) ==========
    const sortableList = document.querySelector('.sortable-list');
    if (sortableList) {
        let dragItem = null;

        sortableList.addEventListener('dragstart', (e) => {
            dragItem = e.target.closest('.sortable-item');
            if (dragItem) {
                dragItem.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
            }
        });

        sortableList.addEventListener('dragend', (e) => {
            const item = e.target.closest('.sortable-item');
            if (item) item.classList.remove('dragging');
            dragItem = null;
        });

        sortableList.addEventListener('dragover', (e) => {
            e.preventDefault();
            const target = e.target.closest('.sortable-item');
            if (!target || target === dragItem) return;

            const rect = target.getBoundingClientRect();
            const mid = rect.top + rect.height / 2;
            if (e.clientY < mid) {
                sortableList.insertBefore(dragItem, target);
            } else {
                sortableList.insertBefore(dragItem, target.nextSibling);
            }
        });

        sortableList.addEventListener('drop', (e) => {
            e.preventDefault();
            const items = sortableList.querySelectorAll('.sortable-item');
            const order = Array.from(items).map((item, idx) => ({
                id: item.dataset.id,
                sort_order: idx + 1
            }));

            const saveBtn = document.getElementById('saveSortOrder');
            if (saveBtn) {
                saveBtn.hidden = false;
                saveBtn.dataset.order = JSON.stringify(order);
            }
        });
    }

    const saveSortBtn = document.getElementById('saveSortOrder');
    if (saveSortBtn) {
        saveSortBtn.addEventListener('click', async () => {
            const order = JSON.parse(saveSortBtn.dataset.order);
            saveSortBtn.disabled = true;
            saveSortBtn.textContent = 'Saving...';

            try {
                await fetch(saveSortBtn.dataset.action || '/admin/categories/reorder', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ order })
                });
                saveSortBtn.textContent = 'Saved!';
                setTimeout(() => {
                    saveSortBtn.hidden = true;
                    saveSortBtn.disabled = false;
                    saveSortBtn.textContent = 'Save Order';
                }, 2000);
            } catch (e) {
                saveSortBtn.textContent = 'Failed';
                saveSortBtn.disabled = false;
            }
        });
    }

    // ========== Notification polling (already in layout) ==========

    // ========== Responsive: close sidebar on route click (mobile) ==========
    document.querySelectorAll('.sidebar-link, .sidebar-category-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                sidebar?.classList.remove('open');
            }
        });
    });

    // ========== Scroll to specific post on load ==========
    const topicBodyEl = document.querySelector('.topic-body[data-topic-slug]');
    if (topicBodyEl && topicBodyEl.dataset.postNumber && topicBodyEl.dataset.postNumber !== '1') {
        const targetNum = String(topicBodyEl.dataset.postNumber);
        const post = topicBodyEl.querySelector(`.post[data-post-number="${targetNum}"]`);
        if (post) {
            setTimeout(() => post.scrollIntoView({ behavior: 'auto', block: 'start' }), 50);
        }
    }

    // ========== Topic Timeline (scroll-spy) ==========
    const topicTimeline = document.getElementById('topicTimeline');
    if (topicTimeline) {
        const posts = document.querySelectorAll('.post');
        const timelineItems = topicTimeline.querySelectorAll('.timeline-post');

        function highlightTimeline() {
            let current = null;
            posts.forEach((post, i) => {
                const rect = post.getBoundingClientRect();
                if (rect.top <= 120 && rect.bottom >= 0) {
                    current = post.dataset.postNumber;
                }
            });
            if (!current && posts.length > 0) {
                const last = posts[posts.length - 1];
                if (last.getBoundingClientRect().top < 0) current = last.dataset.postNumber;
            }
            timelineItems.forEach(item => {
                const target = document.getElementById(item.dataset.target);
                if (!target) return;
                const isActive = current !== null && target.dataset.postNumber === String(current);
                item.classList.toggle('active', isActive);
            });
        }

        window.addEventListener('scroll', highlightTimeline, { passive: true });
        highlightTimeline();

        timelineItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const target = document.getElementById(item.dataset.target);
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    }

    // ========== User Hover Cards ==========
    const userCard = document.createElement('div');
    userCard.className = 'user-card';
    userCard.hidden = true;
    document.body.appendChild(userCard);

    let cardTimer = null;
    let cardUserEl = null;

    function showUserCard(el) {
        const username = el.dataset.username || el.textContent.trim();
        if (cardUserEl === el) return;
        cardUserEl = el;
        clearTimeout(cardTimer);

        const card = userCard;
        card.hidden = false;
        card.innerHTML = '<div class="user-card-loading">Loading...</div>';
        card.classList.add('user-card--loading');

        const rect = el.getBoundingClientRect();
        card.style.left = Math.min(rect.left, window.innerWidth - 320) + 'px';
        card.style.top = (rect.bottom + 8 + window.scrollY) + 'px';

        fetch('/u/' + encodeURIComponent(username), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.text())
        .then(html => {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const profileHeader = doc.querySelector('.profile-header');
            if (profileHeader) {
                const avatar = profileHeader.querySelector('.profile-avatar')?.getAttribute('src') || '';
                const name = doc.querySelector('.profile-username')?.textContent?.trim() || username;
                const bio = doc.querySelector('.profile-bio')?.textContent?.trim() || '';
                const trustLevel = doc.querySelector('.profile-meta')?.textContent?.trim() || '';
                const stats = doc.querySelectorAll('.profile-stat');
                const topics = stats[1]?.querySelector('.profile-stat-value')?.textContent || '0';
                const posts = stats[2]?.querySelector('.profile-stat-value')?.textContent || '0';

                card.classList.remove('user-card--loading');
                card.innerHTML = `
                    <div class="user-card-header">
                        <img src="${avatar}" alt="" class="post-avatar" width="48" height="48">
                        <div>
                            <div class="user-card-name"><a href="/u/${encodeURIComponent(username)}">${name}</a></div>
                            <div class="user-card-meta">${trustLevel}</div>
                        </div>
                    </div>
                    ${bio ? `<div class="user-card-bio">${bio}</div>` : ''}
                    <div class="user-card-stats">
                        <div class="user-card-stat"><span class="profile-stat-value" style="font-size:1rem;">${topics}</span><span class="profile-stat-label">topics</span></div>
                        <div class="user-card-stat"><span class="profile-stat-value" style="font-size:1rem;">${posts}</span><span class="profile-stat-label">posts</span></div>
                    </div>
                    <a href="/u/${encodeURIComponent(username)}" class="user-card-view">View profile</a>
                `;
            } else {
                card.hidden = true;
            }
            cardUserEl = null;
        })
        .catch(() => {
            card.hidden = true;
            cardUserEl = null;
        });
    }

    function hideUserCard() {
        clearTimeout(cardTimer);
        cardTimer = setTimeout(() => {
            userCard.hidden = true;
            cardUserEl = null;
        }, 200);
    }

    document.querySelectorAll('.post-username a, .post-avatar-link, .topic-meta-user, .topic-row-author').forEach(el => {
        el.addEventListener('mouseenter', () => showUserCard(el));
        el.addEventListener('mouseleave', hideUserCard);
    });

    userCard.addEventListener('mouseenter', () => clearTimeout(cardTimer));
    userCard.addEventListener('mouseleave', hideUserCard);
});