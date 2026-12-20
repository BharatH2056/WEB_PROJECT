<?php
// Derive the path solely from the authenticated account and current database.
function photoFile(){
 global $demo,$config,$u;
 $source=$demo?'practice':$config['dsn'];
 return __DIR__.'/photos/'.hash('sha256',json_encode([$source,$u['id'],$u['email'],$u['created']])).'.jpg';
}
function servePhoto(){
 global $id;
 if(!$id||!is_file(photoFile())){http_response_code(404);exit;}
 header('Content-Type: image/jpeg');
 header('Cross-Origin-Resource-Policy: same-origin');
 readfile(photoFile());exit;
}
function updatePhoto($action){
 global $id;
 check($id,'Sign in before changing your photo.');
 $path=photoFile();
 if($action==='removePhoto'){
  check(!is_file($path)||@unlink($path),'Could not remove your photo. Check folder permissions.');
  return 'Photo removed.';
 }
 $upload=$_FILES['portrait']??[];
 check(($upload['error']??-1)===UPLOAD_ERR_OK&&is_uploaded_file($upload['tmp_name']),'Choose a photo and try again.');
 $file=$upload['tmp_name'];
 check(filesize($file)<=1048576,'Processed image exceeds 1 MB.');
 $size=@getimagesize($file);
 check($size&&$size[2]===IMAGETYPE_JPEG&&$size[0]===512&&$size[1]===512,'Invalid picture. Try a different image.');
 check(substr(file_get_contents($file),-2)==="\xff\xd9",'Incomplete image.');
 $dir=dirname($path);
 check(is_dir($dir)||@mkdir($dir,0700,true),'The app folder needs write permission to save photos.');
 $temp=$dir.'/'.bin2hex(random_bytes(16)).'.tmp';
 check(move_uploaded_file($file,$temp),'Unable to save the photo.');
 if(!@rename($temp,$path)){@unlink($temp);throw new DomainException('Unable to replace the photo. Check folder permissions.');}
 return 'Profile photo updated.';
}
