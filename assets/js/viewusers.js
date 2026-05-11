// view users of each group
function viewUsers(groupId) {
    const modalElement = document.getElementById('usersModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
    const body = document.getElementById('usersModalBody');
    body.innerHTML = '<div class="text-center">Loading...</div>';
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/group/getUserInGroups', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                try {
                    const users = JSON.parse(xhr.responseText);
                    if (!users || users.length === 0) {
                        body.innerHTML = '<p>No users in this group.</p>';
                        return;
                    }
                    let html = '<ul class="list-unstyled">';
                    users.forEach(user => {
                        html += `<li class="d-flex align-items-center mb-2">
                            <img src="/NewLoginProject22/uploads/${user.photo_url || 'default-avatar.png'}" 
                                 alt="Photo" class="rounded-circle me-2" width="40" height="40">
                            <span>${user.Username}</span>
                        </li>`;
                    });
                    html += '</ul>';
                    body.innerHTML = html;

                } catch (err) {
                    body.innerHTML = '<p class="text-danger">Error parsing users data.</p>';
                    console.error(err);
                }
            } else {
                body.innerHTML = '<p class="text-danger">Error loading users.</p>';
                console.error(xhr.statusText);
            }
        }
    };
    const formData = new FormData();
    formData.append('group_id', groupId);
    xhr.send(formData);
}
