const editModal = document.getElementById('editModal');
const editForm = document.getElementById('editPostForm');
const modalPostID = document.getElementById('modalPostID');
const modalPostContent = document.getElementById('modalPostContent');

document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        modalPostID.value = btn.dataset.postId;
        modalPostContent.value = btn.dataset.postContent;
    });
});

// edit post
editForm.addEventListener('submit', function (e) {
    e.preventDefault();
    let formData = new FormData(editForm);
    let xhr = new XMLHttpRequest();
    xhr.open('POST', '/NewLoginProject22/post/editpost', true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    console.log("asd");
                    let res = JSON.parse(xhr.responseText);
                    if (res.success) {
                        document.querySelector(`.card[data-post-id='${modalPostID.value}'] .post-content`).textContent = modalPostContent.value;
                        bootstrap.Modal.getInstance(editModal).hide();
                        alert(res.message || "Post updated successfully");
                    } else {
                        alert(res.message || "Failed to update post");
                    }
                } catch (err) {
                    alert("Server returned invalid response");
                }
            } else {
                alert('Server error');
            }
        }
    };
    xhr.send(formData);
});

// delete post
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!confirm('Are you sure you want to delete this post?')) {
            return;
        }
        let formData = new FormData(form);
        let xhr = new XMLHttpRequest();
        xhr.open('POST', '/NewLoginProject22/post/deletepost', true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        let res = JSON.parse(xhr.responseText);
                        if (res.success) {
                            let postCard = document.querySelector(`.card[data-post-id='${res.post_id}']`);
                            if (postCard) postCard.remove();
                            alert('Post deleted successfully');
                        }
                        else {
                            alert('unable to delete Post');

                        }
                    } catch (err) {
                        console.error("Invalid JSON:", xhr.responseText);
                        alert("Server returned invalid response");
                    }
                } else {
                    alert('Server error while deleting');
                }
            }
        };
        xhr.send(formData);
    });
});