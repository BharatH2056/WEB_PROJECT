$(function(){
 $('#help').click(()=>document.querySelector('#accessHelp').showModal());
 $('#accessHelp .close').click(()=>document.querySelector('#accessHelp').close());
 const account=$('#accountMenu');
 $('#account').click(()=>account.prop('hidden',!account.prop('hidden')));
 $(document).on('click',e=>{if(!$(e.target).closest('#account,#accountMenu').length)account.prop('hidden',true)}).keydown(e=>{if(e.key==='Escape')account.prop('hidden',true)});
 $('#edit').click(()=>{$('#profileForm').prop('open',true)[0].scrollIntoView()});
 $('[href="#security"]').click(()=>$('#security').prop('open',true));
 $('#searchInbox').on('input',function(){
  const term=this.value.toLowerCase();
  $('.inbox .feed').each(function(){$(this).toggle(this.textContent.toLowerCase().includes(term))});
  $('#emptyInbox').toggle(!$('.inbox .feed:visible').length);
 }).trigger('input');
 const choice=new URLSearchParams(location.search).get('decision');
 if(['Approved','Rejected'].includes(choice))$('[name=decision]').val(choice);
 function dot(){$('#unread').prop('hidden',!Number($('#unread').text()))}
 dot();
 const remember=$('#remember');
 if(remember.length){
  const remembered=localStorage.getItem('cc-remembered');
  if(remembered){remember.prop('checked',true);$('[name=email]').val(remembered)}
  remember.change(function(){if(!this.checked)localStorage.removeItem('cc-remembered')});
 }
 const dark=localStorage.getItem('campus-theme')==='dark';
 $('body').toggleClass('dark',dark);
 $('#dark').prop('checked',dark).change(function(){
   $('body').toggleClass('dark',this.checked);
   localStorage.setItem('campus-theme',this.checked?'dark':'light');
 });
 $('#menu,#shade').click(()=> $('body').toggleClass('toggle'));
 $(document).keydown(e=>{if(e.key==='Escape')$('body').removeClass('toggle')});
 $('#print').click(()=>window.print());
 $('.reveal').change(function(){$('[name=password],[name=confirm]').attr('type',this.checked?'text':'password')});
 $('#toast').delay(3600).fadeOut();
 $('button[type=reset]').click(function(){$(this).closest('details').prop('open',false)});
 const wizard=$('.wizard'), stages=wizard.find('fieldset');
 let step=0;
 function display(){
  stages.hide().eq(step).show();
  $('#stepTitle').text(stages.eq(step).find('legend').text());
  $('#step').text('Admission application  /  Step '+(step+1)+' of 5');
  $('#steps').empty().css('--done',step*25+'%');
  ['Personal','Contact','Academic','Course','Review'].forEach((label,i)=>{
   $('<button type="button">').append($('<i>').text(i<step?'✓':i+1),label).toggleClass('done',i<=step).prop('disabled',i>step).click(()=>{step=i;display()}).appendTo('#steps')
  });
  wizard.find('progress').val(step+1);
  $('#back').toggle(step>0);$('#next').toggle(step<4);$('#submit').toggle(step===4);
  if(step===4){
   $('#review').empty();
   stages.slice(0,4).each(function(j){
    const values=$(this).find('input,select').map(function(){return this.tagName==='SELECT'?this.selectedOptions[0].text:this.value}).get();
    const dt=$('<dt>').append($('<strong>').text(j===3?'Course & mode':$(this).find('legend').text()),$('<small>').text(values.join(' · ')));
    const edit=$('<button type="button" class="reviewEdit plain">Edit →</button>').click(()=>{step=j;display()});
    $('#review').append(dt,$('<dd>').append(edit));
   });
  }
 }
 function advance(){
  if(step===3&&(!$('[name=course]').val()||!$('[name=mode]').val())){
   $('.choices .error').remove();
   $('.choices').append('<p role="alert" class="error">Choose an available course and mode of study.</p>');return
  }
  for(const el of stages.eq(step).find('input,select'))if(!el.reportValidity())return;
  if(step<4){step++;display()}
 }
 if(wizard.length){
  const key='cc-draft-'+$('.content').data('account');
  function save(){
   const values={};
   wizard.find('input:not([type=hidden]):not([readonly]),select').each(function(){values[this.name]=this.value});
   sessionStorage.setItem(key,JSON.stringify(values));
  }
  try{
   const stored=JSON.parse(sessionStorage.getItem(key)||'{}');
   wizard.find('input:not([type=hidden]):not([readonly]),select').each(function(){
    if(Object.hasOwn(stored,this.name))this.value=stored[this.name];
   });
  }catch{}
  wizard.on('change input',save);
  $('#discard').click(()=>{sessionStorage.removeItem(key);wizard[0].reset();wizard.find('select').trigger('change');step=0;display();$('[name=grading]').trigger('change');sessionStorage.removeItem(key)});
  const course=$('select[name=course]');
  const options=$('<div class="courseList">').prependTo(course.closest('fieldset'));
  course.find('option[value!=""]').each(function(){
   const id=this.value,parts=this.textContent.split(' · ');
   $('<button type="button">').attr('data-id',id).text(parts[0]).append($('<small>').text(parts[1])).click(()=>course.val(id).trigger('change')).appendTo(options);
  });
  const courseField=course.closest('fieldset').addClass('choices');
  const study=$('select[name=mode]');
  const radio=$('<div class="modeList"><strong>Mode of study</strong></div>').appendTo(courseField);
  study.find('option').each(function(){
   if(this.value)$('<button type="button">').text(this.textContent).attr('data-mode-choice',this.value).click(()=>study.val(this.value).trigger('change')).appendTo(radio);
  });
  study.change(function(){radio.find('button').each(function(){$(this).attr('aria-pressed',this.dataset.modeChoice===study.val())})}).triggerHandler('change');
  course.change(function(){options.children().each(function(){$(this).attr('aria-pressed',this.dataset.id===course.val())})}).triggerHandler('change');
  display();wizard.attr('novalidate','novalidate');
  $('#next').click(advance);$('#back').click(()=>{step--;display()});
  $('[name=grading]').change(function(){$('[name=score]').attr('max',this.value==='CGPA'?10:100)}).triggerHandler('change');
 }
 $('[name=starts],[name=ends]').on('input',function(){
  const start=$('[name=starts]').val(),end=$('[name=ends]').val();
  $('[name=ends]').attr('min',start);
  const days=(Date.parse(end)-Date.parse(start))/86400000+1;
  $('output').text(!start||!end?'':days>0?days+' day(s)':'Check the end date');
 });
 $('[name=amount]').on('input',function(){
   $('.quick button').each(function(){const input=$('[name=amount]')[0];$(this).toggleClass('chosen',Number(input.value)===Math.ceil(Math.round(Number(input.max)*100)/Number(this.dataset.part))/100)});
   const balance=(Math.round(Number(this.max)*100)-Math.round(Number(this.value)*100))/100;
   $('output').text(this.checkValidity()?'Remaining after payment: ₹'+balance.toFixed(2):'Check the payment amount');
 });
 $('form').on('reset',()=>setTimeout(()=>{$('[name=starts]').trigger('input');$('textarea').trigger('input')},0));
 const body=$('body');
 const toggleDark=()=>{const value=!body.hasClass('dark');body.toggleClass('dark',value);$('#dark').prop('checked',value);localStorage.setItem('campus-theme',value?'dark':'light')};
 $('#theme').click(toggleDark);
 $('[data-mode]').click(function(){if((this.dataset.mode==='dark')!==body.hasClass('dark'))toggleDark()});
 $('#menu,#shade').click(()=>$('#menu').attr('aria-expanded',body.hasClass('toggle')));
 $('a.studentLink, [data-page=Status] td a').on('click',async function(ev){
   if(ev.ctrlKey||ev.metaKey||ev.shiftKey||this.href.includes('RCP-'))return;
   ev.preventDefault();
   const href=this.href;
   try{
    const result=await fetch(href);
    const page=new DOMParser().parseFromString(await result.text(),'text/html');
    const content=page.querySelector('.paper')||page.querySelector('main dl');
    if(!content)throw Error();
    const target=document.querySelector('#preview');
    const section=target.querySelector('section');
    const title=document.createElement('h2');title.textContent=page.querySelector('.content h1')?.textContent||'Student detail';
    const a=document.createElement('a');a.href=href;a.textContent='View full record →';
    section.replaceChildren(title,content,a);target.showModal();
   }catch{location.assign(href)}
 });
 const jump=document.querySelector('#jump');
 if(jump){
  const options=$('aside nav a,main a.link').get();
  const search=()=>{const el=$('#matches').empty(),v=$('#jump input').val().toLowerCase();
   for(const a of options){
    const name=a.getAttribute('aria-label')||a.textContent;
    if(name.toLowerCase().includes(v))$('<a>').attr('href',a.getAttribute('href')).text(name).appendTo(el);
   }
   if(!el.children().length)el.text('No match on this page.');
  };
  $('#finder').click(()=>{jump.showModal();$('#jump input').val('').trigger('focus');search()});
  $('#jump input').on('input',search).keydown(e=>{if(e.key==='Enter')$('#matches a')[0]?.click()});
  $(document).keydown(e=>{if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){e.preventDefault();$('#finder').click()}});
  $('dialog .close').click(function(){this.closest('dialog').close()});
  setInterval(()=>{
   if(document.hidden)return;
   $.getJSON('?pulse=1').done(data=>{
    if(+data.unread>+$('#unread').text())$('#toast').stop(true,true).text('New update. Open your inbox.').show().delay(4000).fadeOut();
    $('#unread').text(data.unread);dot();
   });
  },20000);
 }
 function ask(f,question){
  const dialog=document.querySelector('#confirm');
  $('#confirm p').text(question);
  $('#yes').off('click').one('click',()=>{dialog.close();f.data('confirmed',true).trigger('submit')});
  dialog.showModal();
 }
 $('.quick button').click(function(){const amount=$('[name=amount]');$('.quick button').removeClass('chosen');$(this).addClass('chosen');amount.val((Math.ceil(Math.round(Number(amount.attr('max'))*100)/Number(this.dataset.part))/100).toFixed(2)).trigger('input')});
 const cal=$('#calendar');
 if(cal.length){
  const from=$('[name=starts]'),to=$('[name=ends]');
  const fmt=d=>[d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-');
  let month=new Date();month.setDate(1);
  function paint(){
   const y=month.getFullYear(),m=month.getMonth(),days=$('<div class="days">');
   const buttons=$('<div class="sectionTitle">');
   function move(by){return $('<button type="button" class="secondary">').text(by<0?'←':'→').attr('aria-label',by<0?'Previous month':'Next month').click(()=>{month.setMonth(m+by);paint()})}
   buttons.append(move(-1),$('<h3>').text(month.toLocaleDateString('en-IN',{month:'long',year:'numeric'})),move(1));
   cal.empty().append(buttons,days);
   for(const day of ['Mo','Tu','We','Th','Fr','Sa','Su'])days.append($('<small>').text(day));
   for(let i=0;i<(month.getDay()+6)%7;i++)days.append('<span></span>');
   for(let i=1;i<=new Date(y,m+1,0).getDate();i++){
    const v=fmt(new Date(y,m,i));
    $('<button type="button">').text(i).attr('aria-label',v).toggleClass('today',v===fmt(new Date())).toggleClass('between',v>from.val()&&v<to.val()).toggleClass('endpoint',[from.val(),to.val()].includes(v)).click(()=>{
      if(!from.val()||to.val()||v<from.val()){to.val('');from.val(v).trigger('input')}
      else to.val(v).trigger('input');
    }).appendTo(days);
   }
  }
  from.add(to).on('input',function(){if(this.value){month=new Date(this.value+'T12:00:00');month.setDate(1)}paint()});
  paint();
  $('textarea').after('<small id="chars">0 / 500</small>').on('input',function(){$('#chars').text(this.value.length+' / 500')});
 }
 $('form').submit(function(e){
  e.preventDefault();
  const f=$(this),a=f.find('[name=action]').val();
  if(a==='apply'&&step<4){advance();return}
  if(f.data('busy'))return;
  if(!f.data('confirmed')){
   if(a==='pay')return ask(f,'Record a simulated payment of ₹'+f.find('[name=amount]').val()+' by '+f.find('select').val()+'? No money moves.');
   if(a==='review')return ask(f,'Change the decision to '+f.find('select').val()+'? This is a final decision.');
   if(a==='course')return ask(f,'Save these course settings? Existing fee accounts will stay unchanged.');
  }
  f.removeData('confirmed');
  f.find('.error').remove();f.data('busy',true).find('button').prop('disabled',true);
  $.ajax({url:'index.php',method:'POST',data:f.serialize(),dataType:'json',timeout:20000})
   .done(r=>{
    if(a==='login'&&remember.is(':checked'))localStorage.setItem('cc-remembered',f.find('[name=email]').val());
    if(['apply','logout'].includes(a))sessionStorage.removeItem('cc-draft-'+$('.content').data('account'));
    location.assign(r.url);
   })
   .fail(xhr=>{
    f.data('busy',false).find('button').prop('disabled',false);
    $('<p class="error" role="alert" tabindex="-1">').text(xhr.responseJSON?.error||'Connection interrupted. Check your history before retrying.').appendTo(f).trigger('focus');
   });
 });
 $('.records').each(function(){
  const box=$(this), list=box.find('tbody tr').get(),filter=box.find('select'),bar=box.find('.pager');
  let page=0,order=1;
  for(const state of new Set(box.find('.badge').map((i,x)=>x.innerText).get()))filter.append(new Option(state,state));
  if(!box.find('.badge').length)filter.hide();
  const preset=new URLSearchParams(location.search).get('filter');if(['Pending','Approved'].includes(preset))filter.val(preset);
  const download=$('<button type="button">Export CSV</button>').appendTo(box.find('.tools'));
  let filtered=[];
  download.click(()=>{
   const csv=[box.find('thead tr')[0],...filtered].map(r=>Array.from(r.cells,c=>{
    let v=c.textContent.replace(/[↕→]/g,'').trim();
    if(/^[=+@-]/.test(v))v="'"+v;
    return '"'+v.replace(/"/g,'""')+'"';
   }).join(',')).join('\r\n');
   const a=document.createElement('a');a.href=URL.createObjectURL(new Blob(['\ufeff',csv],{type:'text/csv;charset=utf-8'}));
   a.download='CampusCore-'+$('.content').data('page')+'.csv';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),2000);
  });
  function update(){
   const term=(box.find('input').val()||'').toLowerCase();
   const rows=list.filter(x=>x.textContent.toLowerCase().includes(term)&&(!filter.val()||$(x).find('.badge').text()===filter.val()));
   filtered=rows;$(list).hide();$(rows.slice(page*8,page*8+8)).show();
   bar.empty().text(rows.length+' result(s)');
   if(rows.length>8){
    for(const n of [-1,1])bar.append($('<button type="button" class="secondary">').text(n<0?'Previous':'Next').prop('disabled',page+n<0||(page+n)*8>=rows.length).click(()=>{page+=n;update()}));
   }
  }
  box.find('input,select').on('input change',()=>{page=0;update()});
  box.find('.sort').click(function(){
   const i=+this.dataset.col;
   const compare=(a,b)=>{
    if(a.startsWith('₹')&&b.startsWith('₹'))return Number(a.slice(1).replaceAll(',',''))-Number(b.slice(1).replaceAll(',',''));
    if(/^\d{1,2} [A-Z][a-z]{2} \d{4},/.test(a)){
     const date=v=>Date.parse(v.replace(',', '').replace(/([ap])m$/i,'$1m'));
     if(Number.isFinite(date(a)-date(b)))return date(a)-date(b);
    }
    return a.localeCompare(b,'en',{numeric:true});
   };
   list.sort((a,b)=>order*compare(a.cells[i].textContent,b.cells[i].textContent));
   box.find('tbody').append(list);order*=-1;page=0;update();
  });update();
 });
});
