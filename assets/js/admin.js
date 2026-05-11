function showSection(sectionId) {
    document.getElementById('usersSection').style.display = 'none';
    document.getElementById('postsSection').style.display = 'none';
    document.getElementById('groupsSection').style.display = 'none';
    document.getElementById(sectionId).style.display = 'block';
    document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
    document.querySelector(`.sidebar-menu a[onclick="showSection('${sectionId}')"]`).classList.add('active');
}

// Create User
document.getElementById('createUserForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/admin/addUser', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            if (xhr.status === 200) {
                let data;
                try {
                    console.log(xhr.responseText);
                    data = JSON.parse(xhr.responseText);
                } catch {
                    alert('Invalid server response');
                    return;
                }
                if (data.success) {
                    alert('User created successfully!');
                    const tbody = document.querySelector('#usersSection tbody');
                    const tr = document.createElement('tr');
                    let imgSrc = '/NewLoginProject22/uploads/' + data.photo;
                    const fileInput = form.querySelector('input[name="profile_picture"]');
                    if (fileInput && fileInput.files && fileInput.files[0]) {
                        imgSrc = URL.createObjectURL(fileInput.files[0]);
                    }
                    tr.innerHTML = `<td>${data.user_id}</td> <td> <img src="${imgSrc}" width="40" height="40" alt="${data.username}">
                    ${data.username}
                    </td>
                    <td>${data.email}</td>
                    <td>${data.role}</td>
                    <td>${data.phone}</td>
                    <td>${data.bio}</td>
                    <td> <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editUserModal${data.user_id}">Edit</a>
                    <button type="button" class="btn btn-sm btn-danger delete-user-btn" data-user-id="${data.user_id}">Delete</button> </td>`;
                    tbody.appendChild(tr);
                    if (fileInput && fileInput.files[0]) {
                        const img = tr.querySelector('img');
                        img.onload = () => URL.revokeObjectURL(imgSrc);
                    }
                    form.reset();
                    const createModal = bootstrap.Modal.getInstance(form.closest('.modal'));
                    if (createModal) createModal.hide();
                }
            }
            else {
                alert('server error ');
            }
        }
        else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    };
    xhr.send(formData);
});

// Delete User
document.querySelector('#usersSection tbody').addEventListener('click', function (e) {
    if (!e.target.classList.contains('delete-user-btn')) return;
    const btn = e.target;
    const userId = btn.dataset.userId;
    const formData = new FormData();
    formData.append('user_id', userId);
    if (!confirm('Delete this user?')) return;
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/admin/deleteUser', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                let res;
                try {
                    res = JSON.parse(xhr.responseText);
                } catch {
                    alert('Invalid server response');
                    return;
                }
                if (res.success) btn.closest('tr').remove();
                else alert('Error: ' + (res.error || 'Unknown'));
            } else alert('Server error!');
        }
    };
    xhr.send(formData);
});

// Edit Post
document.addEventListener('DOMContentLoaded', () => {
    const sections = ['usersSection', 'postsSection', 'groupsSection'];
    const links = document.querySelectorAll('.sidebar-menu .menu-link');
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            sections.forEach(id => document.getElementById(id).style.display = 'none');
            const sectionId = link.dataset.section;
            document.getElementById(sectionId).style.display = 'block';
            links.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });
    const editForms = document.querySelectorAll('.edit-post-form');
    editForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const xhr = new XMLHttpRequest();
            xhr.open('POST', this.action, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        let response;
                        response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            alert('Post updated successfully!');
                            const postId = formData.get('post_id');
                            const newContent = formData.get('content');
                            const rows = document.querySelectorAll('#postsSection tbody tr');
                            rows.forEach(r => {
                                if (r.cells[0].textContent == postId) r.cells[3].textContent = newContent;
                            });
                            const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
                            if (modal) modal.hide();
                        } else {
                            alert('Error: ' + (response.error || 'Unknown error'));
                        }
                    } else alert('Server error!');
                }
            };
            xhr.send(formData);
        });
    });
});

