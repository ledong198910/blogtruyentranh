<?php
function renderComment($c, $children) {
?>
<div class="comment-box" style="background:#141821;padding:15px;border-radius:10px;margin-bottom:10px;">
    <div style="display:flex;align-items:center;">
        <div style="width:40px;height:40px;background:#222;border-radius:50%;margin-right:10px;"></div>
        <b><?= htmlspecialchars($c["username"]) ?></b>
    </div>

    <div style="margin-left:50px;margin-top:5px;">
        <?= nl2br(htmlspecialchars($c["content"])) ?>
    </div>

    <div style="margin-left:50px;margin-top:8px;display:flex;gap:20px;color:#7a8aa0;font-size:14px;">
        <span class="like-btn" data-id="<?= $c["id"] ?>" style="cursor:pointer;">
            👍 Like (<?= $c["likes"] ?>)
        </span>
        <span class="reply-btn" data-id="<?= $c["id"] ?>" style="cursor:pointer;">
            💬 Trả lời
        </span>
    </div>

    <!-- Form trả lời -->
    <div class="reply-form reply-box-<?= $c["id"] ?>" style="display:none;margin-left:50px;margin-top:10px;">
        <textarea class="reply-content-<?= $c["id"] ?>" rows="2" style="width:60%;padding:8px;border-radius:8px;background:#0f141a;color:white;"></textarea>
        <button class="send-reply-btn" data-id="<?= $c["id"] ?>" style="padding:8px 15px;border:none;background:#2563eb;border-radius:8px;color:white;cursor:pointer;">
            Gửi trả lời
        </button>
    </div>

    <!-- Render các trả lời -->
    <?php if (!empty($children[$c["id"]])) { ?>
        <div style="margin-left:50px;margin-top:10px;">
            <?php foreach ($children[$c["id"]] as $child) renderComment($child, $children); ?>
        </div>
    <?php } ?>
</div>
<?php
}
?>
