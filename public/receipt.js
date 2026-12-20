// Local-only PDF export. Render text with the browser's font fallback, including INR.
function buildDocument(){
 const ref=document.querySelector('#download').dataset.ref;
 const canvas=document.createElement('canvas');
 canvas.width=1240;canvas.height=1754;
 const g=canvas.getContext('2d');
 const pages=[];
 let y;
 function start(){
  g.fillStyle='#fff';g.fillRect(0,0,1240,1754);
  g.fillStyle='#0638eb';g.fillRect(0,0,1240,22);g.font='bold 40px Arial';g.fillText('CampusCore',80,102);
  g.font='24px Arial';g.fillText(ref,810,102);
  g.fillStyle='#080f2d';g.font='bold 52px Georgia';g.fillText(document.querySelector('.content h1').textContent,80,195);y=250;
 }
 function finish(){
  g.fillStyle='#505877';g.font='24px Arial';g.fillText('CampusCore    /    '+ref+'    /    '+(pages.length+1),80,1688);
  pages.push(atob(canvas.toDataURL('image/jpeg',0.96).split(',')[1]));
 }
 start();
 for(const dt of document.querySelectorAll('.paper dt')){
  let line='',lines=[];g.font='28px Arial';
  for(const c of dt.nextElementSibling.textContent){
   if(g.measureText(line+c).width>705||c==='\n'){lines.push(line);line=''}
   if(c!=='\n')line+=c;
  }
  lines.push(line);
  for(let i=0;i<lines.length;i++){
   if(y>1590){finish();start()}
   if(!i){g.fillStyle='#515772';g.font='26px Arial';g.fillText(dt.textContent,80,y,320)}
   g.fillStyle='#080f2d';g.font='28px Arial';g.fillText(lines[i],440,y);y+=36;
  }
  g.fillStyle='#dce0ea';g.fillRect(80,y-15,1080,1);y+=22;
 }
 finish();
 const objs=['','<< /Type /Catalog /Pages 2 0 R >>',''];
 pages.forEach((jpg,i)=>{
  const id=3+i*3,draw='q 595 0 0 842 0 0 cm /Art Do Q';
  objs.push('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /XObject << /Art '+(id+1)+' 0 R >> >> /Contents '+(id+2)+' 0 R >>',
  '<< /Type /XObject /Subtype /Image /Width 1240 /Height 1754 /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '+jpg.length+' >>\nstream\n'+jpg+'\nendstream',
  '<< /Length '+draw.length+' >>\nstream\n'+draw+'\nendstream');
 });
 objs[2]='<< /Type /Pages /Count '+pages.length+' /Kids ['+pages.map((_,i)=>(3+i*3)+' 0 R').join(' ')+'] >>';
 let data='%PDF-1.4\n',xref='xref\n0 '+objs.length+'\n0000000000 65535 f \n';
 for(let i=1;i<objs.length;i++){xref+=String(data.length).padStart(10,'0')+' 00000 n \n';data+=i+' 0 obj\n'+objs[i]+'\nendobj\n'}
 data+=xref+'trailer\n<< /Size '+objs.length+' /Root 1 0 R >>\nstartxref\n'+data.length+'\n%%EOF';
 return new File([Uint8Array.from(data,c=>c.charCodeAt(0))],ref+'.pdf',{type:'application/pdf'});
}
function saveDocument(file){
 const a=document.createElement('a');a.href=URL.createObjectURL(file);a.download=file.name;a.click();setTimeout(()=>URL.revokeObjectURL(a.href),30000);
}
document.querySelector('#download').onclick=()=>saveDocument(buildDocument());
document.querySelector('#share').onclick=async()=>{
 const file=buildDocument();
 if(navigator.canShare?.({files:[file]})){
  try{await navigator.share({files:[file]});return}catch(e){if(e.name==='AbortError')return}
 }
 if(confirm('Sharing is unavailable in this browser. Download the PDF to share it yourself?'))saveDocument(file);
};
