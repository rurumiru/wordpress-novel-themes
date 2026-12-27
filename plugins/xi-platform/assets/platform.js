(() => {
 'use strict';
 const one=(s,root=document)=>root.querySelector(s);
 const nav=one('#xp-library-nav');
 if(nav)one('.xv-platform-library')?.prepend(nav.content);
 for(const form of document.querySelectorAll('.xip form[data-ask]')){
  form.addEventListener('submit',e=>{if(form.dataset.ask && !confirm(form.dataset.ask))e.preventDefault()});
 }
 const security=one('#security');
 if(security){
  const show=()=>{if(location.hash==='#security')security.open=true};
  addEventListener('hashchange',show);show();
  one('a[href="#security"]')?.addEventListener('click',()=>security.open=true);
 }
 const tools=one('.xp-tools');
 const area=one('.xp-edit [data-manuscript]');
 if(!tools||!area)return;
 const wrap=one('.xp-edit .xv-form-main');
 const form=area.closest('form');
 const field=document.getElementById(area.dataset.manuscript);
 const title=one('[name=title]',form);
 const number=one('[name=number]',form);
 const summary=one('[name=summary]',form);
 const storageKey=['xip',location.pathname,tools.dataset.owner,field.id,tools.dataset.work,tools.dataset.item].join(':');
 const state=one('[data-copy-state]',tools);
 const prompt=one('[data-copy-prompt]',tools);
 const focus=one('[data-focus]',tools);
 const options=one('[data-publish-options]',tools);
 const input=one('[data-file-input]',tools);
 const editor=()=>{
  const ed=window.tinymce?.get(field.id);
  return ed?.initialized && !ed.isHidden()?ed:null;
 };
 const content=()=>editor()?.getContent() ?? field.value;
 const values=()=>({body:content(),title:title.value,number:number?.value,summary:summary?.value});
 const preview=one('[data-proof]',area);
 const toText=html=>{
  const doc=document.createElement('template');doc.innerHTML=html;
  for(const node of doc.content.querySelectorAll('p,br,li,blockquote,h1,h2,h3,h4'))node.after('\n');
  return doc.content.textContent.trim();
 };
 wrap.insertBefore(tools,area.parentElement);
 const history=one('.xp-history');if(history)wrap.append(history);
 function normal(){
  if(preview.getAttribute('aria-pressed')==='true')preview.click();
 }
 function replace(html){
  normal();const ed=editor();
  if(ed){ed.undoManager.transact(()=>ed.setContent(html));ed.save()}
  else field.value=html;
  field.dispatchEvent(new Event('input',{bubbles:true}));
 }
 let backup=null,timer,changed=false;
 const pending='xip-submit:'+tools.dataset.owner;
 try{
  const result=new URLSearchParams(location.search);
  const recent=JSON.parse(sessionStorage.getItem(pending)||'null');
  if(recent && result.get('xv_done')==='saved' && recent.field===field.id && Date.now()-recent.time<60000 && performance.getEntriesByType('navigation')[0]?.type==='navigate'){
   sessionStorage.removeItem(recent.key);
  }
  sessionStorage.removeItem(pending);
  backup=JSON.parse(sessionStorage.getItem(storageKey)||'null');
  if(backup && typeof backup.body==='string')prompt.hidden=false;
 }catch{state.textContent=tools.dataset.missing}
 function persist(){
  if(!changed||!prompt.hidden)return;
  try{
   sessionStorage.setItem(storageKey,JSON.stringify(values()));
   state.textContent=tools.dataset.saved+' · '+new Date().toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
  }catch{state.textContent=tools.dataset.missing}
 }
 function change(){changed=true;clearTimeout(timer);timer=setTimeout(persist,650)}
 form.addEventListener('input',change);
 addEventListener('pagehide',persist);
 form.addEventListener('submit',()=>{
  clearTimeout(timer);persist();changed=false;
  try{sessionStorage.setItem(pending,JSON.stringify({key:storageKey,field:field.id,time:Date.now()}))}catch{}
 });
 one('[data-restore]',tools).onclick=()=>{
  if(!backup)return;
  prompt.hidden=true;
  title.value=backup.title||'';
  if(number)number.value=backup.number||'';
  if(summary)summary.value=backup.summary||'';
  replace(backup.body);
 };
 one('[data-discard]',tools).onclick=()=>{
  prompt.hidden=true;backup=null;
  try{sessionStorage.removeItem(storageKey)}catch{}
  persist();
 };
 document.querySelectorAll('[data-revision]').forEach(btn=>btn.onclick=()=>{
  replace(one('textarea',btn.parentElement).value);area.scrollIntoView({block:'center'});
 });
 function toggle(){
  const on=document.body.classList.toggle('xip-focus');
  focus.setAttribute('aria-pressed',String(on));
  one('span',focus).hidden=on;
  focus.lastElementChild.hidden=!on;
  options.hidden=!on;
  requestAnimationFrame(()=>{editor()?.fire('ResizeEditor');focus.focus({preventScroll:true})});
 }
 focus.onclick=toggle;
 options.onclick=()=>{
  toggle();
  requestAnimationFrame(()=>{
   const submit=one('button[type=submit]',form);
   submit?.scrollIntoView({block:'center'});
   submit?.focus({preventScroll:true});
  });
 };
 document.addEventListener('keydown',e=>{if(e.key==='Escape' && document.body.classList.contains('xip-focus'))toggle()});
 // Style the iframe document separately so the manuscript stays portable.
 const attached=new WeakSet();
 function syncEditor(){
  const ed=window.tinymce?.get(field.id);
  if(!ed?.initialized)return;
  if(!attached.has(ed)){
   ed.on('keydown',e=>{if(e.keyCode===27&&document.body.classList.contains('xip-focus'))toggle()});
   ed.on('input change undo redo',change);
   attached.add(ed);
  }
  const doc=ed.getDoc();
  if(!doc?.head)return;
  const style=doc.getElementById('xip-night');
  if(document.documentElement.dataset.theme!=='dark'){style?.remove();return}
  if(style)return;
  const colors=doc.createElement('style');
  colors.id='xip-night';
  colors.textContent='html,body#tinymce{color-scheme:dark;background:#161726!important;color:#ebeafa!important;caret-color:#c5afff}body#tinymce :is(h1,h2,h3,h4,h5,h6,blockquote){color:#faf8ff}body#tinymce a{color:#beaaff}::selection{background:#654ec0;color:white}';
  doc.head.append(colors);
 }
 if(window.jQuery)window.jQuery(document).on('tinymce-editor-init',syncEditor);
 new MutationObserver(syncEditor).observe(document.documentElement,{attributes:true,attributeFilter:['data-theme']});
 addEventListener('load',syncEditor);
 syncEditor();
 one('[data-file]',tools).onclick=()=>input.click();
 input.onchange=async()=>{
  const f=input.files[0];if(!f)return;
  input.value='';normal();
  const data=await f.text();
  const ed=editor();
  if(ed){
   const safe=data.split(/\r?\n/).map(s=>{const el=document.createElement('p');el.textContent=s;return el.outerHTML}).join('');
   ed.insertContent(safe);ed.save()
  }else field.setRangeText(data.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;'),field.selectionStart,field.selectionEnd,'end');
  field.dispatchEvent(new Event('input',{bubbles:true}));
 };
 one('[data-export]',tools).onclick=()=>{
  const link=document.createElement('a');
  link.href=URL.createObjectURL(new Blob([toText(content())],{type:'text/plain;charset=utf-8'}));
  link.download=(title.value.trim()||'chapter')+'.txt';
  link.click();setTimeout(()=>URL.revokeObjectURL(link.href),3000);
 };
 const status=one('[data-xv-status]',form);
 const when=one('[name=publish_at]',form);
 if(status&&when){
  const sync=()=>{when.required=status.value==='future'};
  status.addEventListener('change',sync);sync();
 }
})();
