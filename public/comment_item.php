<div class="comment-item" style="padding:10px;border-bottom:1px solid #333;">
    <div style="display:flex;align-items:center;">
        <img src="<?= $row['avatar'] ?: './default-avatar.png' ?>" 
             style="width:35px;height:35px;border-radius:50%;margin-right:10px;">
        <strong><?= htmlspecialchars($row['username']) ?></strong>
        <span style="color:#888;margin-left:10px;font-size:12px;">
            <?= $row['created_at'] ?>
        </span>
    </div>

    <div style="margin-top:5px;">
        <?= nl2br(htmlspecialchars($row['content'])) ?>
    </div>
</div>
