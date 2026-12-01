/* Local-only Deffe Project Brief. No network, cookies or browser storage. */
(() => {
'use strict';
function init() {
 document.querySelectorAll('.deffe_project_brief-tool').forEach(root=>{
  if(root.dataset.ready)return;root.dataset.ready='true';
  const form=root.querySelector('form'), output=root.querySelector('[data-result]'), error=root.querySelector('[data-error]'),status=root.querySelector('[data-status]'),download=root.querySelector('[data-action="download"]'),t=JSON.parse(root.dataset.messages);
  const field=k=>form.querySelector('[data-field="'+k+'"]');
  const number=k=>{const n=Number(field(k).value);if(field(k).value.trim()===''||!Number.isFinite(n))throw new Error(t.invalid);return n;};
  let result='';
  function fit(){if(output.hidden)return;output.style.height='auto';output.style.height=Math.min(output.scrollHeight,window.innerHeight*0.65)+'px';}
  window.addEventListener('resize',fit);
  function clear(){result='';download.disabled=true;output.hidden=true;output.value='';error.textContent='';status.textContent=t.empty;}
  form.addEventListener('input',clear);
  form.addEventListener('submit',event=>{event.preventDefault();clear();try{let lines;
const value=k=>field(k).value.trim();if(!value('project'))throw new Error(t.invalid);
 const clean=s=>s.replace(/[\r\n]+/g,' ').replace(/([\\`*_{}\[\]()#+.!<>|~-])/g,'\\$1');
 const section=(title,text,list=false)=>['## '+title,'',text?(list?text.split(/\r?\n/).filter(s=>s.trim()).map(s=>'- '+clean(s.trim())).join('\n'):clean(text)):t.open,''];
 lines=['# '+clean(value('project')),'',...section(t.audience,value('audience')),...section(t.goals,value('goals'),true),...section(t.deliverables,value('deliverables'),true),...section(t.constraints,value('constraints')),...section(t.acceptance,value('success')),...section(t.risks,''),...section(t.owners,''),...section(t.review,'')];
   result=lines.join('\n');output.value=result;output.hidden=false;fit();download.disabled=false;status.textContent=t.ready;
  }catch(e){error.textContent=e.message||t.invalid;}});
  download.addEventListener('click',()=>{if(!result)return;const blob=new Blob([result+'\n'],{type:'text/plain;charset=utf-8'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='deffe-project-brief.md';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 });
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
