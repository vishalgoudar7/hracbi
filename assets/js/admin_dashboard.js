document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('.dashboard-sidebar .nav-link');
    const tabContents = document.querySelectorAll('.dashboard-main .tab-content');
    const userTableBody = document.getElementById('userTableBody');
    const userSearchInput = document.getElementById('userSearch');
    const userRoleFilter = document.getElementById('userRoleFilter');
    const userStatusFilter = document.getElementById('userStatusFilter');
    const userMembershipStatusFilter = document.getElementById('userMembershipStatusFilter');
    const userPagination = document.getElementById('userPagination');
    const userDetailsModal = document.getElementById('userDetailsModal');
    const closeModalButton = userDetailsModal.querySelector('.close-button');
    const editUserForm = document.getElementById('editUserForm');
<<<<<<< HEAD
=======
    const kycDocsContainer = document.getElementById('kycDocsContainer');
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672

    let currentPage = 1;
    const usersPerPage = 10;

    // Function to show active tab
    function showTab(tabId) {
        console.log('Attempting to show tab:', tabId);
        tabContents.forEach(content => {
            content.classList.remove('active');
        });
        sidebarLinks.forEach(link => {
            link.classList.remove('active');
        });

        const targetTabContent = document.getElementById(tabId);
        const targetSidebarLink = document.querySelector(`.dashboard-sidebar .nav-link[data-tab="${tabId}"]`);

        if (targetTabContent) {
            targetTabContent.classList.add('active');
            console.log('Tab content activated:', tabId);
        } else {
            console.error('Tab content not found for ID:', tabId);
        }

        if (targetSidebarLink) {
            targetSidebarLink.classList.add('active');
            console.log('Sidebar link activated for tab:', tabId);
        } else {
            console.error('Sidebar link not found for data-tab:', tabId);
        }

        // Load data specific to the tab
        if (tabId === 'admin-users') {
            console.log('Calling loadUsers() for admin-users tab.');
            loadUsers();
        } else if (tabId === 'admin-overview') {
            console.log('Calling loadAdminStats() for admin-overview tab.');
            loadAdminStats();
        }
    }

    // Event listeners for sidebar navigation
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const tabId = this.getAttribute('data-tab');
            showTab(tabId);
        });
    });

    // Initial tab load
    showTab('admin-overview');

    // --- Admin Overview Stats ---
    async function loadAdminStats() {
        try {
            const response = await fetch('php/admin_functions.php?action=getAdminStats');
            const data = await response.json();

            if (data.success) {
                document.getElementById('totalUsersCount').textContent = data.stats.totalUsers;
                document.getElementById('activeMembersCount').textContent = data.stats.activeMembers;
                document.getElementById('pendingMembershipsCount').textContent = data.stats.pendingMemberships;
                document.getElementById('newContactMessagesCount').textContent = data.stats.newContactMessages;
            } else {
                console.error('Failed to load admin stats:', data.message);
                // Display error or default values
            }
        } catch (error) {
            console.error('Error fetching admin stats:', error);
        }
    }

    // --- User Management ---
    async function loadUsers() {
        userTableBody.innerHTML = '<tr><td colspan="7">Loading users...</td></tr>';
        const searchTerm = userSearchInput.value;
        const role = userRoleFilter.value;
        const status = userStatusFilter.value;
        const membershipStatus = userMembershipStatusFilter.value;
        const offset = (currentPage - 1) * usersPerPage;

        try {
            const response = await fetch(`php/admin_functions.php?action=getUsers&search=${searchTerm}&role=${role}&status=${status}&membershipStatus=${membershipStatus}&limit=${usersPerPage}&offset=${offset}`);
            const data = await response.json();

            if (data.success) {
                renderUsersTable(data.users);
                renderPagination(data.total);
            } else {
                userTableBody.innerHTML = `<tr><td colspan="7">${data.message || 'Failed to load users.'}</td></tr>`;
                userPagination.innerHTML = '';
            }
        } catch (error) {
            console.error('Error fetching users:', error);
            userTableBody.innerHTML = '<tr><td colspan="7">Error loading users. Please try again.</td></tr>';
            userPagination.innerHTML = '';
        }
    }

    function renderUsersTable(users) {
        userTableBody.innerHTML = '';
        if (users.length === 0) {
            userTableBody.innerHTML = '<tr><td colspan="7">No users found.</td></tr>';
            return;
        }

        users.forEach(user => {
            const row = userTableBody.insertRow();
            row.innerHTML = `
                <td>${user.id}</td>
                <td>${user.first_name} ${user.last_name}</td>
                <td>${user.email}</td>
                <td>${user.role}</td>
                <td>${user.status}</td>
                <td>${user.membership_status} (${user.membership_expiry ? new Date(user.membership_expiry).toLocaleDateString() : 'N/A'})</td>
                <td class="action-buttons">
                    <button class="view-btn" data-id="${user.id}"><i class="fas fa-eye"></i> View</button>
                    <button class="edit-btn" data-id="${user.id}"><i class="fas fa-edit"></i> Edit</button>
                    <button class="delete-btn" data-id="${user.id}"><i class="fas fa-trash"></i> Delete</button>
                </td>
            `;
        });

        // Add event listeners for action buttons
        userTableBody.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function() {
                openUserDetailsModal(this.dataset.id, true); // true for view mode
            });
        });
        userTableBody.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                openUserDetailsModal(this.dataset.id, false); // false for edit mode
            });
        });
        userTableBody.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                    deleteUser(this.dataset.id);
                }
            });
        });
    }

    function renderPagination(totalUsers) {
        userPagination.innerHTML = '';
        const totalPages = Math.ceil(totalUsers / usersPerPage);

        if (totalPages > 1) {
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.textContent = i;
                button.classList.toggle('active', i === currentPage);
                button.addEventListener('click', function() {
                    currentPage = i;
                    loadUsers();
                });
                userPagination.appendChild(button);
            }
        }
    }

    // Search and filter event listeners
    userSearchInput.addEventListener('input', function() { currentPage = 1; loadUsers(); });
    userRoleFilter.addEventListener('change', function() { currentPage = 1; loadUsers(); });
    userStatusFilter.addEventListener('change', function() { currentPage = 1; loadUsers(); });
    userMembershipStatusFilter.addEventListener('change', function() { currentPage = 1; loadUsers(); });

    // --- User Details Modal ---
    async function openUserDetailsModal(userId, isViewMode) {
        try {
            const response = await fetch(`php/admin_functions.php?action=getUserDetails&userId=${userId}`);
            const data = await response.json();

            if (data.success) {
                const user = data.user;
                document.getElementById('editUserId').value = user.id;
                document.getElementById('editFirstName').value = user.first_name;
                document.getElementById('editLastName').value = user.last_name;
                document.getElementById('editEmail').value = user.email;
                document.getElementById('editPhone').value = user.phone;
                document.getElementById('editDob').value = user.date_of_birth;
                document.getElementById('editGender').value = user.gender;
                document.getElementById('editAddress').value = user.address;
                document.getElementById('editCity').value = user.city;
                document.getElementById('editState').value = user.state;
                document.getElementById('editPincode').value = user.pincode;
                document.getElementById('editOccupation').value = user.occupation;
                document.getElementById('editRole').value = user.role;
                document.getElementById('editStatus').value = user.status;
                document.getElementById('editMembershipType').value = user.membership_type;
                document.getElementById('editMembershipStatus').value = user.membership_status;
                document.getElementById('editMembershipExpiry').value = user.membership_expiry;

<<<<<<< HEAD
=======
                // Render KYC docs
                renderKycDocs(data.documents || []);

>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
                // Set form fields to readonly if in view mode
                const formFields = editUserForm.querySelectorAll('input, select, textarea');
                formFields.forEach(field => {
                    if (field.id !== 'editEmail') { // Email is always readonly
                        field.readOnly = isViewMode;
                        field.disabled = isViewMode;
                    }
                });
                editUserForm.querySelector('button[type="submit"]').style.display = isViewMode ? 'none' : 'block';

                userDetailsModal.style.display = 'block';
            } else {
                alert(data.message || 'Failed to fetch user details.');
            }
        } catch (error) {
            console.error('Error fetching user details:', error);
            alert('Error fetching user details. Please try again.');
        }
    }

