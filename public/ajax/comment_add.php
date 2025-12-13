document.getElementById("commentForm").addEventListener("submit", function(e){
    e.preventDefault();
    let txt = document.getElementById("content").value.trim();
    if (!txt) return;
    fetch("comment_add.php", {
        method:"POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "chapter_id=<?= $chapter_id ?>&content=" + encodeURIComponent(txt)
    })
    .then(r => r.json())
    .then(j => {
        if (j.status === 'success') {
            document.getElementById("content").value = "";
            loadComments();
        } else {
            alert(j.msg || 'Lỗi');
        }
    });
});
