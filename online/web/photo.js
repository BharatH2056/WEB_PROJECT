(()=>{
 const el=id=>document.getElementById(id);
 const canvas=el('crop'),ctx=canvas.getContext('2d'),modal=el('cropper'),file=el('photoFile');
 let pic,x,y,start,busy=false;
 function paint(){
  const scale=512/Math.min(pic.width,pic.height)*Number(el('zoom').value);
  const width=pic.width*scale,height=pic.height*scale;
  const limit=(v,n)=>Math.min((n-512)/2,Math.max((512-n)/2,v));
  x=limit(x,width);y=limit(y,height);
  ctx.fillStyle='#fff';ctx.fillRect(0,0,512,512);
  ctx.drawImage(pic,(512-width)/2+x,(512-height)/2+y,width,height);
 }
 el('choosePhoto').onclick=()=>file.click();
 file.onchange=async()=>{
  const src=file.files[0];file.value='';if(!src)return;
  const error=el('photoError');error.textContent='';
  if(!['image/jpeg','image/png','image/webp'].includes(src.type)||src.size>10485760){
   error.textContent='Choose a JPG, PNG or WebP file up to 10 MB.';return;
  }
  try{
   pic=await createImageBitmap(src,{imageOrientation:'from-image'});
   el('zoom').value=1;x=y=0;start=null;paint();
   el('cropError').textContent='';modal.showModal();
  }catch{error.textContent='Cannot open this image. Try a different JPG, PNG or WebP.'}
 };
 canvas.tabIndex=0;
 canvas.onkeydown=e=>{
  if(!e.key.startsWith('Arrow'))return;
  e.preventDefault();x+=10*((e.key==='ArrowRight')-(e.key==='ArrowLeft'));y+=10*((e.key==='ArrowDown')-(e.key==='ArrowUp'));paint();
 };
 canvas.onpointerdown=e=>{canvas.setPointerCapture(e.pointerId);start=[e.clientX,e.clientY,x,y]};
 canvas.onpointermove=e=>{
  if(!start)return;
  x=start[2]+(e.clientX-start[0])*512/canvas.clientWidth;
  y=start[3]+(e.clientY-start[1])*512/canvas.clientHeight;paint();
 };
 canvas.onlostpointercapture=()=>start=null;
 el('zoom').oninput=paint;
 el('cancelPhoto').onclick=()=>modal.close();
 modal.oncancel=e=>{if(busy)e.preventDefault()};
 modal.onclose=()=>pic?.close();
 async function send(remove=false){
  if(busy)return;
  busy=true;
  const buttons=[...document.querySelectorAll('#portrait button,#cropper button')];
  buttons.forEach(b=>b.disabled=true);
  try{
   const fd=new FormData();
   fd.set('csrf',document.querySelector('input[name=csrf]').value);
   fd.set('action',remove?'removePhoto':'savePhoto');
   if(!remove){
    const crop=await new Promise(resolve=>canvas.toBlob(resolve,'image/jpeg',.9));
    if(!crop)throw Error('Cannot prepare photo.');
    fd.set('portrait',crop,'portrait.jpg');
   }
   const r=await fetch('index.php',{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest'},body:fd});
   const data=await r.json();
   if(!r.ok)throw Error(data.error||'Save failed. Please retry.');
   location.reload();
  }catch(e){
   el(remove?'photoError':'cropError').textContent=e.message;
   busy=false;buttons.forEach(b=>b.disabled=false);
  }
 }
 el('savePhoto').onclick=()=>send();
 if(el('removePhoto'))el('removePhoto').onclick=()=>{if(confirm('Remove your current photo?'))send(true)};
 if(location.hash==='#portrait')el('portrait').scrollIntoView({block:'center'});
})();
