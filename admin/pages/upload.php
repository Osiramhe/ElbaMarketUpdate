<?php
// Stores an uploaded product image. Returns the new file name, or '' if it was rejected.
function save_product_image($file)
{
    if (!isset($file['error']) || is_array($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        echo 'There was an error uploading your file';
        return '';
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        echo 'File size is more than the required';
        return '';
    }
    // Trust the file's contents, not its name.
    $types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png');
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !isset($types[$info[2]])) {
        echo 'You can not upload files of this type!';
        return '';
    }
    $name = bin2hex(random_bytes(12)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        echo 'There was an error uploading your file';
        return '';
    }
    return $name;
}
