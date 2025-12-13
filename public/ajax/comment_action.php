<?php
// public/ajax/comment_action.php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/db.php'; // sửa đường dẫn nếu cần

if (!isset($_SESSION['user'])) {
    echo json_encode(['ok'=>0,'msg'=>'Bạn cần đăng nhập để thực hiện hành động này.']);
    exit;
}

$user_id = (int)$_SESSION['user']['id'];
$action = $_POST['action'] ?? '';
$chapter_id = isset($_POST['chapter_id']) ? (int)$_POST['chapter_id'] : 0;

// helper trả về comment html (chỉ id -> render lại comment_list)
function render_comments_html($chapter_id, $pdo) {
    // include small renderer: reuse code from comment_list.php logic
    $stmt = $pdo->prepare("
        SELECT c.id, c.chapter_id, c.story_id, c.user_id, c.content, c.created_at, COALESCE(c.likes,0) AS likes, COALESCE(c.parent_id,0) AS parent_id, u.username
        FROM comments c
        LEFT JOIN users u ON u.id = c.user_id
        WHERE c.chapter_id = ?
        ORDER BY c.id ASC
    ");
    $stmt->execute([$chapter_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $parents = []; $children = [];
    foreach ($rows as $r) {
        $r['username'] = $r['username'] ?: 'Ẩn danh';
        if ((int)$r['parent_id'] === 0) $parents[] = $r;
        else $children[(int)$r['parent_id']][] = $r;
    }

    ob_start();
    foreach ($parents as $c) {
        render_single_comment($c, $children);
    }
    return ob_get_clean();
}

function render_single_comment($c, $childrenMap) {
    $id = (int)$c['id'];
    $username = htmlspecialchars($c['username']);
    $content = nl2br(htmlspecialchars($c['content']));
    $time = htmlspecialchars($c['created_at']);
    $likes = (int)$c['likes'];

    echo '<div class="comment-box" style="display:flex;gap:12px;align-items:flex-start;margin-bottom:14px;">';
    echo '<div style="width:42px;height:42px;border-radius:50%;background:#2b3440;flex:0 0 42px"></div>';
    echo '<div style="flex:1">';
    echo '<div style="display:flex;align-items:center;gap:10px">';
    echo '<b style="color:#8ab4ff">'.$username.'</b>';
    echo '<span style="color:#7b8794;font-size:12px;margin-left:8px">'.$time.'</span>';
    echo '</div>';
    echo '<div style="margin-top:8px;padding:12px;background:#0f1720;border-radius:8px;color:#e6eef8;line-height:1.5">'.$content.'</div>';
    echo '<div style="margin-top:8px;display:flex;gap:16px;align-items:center;color:#9aa6b2;font-size:13px">';
    echo '<button class="like-btn" data-id="'.$id.'" style="background:transparent;border:none;color:#9aa6b2;cursor:pointer">👍 <span class="like-count">'.$likes.'</span></button>';
    echo '<button class="reply-btn" data-id="'.$id.'" style="background:transparent;border:none;color:#9aa6b2;cursor:pointer">💬 Trả lời</button>';
    echo '</div>';
    echo '<div class="reply-form reply-box-'.$id.'" style="display:none;margin-top:8px">';
    echo '<textarea class="reply-content-'.$id.'" rows="2" style="width:70%;padding:8px;border-radius:6px;background:#0b1116;color:#eee;border:1px solid #1f2933"></textarea>';
    echo '<button class="send-reply-btn" data-id="'.$id.'" style="margin-left:8px;padding:8px 12px;border-radius:6px;border:none;background:#2563eb;color:#fff;cursor:pointer">Gửi</button>';
    echo '</div>';

    // replies
    if (!empty($childrenMap[$id])) {
        echo '<div style="margin-top:10px;margin-left:52px">';
        foreach ($childrenMap[$id] as $ch) {
            $chid = (int)$ch['id'];
            $cuser = htmlspecialchars($ch['username']);
            $ccontent = nl2br(htmlspecialchars($ch['content']));
            $ctime = htmlspecialchars($ch['created_at']);
            $clikes = (int)$ch['likes'];

            echo '<div style="display:flex;gap:10px;margin-bottom:10px">';
            echo '<div style="width:36px;height:36px;border-radius:50%;background:#202730;flex:0 0 36px"></div>';
            echo '<div style="flex:1">';
            echo '<div style="display:flex;align-items:center;gap:8px"><b style="color:#8ab4ff">'.$cuser.'</b><span style="color:#7b8794;font-size:12px">'.$ctime.'</span></div>';
            echo '<div style="margin-top:6px;padding:10px;background:#0d1419;border-radius:8px;color:#dbe8ff">'.$ccontent.'</div>';
            echo '<div style="margin-top:6px;color:#9aa6b2;font-size:13px">';
            echo '<button class="like-btn" data-id="'.$chid.'" style="background:transparent;border:none;color:#9aa6b2;cursor:pointer">👍 <span class="like-count">'.$clikes.'</span></button>';
            echo '</div>';
            echo '</div></div>';
        }
        echo '</div>';
    }

    echo '</div></div>';
}

// ACTIONS
if ($action === 'add') {
    $content = trim($_POST['content'] ?? '');
    if ($chapter_id <= 0 || $content === '') {
        echo json_encode(['ok'=>0,'msg'=>'Dữ liệu không hợp lệ.']);
        exit;
    }
    $story_id = isset($_POST['story_id']) ? (int)$_POST['story_id'] : null;

    $ins = $pdo->prepare("INSERT INTO comments (chapter_id, story_id, user_id, parent_id, content) VALUES (?, ?, ?, 0, ?)");
    $ins->execute([$chapter_id, $story_id, $user_id, $content]);

    $html = render_comments_html($chapter_id, $pdo);
    echo json_encode(['ok'=>1,'msg'=>'Đã thêm bình luận.','html'=>$html]);
    exit;
}

if ($action === 'reply') {
    $parent_id = (int)($_POST['parent_id'] ?? 0);
    $content = trim($_POST['content'] ?? '');
    if ($chapter_id <= 0 || $parent_id <= 0 || $content === '') {
        echo json_encode(['ok'=>0,'msg'=>'Dữ liệu trả lời không hợp lệ.']);
        exit;
    }
    $story_id = isset($_POST['story_id']) ? (int)$_POST['story_id'] : null;

    $ins = $pdo->prepare("INSERT INTO comments (chapter_id, story_id, user_id, parent_id, content) VALUES (?, ?, ?, ?, ?)");
    $ins->execute([$chapter_id, $story_id, $user_id, $parent_id, $content]);

    $html = render_comments_html($chapter_id, $pdo);
    echo json_encode(['ok'=>1,'msg'=>'Đã gửi trả lời.','html'=>$html]);
    exit;
}

if ($action === 'like') {
    $comment_id = (int)($_POST['comment_id'] ?? 0);
    if ($comment_id <= 0) {
        echo json_encode(['ok'=>0,'msg'=>'ID comment không hợp lệ.']);
        exit;
    }

    // nếu đã like -> unlike (toggle)
    $check = $pdo->prepare("SELECT id FROM comment_likes WHERE comment_id = ? AND user_id = ?");
    $check->execute([$comment_id, $user_id]);
    $exists = $check->fetchColumn();

    if ($exists) {
        // remove like
        $del = $pdo->prepare("DELETE FROM comment_likes WHERE id = ?");
        $del->execute([$exists]);
        $upd = $pdo->prepare("UPDATE comments SET likes = GREATEST(likes - 1, 0) WHERE id = ?");
        $upd->execute([$comment_id]);
        $liked = 0;
    } else {
        $ins = $pdo->prepare("INSERT INTO comment_likes (comment_id, user_id) VALUES (?, ?)");
        try {
            $ins->execute([$comment_id, $user_id]);
            $upd = $pdo->prepare("UPDATE comments SET likes = likes + 1 WHERE id = ?");
            $upd->execute([$comment_id]);
            $liked = 1;
        } catch (Exception $e) {
            echo json_encode(['ok'=>0,'msg'=>'Lỗi thao tác like.']);
            exit;
        }
    }

    // trả về likes mới
    $c = $pdo->prepare("SELECT COALESCE(likes,0) FROM comments WHERE id = ?");
    $c->execute([$comment_id]);
    $likes = (int)$c->fetchColumn();

    echo json_encode(['ok'=>1,'liked'=>$liked,'likes'=>$likes]);
    exit;
}

echo json_encode(['ok'=>0,'msg'=>'Hành động không hợp lệ.']);
