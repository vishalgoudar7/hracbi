// Dashboard functionality

document.addEventListener('DOMContentLoaded', function() {
    // Tab navigation
    const navLinks = document.querySelectorAll('.dashboard-nav .nav-link');
    const tabContents = document.querySelectorAll('.tab-content');

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetTab = this.getAttribute('data-tab');
            showTab(targetTab);
        });
    });

    window.showTab = function(tabName) {
        // Remove active class from all nav links and tab contents
        navLinks.forEach(link => link.classList.remove('active'));
        tabContents.forEach(content => content.classList.remove('active'));

        // Add active class to clicked nav link and corresponding tab content
        const activeLink = document.querySelector(`[data-tab="${tabName}"]`);
        const activeContent = document.getElementById(tabName);

        if (activeLink && activeContent) {
            activeLink.classList.add('active');
            activeContent.classList.add('active');
        }
    };

    // Profile form submission
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitButton = this.querySelector('button[type="submit"]');
            setButtonLoading(submitButton, true);

            const formData = new FormData(profileForm);

            fetch('php/update-profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                setButtonLoading(submitButton, false);
                
                if (data.success) {
                    showToast('Profile updated successfully!', 'success');
                } else {
                    showToast(data.message || 'Failed to update profile', 'error');
                }
            })
            .catch(error => {
                setButtonLoading(submitButton, false);
                console.error('Error:', error);
                showToast('An error occurred while updating profile', 'error');
            });
        });
    }

    // ID Card functions
    window.downloadIDCard = function() {
        // Create a printable version of the ID card
        const idCard = document.querySelector('.id-card');
        if (idCard) {
            // Clone the ID card for printing
            const printCard = idCard.cloneNode(true);
            printCard.style.cssText = `
                width: 350px;
                margin: 20px auto;
                background: white;
                border: 2px solid var(--primary-color);
                border-radius: 12px;
                padding: 1.5rem;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            `;

            // Create a new window for printing
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>HRACBI Member ID Card</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
                        .id-card { ${printCard.style.cssText} }
                        .id-card-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #e5e7eb; }
                        .id-logo { width: 50px; height: 50px; }
                        .org-info h5 { color: #1e40af; margin-bottom: 0.25rem; font-size: 1rem; }
                        .org-info p { color: #6b7280; margin: 0; font-size: 0.875rem; }
                        .id-card-body { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
                        .member-photo { width: 80px; height: 80px; background: #f8fafc; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #6b7280; }
                        .member-details h4 { color: #1f2937; margin-bottom: 0.5rem; font-size: 1.125rem; }
                        .member-details p { margin-bottom: 0.25rem; font-size: 0.875rem; color: #6b7280; }
                        .id-card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e5e7eb; }
                        .qr-code { width: 60px; height: 60px; background: #f8fafc; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #6b7280; }
                        .card-info p { margin: 0; font-size: 0.75rem; color: #6b7280; }
                        @media print { body { margin: 0; } }
                    </style>
                </head>
                <body>
                    ${printCard.outerHTML}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }
    };

    window.printIDCard = function() {
        downloadIDCard();
    };

    // Payment functions
    window.makePayment = function() {
        showToast('Payment gateway integration coming soon!', 'info');
    };

    window.renewMembership = function() {
        showToast('Membership renewal feature coming soon!', 'info');
    };

    // User menu toggle
    const userToggle = document.querySelector('.user-toggle');
    const userDropdown = document.querySelector('.user-dropdown');

    if (userToggle && userDropdown) {
        userToggle.addEventListener('click', function(e) {
            e.preventDefault();
            userDropdown.style.display = userDropdown.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!userToggle.contains(event.target) && !userDropdown.contains(event.target)) {
                userDropdown.style.display = 'none';
            }
        });
    }

    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        
        const colors = {
            success: '#10b981',
            error: '#ef4444',
            warning: '#f59e0b',
            info: '#3b82f6'
        };

        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${colors[type] || colors.info};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 6px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 10000;
            animation: slideInRight 0.3s ease;
            max-width: 300px;
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, 3000);
    }

    // Initialize dashboard
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab') || 'overview';
    showTab(activeTab);

    // Auto-refresh membership status (every 5 minutes)
    setInterval(function() {
        fetch('php/get-user-status.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update status displays
                    const statusElements = document.querySelectorAll('.status');
                    statusElements.forEach(element => {
                        if (element.textContent.toLowerCase() !== data.status.toLowerCase()) {
                            element.textContent = data.status;
                            element.className = `status ${data.status.toLowerCase()}`;
                            showToast(`Membership status updated to: ${data.status}`, 'info');
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error checking status:', error);
            });
    }, 300000); // 5 minutes

    // Responsive dashboard navigation for mobile
    if (window.innerWidth <= 768) {
        const dashboardNav = document.querySelector('.dashboard-nav ul');
        if (dashboardNav) {
            dashboardNav.addEventListener('scroll', function() {
                // Add scroll indicators if needed
            });
        }
    }
});