<<<<<<< HEAD
=======
    function renderKycDocs(documents) {
        if (!kycDocsContainer) return;
        if (!documents || documents.length === 0) {
            kycDocsContainer.innerHTML = '<div class="kyc-card">No KYC documents uploaded.</div>';
            return;
        }

        // Ensure Aadhaar + PAN show even if one missing
        const byType = {};
        documents.forEach(d => { byType[d.doc_type] = d; });
        const order = ['aadhaar', 'pan'];

        kycDocsContainer.innerHTML = '';

        order.forEach(type => {
            const doc = byType[type];
            const title = type === 'aadhaar' ? 'Aadhaar' : 'PAN';
            if (!doc) {
                kycDocsContainer.insertAdjacentHTML('beforeend', `
                    <div class="kyc-card">
                        <h4>${title}</h4>
                        <div class="kyc-meta">Not uploaded</div>
                    </div>
                `);
                return;
            }

            const isImage = (doc.mime_type || '').startsWith('image/');
            const viewUrl = `php/view_document.php?id=${doc.id}`;
            const downloadUrl = `php/view_document.php?id=${doc.id}&download=1`;

            const preview = isImage
                ? `<img class="kyc-thumb" src="${viewUrl}" alt="${title} Document">`
                : `<div class="kyc-meta">PDF File: ${escapeHtml(doc.original_name || 'document.pdf')}</div>`;

            kycDocsContainer.insertAdjacentHTML('beforeend', `
                <div class="kyc-card">
                    <h4>${title}</h4>
                    <div class="kyc-meta"><b>ID:</b> ${escapeHtml(doc.id_number || '')}</div>
                    ${preview}
                    <div class="kyc-actions" style="margin-top:10px;">
                        <a href="${viewUrl}" target="_blank">View</a>
                        <a href="${downloadUrl}" target="_blank">Download</a>
                    </div>
                </div>
            `);
        });
    }

    function escapeHtml(str) {
        return String(str)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
    closeModalButton.addEventListener('click', function() {
        userDetailsModal.style.display = 'none';
    });

    window.addEventListener('click', function(event) {
        if (event.target == userDetailsModal) {
            userDetailsModal.style.display = 'none';
        }
    });

    editUserForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('action', 'updateUser');

        try {
            const response = await fetch('php/admin_functions.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                alert(data.message);
                userDetailsModal.style.display = 'none';
                loadUsers(); // Reload users to reflect changes
                loadAdminStats(); // Update stats if membership status changed
            } else {
                alert(data.message || 'Failed to update user.');
            }
        } catch (error) {
            console.error('Error updating user:', error);
            alert('Error updating user. Please try again.');
        }
    });

    // --- Delete User ---
    async function deleteUser(userId) {
        try {
            const formData = new FormData();
            formData.append('action', 'deleteUser');
            formData.append('userId', userId);

            const response = await fetch('php/admin_functions.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                alert(data.message);
                loadUsers(); // Reload users to reflect changes
                loadAdminStats(); // Update stats
            } else {
                alert(data.message || 'Failed to delete user.');
            }
        } catch (error) {
            console.error('Error deleting user:', error);
            alert('Error deleting user. Please try again.');
        }
    }

    // Hamburger menu functionality (reusing from main.js or dashboard.js if available)
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }

    // User dropdown functionality (reusing from main.js or dashboard.js if available)
    const userToggle = document.querySelector('.user-toggle');
    const userDropdown = document.querySelector('.user-dropdown');

    if (userToggle && userDropdown) {
        userToggle.addEventListener('click', (e) => {
            e.preventDefault();
            userDropdown.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (!userToggle.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.remove('active');
            }
        });
    }
});