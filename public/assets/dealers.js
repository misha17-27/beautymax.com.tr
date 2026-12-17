(function(){
 'use strict';
 const root=document.querySelector('.bd-network');if(!root)return;
 const lang=(document.documentElement.lang||'tr').split('-')[0];
 const buttons=[...root.querySelectorAll('[data-region]')];
 const countries=[...root.querySelectorAll('[data-map-region]')];
 const title=root.querySelector('[data-region-title]');
 const contact=root.querySelector('[data-region-contact]');
 const baseMessage=new URL(contact.href).searchParams.get('text')||'';
 function select(code){
  const button=buttons.find(b=>b.dataset.region===code);if(!button)return;
  buttons.forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
  countries.forEach(p=>{const selected=p.dataset.mapRegion===code;p.classList.toggle('is-selected',selected);p.setAttribute('aria-pressed',String(selected));});
  const name=button.querySelector('span').textContent;title.textContent=name;
  const url=new URL(contact.href);url.searchParams.set('text',baseMessage+' '+name);contact.href=url.href;
 }
 buttons.forEach(b=>b.addEventListener('click',()=>select(b.dataset.region)));
 countries.forEach(p=>{p.addEventListener('click',()=>select(p.dataset.mapRegion));p.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();select(p.dataset.mapRegion);}});});
 select(({tr:'TR',az:'AZ',ru:'RU'})[lang]||'OTHER');
})();
