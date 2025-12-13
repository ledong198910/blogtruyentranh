document.addEventListener("click", function (e) {

    // ===== CLICK LIKE COMMENT =====
    if (e.target.classList.contains("btn-like")) {

        let commentId = e.target.dataset.id;

        fetch("comment_like.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "comment_id=" + encodeURIComponent(commentId)
        })
        .then(response => response.text())
        .then(data => {
            console.log("Like result:", data);

            // Nếu bạn muốn tăng số Like ngay lập tức
            if (data.trim() === "OK") {

                let likeCountEl = document.querySelector("#like-count-" + commentId);

                if (likeCountEl) {
                    let old = parseInt(likeCountEl.innerText);
                    likeCountEl.innerText = old + 1;
                }
            }
        })
        .catch(err => console.error(err));
    }

});
