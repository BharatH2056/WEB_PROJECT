<?php
function hasPhoto(){global $u;return !empty($u['photo_exists']);}
function servePhoto(){
 global $id;
 if(!$id||!($jpg=val('SELECT jpeg FROM cc_photos WHERE uid=?',$id))){http_response_code(404);exit;}
 header('Content-Type: image/jpeg');header('Cross-Origin-Resource-Policy: same-origin');echo $jpg;exit;
}
function updatePhoto($action){
 global $id;
 check($id,'Sign in before changing your photo.');
 if($action==='removePhoto'){q('DELETE FROM cc_photos WHERE uid=?',$id);return 'Photo removed.';}
 $upload=$_FILES['portrait']??[];
 check(($upload['error']??-1)===UPLOAD_ERR_OK&&is_uploaded_file($upload['tmp_name']),'Choose a photo and try again.');
 $file=$upload['tmp_name'];
 check(filesize($file)<=1048576,'Processed image exceeds 1 MB.');
 $size=@getimagesize($file);
 check($size&&$size[2]===IMAGETYPE_JPEG&&$size[0]===512&&$size[1]===512,'Invalid picture. Try a different image.');
 check(substr(file_get_contents($file),-2)==="\xff\xd9",'Incomplete image.');
 q('REPLACE INTO cc_photos(uid,jpeg) VALUES(?,?)',$id,file_get_contents($file));return 'Profile photo updated.';}
