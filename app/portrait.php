<div class="portraitTools" id="portrait">
 <div class="initial"><?=avatar()?></div>
 <div class="photoInfo"><strong>Profile photo</strong><small>JPG, PNG or WebP · Up to 10 MB</small></div>
 <div class="photoButtons">
  <button type="button" id="choosePhoto"><?=icon('Edit')?><?=is_file(photoFile())?'Change photo':'Upload photo'?></button>
  <?php if(is_file(photoFile())): ?><button type="button" class="secondary" id="removePhoto">Remove</button><?php endif;?>
 </div>
 <input hidden id="photoFile" type="file" accept="image/png,image/jpeg,image/webp">
 <span id="photoError" role="alert"></span>
</div>
<dialog id="cropper" aria-labelledby="cropTitle">
 <h2 id="cropTitle">Adjust your photo</h2>
 <p>Drag the image to centre your face. The square photo also appears on your ID.</p>
 <canvas id="crop" width="512" height="512"></canvas>
 <label>Zoom<input type="range" id="zoom" min="1" max="4" step=".01" value="1"></label>
 <small>Use the arrow keys on the image to reposition it.</small>
 <p role="alert" id="cropError"></p>
 <div class="actions"><button type="button" class="secondary" id="cancelPhoto">Cancel</button><button type="button" id="savePhoto">Save photo</button></div>
</dialog>
<script src="photo.js" defer></script>
