<?php
require_once __DIR__ . '/../model/AdminNewsModel.php';

class AdminNewsController {
    private AdminNewsModel $model;

    public function __construct(AdminNewsModel $model)
    {
        $this->model = $model;
    }

    public function addForm(): array
    {
        return [ 'message' => null, 'error' => null ];
    }

    public function addSubmit(): array
    {
        $title = trim($_POST['tieu_de'] ?? '');
        $content = trim($_POST['noi_dung'] ?? '');
        $imageFileName = null;

        if ($title === '' || $content === '') {
            return [ 'message' => null, 'error' => 'Vui lòng nhập tiêu đề và nội dung.' ];
        }

        if (!empty($_FILES['hinh_anh']['name'])) {
            $uploadDir = __DIR__ . '/../../upload/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }
            $basename = basename($_FILES['hinh_anh']['name']);
            $ext = strtolower(pathinfo($basename, PATHINFO_EXTENSION));
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $basename);
            $targetPath = $uploadDir . $safeName;
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed)) {
                return [ 'message' => null, 'error' => 'Định dạng ảnh không hợp lệ.' ];
            }
            if (!move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $targetPath)) {
                return [ 'message' => null, 'error' => 'Tải ảnh lên thất bại.' ];
            }
            $imageFileName = $safeName;
        }

        $ok = $this->model->createPost($title, $content, $imageFileName);
        if ($ok) {
            return [ 'message' => 'Thêm bài viết thành công!', 'error' => null ];
        }
        return [ 'message' => null, 'error' => 'Không thể lưu vào cơ sở dữ liệu.' ];
    }
}
?>


