const postsContainer = document.getElementById('postsContainer');
const editCommentModal = new bootstrap.Modal(document.getElementById('editCommentModal'));
const editCommentForm = document.getElementById('editCommentForm');
const editCommentContent = document.getElementById('editCommentContent');
const editCommentId = document.getElementById('editCommentId');

// ========== ADD POST ==========
document.getElementById('postForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const userId = this.user_id.value;
    const content = this.content.value.trim();
    if (!content) return alert("Post content cannot be empty.");
    const formData = new FormData();
    formData.append('user_id', userId); 
    formData.append('content', content);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/post/addpost', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            let res;
            try {
                res = JSON.parse(xhr.responseText);
            } catch (e) {
                console.error("Invalid JSON:", xhr.responseText);
                return alert("Server error: invalid JSON response");
            };
            if (!res.success) return alert('Failed: ' + (res.error || 'Unknown'));
            const template = document.getElementById('post-template');
            const clone = template.content.cloneNode(true);
            clone.querySelector('.post-username').textContent = res.username;
            clone.querySelector('.post-time').textContent = res.created_at;
            clone.querySelector('.post-content').textContent = res.content;
            clone.querySelector('img').src = '/NewLoginProject22/uploads/' + (res.photo || 'default-avatar.png');
            const form = clone.querySelector('.commentForm');
            form.dataset.postId = res.post_id;
            form.querySelector('input[name="post_id"]').value = res.post_id;
            form.querySelector('input[name="user_id"]').value = userId;
            postsContainer.prepend(clone);
            attachCommentListener(form);
            document.getElementById('postContent').value = '';
        }
    };
    xhr.send(formData);
});

// ========== ADD COMMENT ==========
function attachCommentListener(form) {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/NewLoginProject22/comment/addComment', true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                let res;
                try {
                    res = JSON.parse(xhr.responseText);
                } catch (e) {
                    console.error("Invalid JSON:", xhr.responseText);
                    return alert("Server error: invalid JSON response");
                }
                if (!res.success) return alert('Failed: ' + (res.error || 'Unknown'));
                const commentsList = form.closest('.card-body').querySelector('.comments-list');
                const template = document.getElementById('comment-template');
                const clone = template.content.cloneNode(true);
                const commentItem = clone.querySelector('.comment-item');
                commentItem.dataset.commentId = res.comment_id;
                commentItem.querySelector('.comment-username').textContent = res.username;
                commentItem.querySelector('.comment-text').textContent = res.content;
                commentItem.querySelector('img').src = '/NewLoginProject22/uploads/' + (res.photo || 'default-avatar.png');
                commentItem.querySelector('.delete-comment-btn').addEventListener('click', handleDeleteClick);
                commentItem.querySelector('.edit-comment-btn').addEventListener('click', handleEditClick);
                commentsList.appendChild(commentItem);
                form.querySelector('input[name="content"]').value = '';
            }
        };
        xhr.send(formData);
    });
}
document.querySelectorAll('.commentForm').forEach(form => attachCommentListener(form));

// ========== EDIT COMMENT ==========
function handleEditClick(e) {
    const commentItem = e.currentTarget.closest('.comment-item');
    editCommentId.value = commentItem.dataset.commentId;
    editCommentContent.value = commentItem.querySelector('.comment-text').innerText.trim();
    editCommentModal.show();
}

editCommentForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/comment/editcomment', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            let res;
            try {
                res = JSON.parse(xhr.responseText);
            } catch (e) {
                console.error("Invalid JSON:", xhr.responseText);
                return alert("Server error: invalid JSON response");
            }
            if (!res.success) return alert('Failed to update comment.');
            const commentItem = document.querySelector(`.comment-item[data-comment-id="${res.comment_id}"]`);
            if (commentItem) {
                commentItem.querySelector('.comment-text').innerText = res.content;
                const editBtn = commentItem.querySelector('.edit-comment-btn');
                const deleteBtn = commentItem.querySelector('.delete-comment-btn');
                editBtn.removeEventListener('click', handleEditClick);
                deleteBtn.removeEventListener('click', handleDeleteClick);
                editBtn.addEventListener('click', handleEditClick);
                deleteBtn.addEventListener('click', handleDeleteClick);
            }
            editCommentModal.hide();
        }
    };
    xhr.send(formData);
});

// ========== DELETE COMMENT ==========
function handleDeleteClick(e) {
    const commentItem = e.currentTarget.closest('.comment-item');
    if (!confirm("Are you sure you want to delete this comment?")) return;
    const formData = new FormData();
    formData.append('comment_id', commentItem.dataset.commentId);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/comment/deleteComment', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            const res = JSON.parse(xhr.responseText);
            if (!res.success) return alert(res.error || 'Failed to delete comment');
            commentItem.remove();
        }
    };
    xhr.send(formData);
}

document.querySelectorAll('.edit-comment-btn').forEach(btn => btn.addEventListener('click', handleEditClick));
document.querySelectorAll('.delete-comment-btn').forEach(btn => btn.addEventListener('click', handleDeleteClick));

// ========== JOIN GROUP ==========
document.querySelectorAll('.join-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const groupId = this.dataset.groupId;
        const userId = this.dataset.userId;
        if (!confirm("Join this group?")) return;
        const formData = new FormData();
        formData.append('group_id', groupId);
        formData.append('user_id', userId);
        const xhr = new XMLHttpRequest();
        xhr.open('POST','/NewLoginProject22/group/joinGroupAction', true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                const res = JSON.parse(xhr.responseText);
                if (!res.success) return alert('Failed: ' + (res.error || 'Unknown'));
                let groupCard = document.querySelector(`#group-${res.group_id}`);
                if (groupCard) {
                    groupCard.remove();
                }
                alert("Joined group!");
            }
        };
        xhr.send(formData);
    });
});