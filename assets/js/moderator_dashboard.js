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
    const closeModalButton = userDetailsModal ? userDetailsModal.querySelector('.close-button') : null;

    let currentPage = 1;
    const usersPerPage = 10;

    function showTab(tabId) {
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
        }
        if (targetSidebarLink) {
            targetSidebarLink.classList.add('active');
        }

        if (tabId === 'moderator-users') {
            loadUsers();
        }
    }

    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const tabId = this.getAttribute('data-tab');
            showTab(tabId);
        });
    });

    showTab('moderator-users');

    async function loadUsers() {
        if (!userTableBody) return;
        userTableBody.innerHTML = '<tr><td colspan="7">Loading users...</td></tr>';
        const searchTerm = userSearchInput ? userSearchInput.value : '';
        const role = userRoleFilter ? userRoleFilter.value : '';
        const status = userStatusFilter ? userStatusFilter.value : '';
        const membershipStatus = userMembershipStatusFilter ? userMembershipStatusFilter.value : '';
        const offset = (currentPage - 1) * usersPerPage;

        try {
            const response = await fetch(`php/admin_functions.php?action=getUsers&search=${searchTerm}&role=${role}&status=${status}&membershipStatus=${membershipStatus}&limit=${usersPerPage}&offset=${offset}`);
            const data = await response.json();

            if (data.success) {
                renderUsersTable(data.users || []);
                renderPagination(data.total || 0);
            } else {
                userTableBody.innerHTML = `<tr><td colspan="7">${data.message || 'Failed to load users.'}</td></tr>`;
                if (userPagination) {
                    userPagination.innerHTML = '';
                }
            }
        } catch (error) {
            console.error('Error fetching users:', error);
            userTableBody.innerHTML = '<tr><td colspan="7">Error loading users. Please try again.</td></tr>';
            if (userPagination) {
                userPagination.innerHTML = '';
            }
        }
    }

    function renderUsersTable(users) {
        if (!userTableBody) return;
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
                </td>
            `;
        });

        userTableBody.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function() {
                openUserDetailsModal(this.dataset.id);
            });
        });
    }

    function renderPagination(totalUsers) {
        if (!userPagination) return;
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

    if (userSearchInput) {
        userSearchInput.addEventListener('input', function() { currentPage = 1; loadUsers(); });
    }
    if (userRoleFilter) {
        userRoleFilter.addEventListener('change', function() { currentPage = 1; loadUsers(); });
    }
    if (userStatusFilter) {
        userStatusFilter.addEventListener('change', function() { currentPage = 1; loadUsers(); });
    }
    if (userMembershipStatusFilter) {
        userMembershipStatusFilter.addEventListener('change', function() { currentPage = 1; loadUsers(); });
    }

    async function openUserDetailsModal(userId) {
        if (!userDetailsModal) return;
        try {
            const response = await fetch(`php/admin_functions.php?action=getUserDetails&userId=${userId}`);
            const data = await response.json();

            if (data.success && data.user) {
                const user = data.user;
                setFieldValue('editUserId', user.id);
                setFieldValue('editFirstName', user.first_name);
                setFieldValue('editLastName', user.last_name);
                setFieldValue('editEmail', user.email);
                setFieldValue('editPhone', user.phone);
                setFieldValue('editDob', user.date_of_birth);
                setFieldValue('editGender', user.gender);
                setFieldValue('editAddress', user.address);
                setFieldValue('editCity', user.city);
                setFieldValue('editState', user.state);
                setFieldValue('editPincode', user.pincode);
                setFieldValue('editOccupation', user.occupation);
                setFieldValue('editRole', user.role);
                setFieldValue('editStatus', user.status);
                setFieldValue('editMembershipType', user.membership_type);
                setFieldValue('editMembershipStatus', user.membership_status);
                setFieldValue('editMembershipExpiry', user.membership_expiry);

                userDetailsModal.style.display = 'block';
            } else {
                alert(data.message || 'Failed to fetch user details.');
            }
        } catch (error) {
            console.error('Error fetching user details:', error);
            alert('Error fetching user details. Please try again.');
        }
    }

    function setFieldValue(id, value) {
        const field = document.getElementById(id);
        if (field) {
            field.value = value ?? '';
        }
    }

    if (closeModalButton) {
        closeModalButton.addEventListener('click', function() {
            userDetailsModal.style.display = 'none';
        });
    }

    window.addEventListener('click', function(event) {
        if (userDetailsModal && event.target === userDetailsModal) {
            userDetailsModal.style.display = 'none';
        }
    });

    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }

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