// Delete Post
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.delete-post-btn').forEach(button => {
        button.addEventListener('click', function () {
            const postId = this.dataset.postId;
            if (!confirm('Are you sure you want to delete this post?')) return;
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/NewLoginProject22/post/deletepost', true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        let response;
                        try {
                            response = JSON.parse(xhr.responseText);
                        } catch {
                            alert('Invalid server response');
                            return;
                        }
                        if (response.success) {
                            button.closest('tr').remove();
                            alert('Post deleted successfully!');
                        } else alert('Error: ' + (response.error || 'Unknown error'));
                    } else alert('Server error!');
                }
            };
            const formData = new FormData();
            formData.append('post_id', postId);
            xhr.send(formData);
        });
    });
});

// Create Group
document.getElementById('createGroupForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/group/addGroup', true);
    xhr.onload = () => {
        if (xhr.status === 200) {
            let data;
            try { data = JSON.parse(xhr.responseText); } 
            catch { return alert('Invalid server response'); }
            if (data.success) {
                alert('Group created successfully!');
                const tbody = document.querySelector('#groupsSection tbody');
                const tr = document.createElement('tr');
                tr.dataset.groupId = data.group_id;
                tr.innerHTML = `
                    <td>${data.group_id}</td>
                    <td>${data.group_name}</td>
                    <td>
                        <button class="btn btn-sm btn-primary edit-group-btn" data-group-id="${data.group_id}" data-group-name="${data.group_name}" data-bs-toggle="modal" data-bs-target="#editGroupModal">Edit</button>
                        <button class="btn btn-sm btn-danger delete-group-btn" data-group-id="${data.group_id}">Delete</button>
                    </td>`;
                tbody.appendChild(tr);

                form.reset();
                const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
                if (modal) modal.hide();
            } else alert('Error: ' + (data.error || 'Unknown'));
        } else alert('Server error!');
    };
    xhr.send(formData);
});

// Edit Group
document.querySelector('#groupsSection tbody').addEventListener('click', function(e) {
    if (!e.target.classList.contains('edit-group-btn')) return;
    const btn = e.target;
    const modal = document.getElementById('editGroupModal');
    modal.querySelector('input[name="Group_ID"]').value = btn.dataset.groupId;
    modal.querySelector('input[name="group_name"]').value = btn.dataset.groupName;
});

// Submit Edit group form 
document.getElementById('editGroupForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/group/editGroup', true);
    xhr.onload = () => {
        if (xhr.status === 200) {
            let res;
            try { res = JSON.parse(xhr.responseText); } 
            catch { return alert('Invalid server response'); }
            if (res.success) {
                alert('Group updated successfully!');
                const groupId = formData.get('Group_ID');
                const newName = formData.get('group_name');
                const row = document.querySelector(`#groupsSection tbody tr[data-group-id="${groupId}"]`);
                if (row) {
                    row.cells[1].textContent = newName;
                    const editBtn = row.querySelector('.edit-group-btn');
                    editBtn.dataset.groupName = newName;
                }

                const modal = bootstrap.Modal.getInstance(this.closest('.modal'));
                if (modal) modal.hide();
            } else alert('Error: ' + (res.error || 'Unknown'));
        } else alert('Server error!');
    };
    xhr.send(formData);
});

// Delete Group
document.querySelector('#groupsSection tbody').addEventListener('click', function(e) {
    if (!e.target.classList.contains('delete-group-btn')) return;
    const btn = e.target;
    const groupId = btn.dataset.groupId;
    if (!confirm('Delete this group?')) return;
    const formData = new FormData();
    formData.append('group_id', groupId);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/group/deleteGroup', true);
    xhr.onload = () => {
        if (xhr.status === 200) {
            let res;
            try { res = JSON.parse(xhr.responseText); } 
            catch { return alert('Invalid server response'); }

            if (res.success) {
                btn.closest('tr').remove();
                alert('Group deleted successfully!');
            } else alert('Error: ' + (res.error || 'Unknown'));
        } else alert('Server error!');
    };
    xhr.send(formData);
});