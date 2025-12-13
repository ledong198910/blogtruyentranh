// Client comment JS (used by chapter.php)
let commentOffset = 0;
const COMMENT_LIMIT = 5;
const listEl = () => document.getElementById("comment_list");
const loadMoreBtn = () => document.getElementById("load_more_btn");
const contentEl = () => document.getElementById("comment_content");
const sendBtn = () => document.getElementById("send_comment_btn");

function buildCommentHtml(c) {
    const el = document.createElement("div");
    el.className = "comment-item";
    el.innerHTML = `
        <div class="comment-header"><strong>${escapeHtml(c.username)}</strong> <small>${c.created_at}</small></div>
        <div class="comment-body">${escapeHtml(c.content).replace(/\n/g,'<br>')}</div>
        <div class="comment-actions">
            <button class="btn-reply" data-id="${c.id}">Reply</button>
            <button class="btn-like" data-id="${c.id}">Like (${c.likes})</button>
        </div>
        <div class="comment-children"></div>
    `;
    return el;
}

function escapeHtml(s){ if(!s) return ''; return s.replace(/[&<>"']/g, function(m){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];}); }

function attachButtons() {
    document.querySelectorAll(".btn-like").forEach(b=>{
        b.onclick = () => {
            const id = b.dataset.id;
            fetch("../api/like_comment.php", { method:"POST", body: new URLSearchParams({comment_id: id}) })
                .then(r=>r.json()).then(()=> { commentOffset = 0; listEl().innerHTML = ""; loadComments(); });
        };
    });
    document.querySelectorAll(".btn-reply").forEach(b=>{
        b.onclick = () => {
            const id = b.dataset.id;
            // show a small reply box under this comment (one box only)
            const parent = b.closest(".comment-item");
            if (!parent) return;
            let box = parent.querySelector(".reply-box");
            if (box) { box.remove(); return; }
            box = document.createElement("div");
            box.className = "reply-box";
            box.innerHTML = `<textarea class="reply-input" rows="3"></textarea><br><button class="reply-send">Gửi</button>`;
            parent.appendChild(box);
            box.querySelector(".reply-send").onclick = () => {
                const text = box.querySelector(".reply-input").value.trim();
                if (!text) return alert("Nội dung trống.");
                sendComment(STORY_ID, CHAPTER_ID, id, text);
            };
        };
    });
}

function renderComments(comments) {
    const container = listEl();
    comments.forEach(c => {
        const el = buildCommentHtml(c);
        container.appendChild(el);
        // add replies
        if (c.replies && c.replies.length) {
            const childWrap = el.querySelector(".comment-children");
            c.replies.forEach(r=>{
                const reply = document.createElement("div");
                reply.className = "comment-reply";
                reply.innerHTML = `<b>${escapeHtml(r.username)}</b> <small>${r.created_at}</small><div>${escapeHtml(r.content)}</div>`;
                childWrap.appendChild(reply);
            });
        }
    });
    attachButtons();
}

function loadComments(){
    fetch(`../api/comments.php?chapter_id=${CHAPTER_ID}&offset=${commentOffset}&limit=${COMMENT_LIMIT}`)
        .then(r=>r.json())
        .then(data=>{
            if (!data.success) return;
            renderComments(data.comments);
            if (data.has_more) loadMoreBtn().style.display = "inline-block"; else loadMoreBtn().style.display = "none";
        });
}

function loadMoreComments(){
    commentOffset += COMMENT_LIMIT;
    loadComments();
}

function sendComment(storyId, chapterId, parent_id = 0, textOverride = null) {
    if (textOverride === null) {
        if (!contentEl()) return;
        if (!contentEl().value.trim()) return alert("Nội dung trống.");
    }
    const content = textOverride !== null ? textOverride : contentEl().value.trim();
    fetch("../api/comments.php", {
        method: "POST",
        body: new URLSearchParams({ story_id: storyId, chapter_id: chapterId, parent_id: parent_id, content })
    })
    .then(r=>r.json())
    .then(data=>{
        if (data.success) {
            if (textOverride === null) contentEl().value = "";
            commentOffset = 0;
            listEl().innerHTML = "";
            loadComments();
        } else {
            alert(data.message || "Lỗi gửi bình luận");
        }
    });
}

// wire UI
document.addEventListener("DOMContentLoaded", ()=>{
    if (sendBtn()) sendBtn().onclick = ()=> sendComment(STORY_ID, CHAPTER_ID);
    if (loadMoreBtn()) loadMoreBtn().onclick = loadMoreComments;
    loadComments();
});
