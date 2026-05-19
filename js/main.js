document.addEventListener('DOMContentLoaded', () => {
    
    function showToast(message, isSuccess) {
        const toast = document.getElementById('toast');
        if (!toast) return;
        toast.innerText = message;
        toast.style.backgroundColor = isSuccess ? '#4CAF50' : '#f44336';
        toast.className = "show";
        setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
    }

    const studentLoginForm = document.getElementById('studentLoginForm');
    if (studentLoginForm) {
        studentLoginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'student_login');
            formData.append('name', document.getElementById('name').value);
            formData.append('usn', document.getElementById('usn').value);

            fetch('api/auth.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = 'instructions.php';
                    } else {
                        if (data.message === 'ALREADY VOTED') {
                            alert('YOU ALREADY VOTED');
                        } else {
                            showToast(data.message, false);
                        }
                    }
                });
        });
    }

    const adminLoginForm = document.getElementById('adminLoginForm');
    if (adminLoginForm) {
        adminLoginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'admin_login');
            formData.append('username', document.getElementById('username').value);
            formData.append('password', document.getElementById('password').value);

            fetch('api/auth.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = 'admin_dashboard.php';
                    } else {
                        showToast(data.message, false);
                    }
                });
        });
    }

    const addStudentForm = document.getElementById('addStudentForm');
    if (addStudentForm) {
        addStudentForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'add_student');
            formData.append('name', document.getElementById('stuName').value);
            formData.append('usn', document.getElementById('stuUsn').value);

            fetch('api/admin_actions.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    showToast(data.message, data.status === 'success');
                    if(data.status === 'success') addStudentForm.reset();
                });
        });
    }

    const addCandidateForm = document.getElementById('addCandidateForm');
    if (addCandidateForm) {
        addCandidateForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'add_candidate');
            formData.append('name', document.getElementById('candName').value);
            formData.append('symbol', document.getElementById('candSymbol').value);

            fetch('api/admin_actions.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    showToast(data.message, data.status === 'success');
                    if(data.status === 'success') addCandidateForm.reset();
                });
        });
    }

    const updateSettingsForm = document.getElementById('updateSettingsForm');
    if (updateSettingsForm) {
        updateSettingsForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'update_settings');
            formData.append('end_time', document.getElementById('endTime').value);
            formData.append('status', document.getElementById('status').value);

            fetch('api/admin_actions.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    showToast(data.message, data.status === 'success');
                });
        });
    }

    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            const formData = new FormData();
            formData.append('action', 'logout');
            fetch('api/auth.php', { method: 'POST', body: formData })
                .then(() => window.location.href = 'index.php');
        });
    }
});
