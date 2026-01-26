<li class="nav-item dropdown">
    <a id="notifDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
        data-username="{{ auth()->check() ? auth()->user()->name : '' }}" aria-label="Notifikasi">
        <i class="fa fa-bell"></i>
        <span id="notifCount" class="badge bg-danger">0</span>
    </a>

    <ul class="dropdown-menu dropdown-menu-end" id="notifList" style="width: 350px;">
        <li class="dropdown-header text-center">Memuat...</li>
    </ul>
</li>

<script>
    (function() {
        const fetchRoute = "{{ route('admin.notifications.fetch') }}";
        const readRouteTemplate = "{{ url('/admin/notifications') }}"; // will append /{id}/read
        const readAllRoute = "{{ route('admin.notifications.read_all') }}";
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;

        function init() {
            fetchNotifications();

            // Periodically refresh (30s)
            setInterval(fetchNotifications, 30000);
        }

        function fetchNotifications() {
            fetch(fetchRoute, {
                    credentials: 'same-origin'
                })
                .then(res => {
                    if (!res.ok) throw new Error('Network response not ok');
                    return res.json();
                })
                .then(resp => {
                    const list = document.getElementById('notifList');
                    const countEl = document.getElementById('notifCount');
                    if (!list || !countEl) return;

                    const notifications = resp.data ?? resp;
                    const unreadCount = resp.count ?? 0;

                    countEl.textContent = unreadCount;
                    if (unreadCount > 0) {
                        countEl.style.display = 'inline-block';
                    } else {
                        countEl.style.display = 'none';
                    }

                    if (!notifications || notifications.length === 0) {
                        list.innerHTML = '<li class="dropdown-item text-center">Tidak ada notifikasi</li>';
                        return;
                    }

                    // Header
                    let html = `<li class="dropdown-header">
                                    <span>Notifikasi</span>
                                </li><li><hr class="dropdown-divider"></li>`;

                    notifications.forEach(n => {
                        // add data attributes to allow opening modal
                        html += `
                            <li class="dropdown-item d-flex flex-column notif-item" data-id="${n.id}" data-title="${(n.title ?? '')}" data-message="${(n.message ?? '')}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>${n.title ?? ''}</strong>
                                        <div>${n.message}</div>
                                        <small class="text-muted">${new Date(n.created_at).toLocaleString()}</small>
                                    </div>
                                    <div>
                                        ${n.is_read ? '' : `<button class="btn btn-sm btn-primary mark-read-btn" data-id="${n.id}">Tandai dibaca</button>`}
                                    </div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        `;
                    });

                    list.innerHTML = html;

                    // bind events
                    const markBtns = list.querySelectorAll('.mark-read-btn');
                    markBtns.forEach(b => b.addEventListener('click', e => {
                        e.stopPropagation();
                        const id = e.currentTarget.getAttribute('data-id');
                        markAsRead(id);
                    }));

                    // removed mark-all behavior: notifications are marked read when clicked

                    // open modal on clicking a notification item (except when clicking buttons)
                    const items = list.querySelectorAll('.notif-item');
                    items.forEach(item => {
                        item.addEventListener('click', (e) => {
                            const id = item.getAttribute('data-id');
                            const title = item.getAttribute('data-title') || '';
                            const message = item.getAttribute('data-message') || '';
                            // mark only this notification as read
                            if (id) {
                                markAsRead(id);
                            }

                            // close the dropdown first to avoid backdrop/z-index issues
                            const dropdownToggle = document.getElementById('notifDropdown');
                            if (dropdownToggle && typeof bootstrap !== 'undefined') {
                                const dd = bootstrap.Dropdown.getOrCreateInstance(
                                    dropdownToggle);
                                try {
                                    dd.hide();
                                } catch (err) {
                                    /* ignore */
                                }
                            }

                            // then show details modal
                            showNotifModal(title, message);
                        });
                    });
                }).catch(() => {
                    // fail silently; useful for logged-out redirects
                });
        }

        function markAsRead(id) {
            if (!csrfToken) return;
            fetch(`${readRouteTemplate}/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                credentials: 'same-origin'
            }).then(res => res.json()).then(() => {
                fetchNotifications();
            }).catch(() => {
                /* noop */
            });
        }

        function markAllAsRead() {
            if (!csrfToken) return;
            fetch(readAllRoute, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            }).then(res => res.json()).then(() => {
                fetchNotifications();
            }).catch(() => {
                /* noop */
            });
        }

        // notification modal helper
        function showNotifModal(title, message) {
            let modalEl = document.getElementById('notifModal');
            if (!modalEl) return;

            // Ensure modal is attached to body (avoid nesting inside dropdown)
            if (modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }

            // Remove any stray backdrops or leftover modal-open class
            document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
            document.body.classList.remove('modal-open');

            modalEl.querySelector('.modal-title').textContent = title;
            modalEl.querySelector('.modal-body').textContent = message;

            const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);

            // Clean up if modal is hidden
            modalEl.addEventListener('hidden.bs.modal', function cleanup() {
                document.body.classList.remove('modal-open');
                document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
                modalEl.removeEventListener('hidden.bs.modal', cleanup);
            });

            bsModal.show();
        }

        // initialize when DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }

        // no auto mark-all: we intentionally only mark items when user clicks them
    })();
</script>

<!-- Notification modal -->
<div class="modal fade" id="notifModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">-</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
