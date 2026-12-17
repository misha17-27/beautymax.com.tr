'use strict';
/* Supply request form: saves the request for the admin panel, then offers e-mail / WhatsApp. */
const form = document.getElementById('bm-order-form');
if(form){
 const BM=window.BM||{};
 const out=document.getElementById('bm-order-result');
 const draft=document.getElementById('bm-order-text');
 const mail=document.getElementById('bm-order-mail');
 const whatsapp=document.getElementById('bm-order-whatsapp');
 const copy=document.getElementById('bm-order-copy');
 const known=BM.products||[];
 const preset=new URLSearchParams(window.location.search).get('urun');
 if(preset&&known.includes(preset)) form.elements.product.value=preset;
 form.addEventListener('submit',e=>{
  e.preventDefault(); if(!form.reportValidity())return;
  const data=new FormData(form);
  const get=k=>String(data.get(k)||'').trim();
  if(form.querySelector('.cf-turnstile')&&!get('cf-turnstile-response')){alert('Zəhmət olmasa, robot olmadığınızı təsdiqləyin.');return}
  const text=['Salam, BeautyMax məhsulları üçün təchizat / məlumat sorğum var.','','Məhsul: '+get('product'),'Miqdar: '+get('quantity'),'Sorğu növü: '+get('type'),'Şirkət/Klinika: '+get('company'),'Əlaqədar şəxs: '+get('name'),'Telefon: '+get('phone'),'E-poçt: '+get('email'),'Şəhər: '+get('city'),'Qeyd: '+(get('note')||'-'),'','Məhsulun mövcudluğu, təchizat şərtləri və qiymət barədə geri dönüş xahiş edirəm.'].join('\n');
  draft.value=text;
  mail.href='mailto:'+(BM.email||'')+'?subject='+encodeURIComponent('BeautyMax məhsul təchizatı sorğusu')+'&body='+encodeURIComponent(text);
  if(whatsapp)whatsapp.href='https://wa.me/'+(BM.wa||'')+'?text='+encodeURIComponent(text);
  fetch('/api/request',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify({
   type:'supply',product:get('product'),quantity:get('quantity'),type_label:get('type'),company:get('company'),
   name:get('name'),phone:get('phone'),email:get('email'),city:get('city'),note:get('note'),website:get('website'),
   'cf-turnstile-response':get('cf-turnstile-response')
  })}).catch(()=>{}).finally(()=>{if(window.turnstile)window.turnstile.reset()});
  out.hidden=false;out.scrollIntoView({behavior:'smooth',block:'center'});
 });
 form.addEventListener('input',()=>{out.hidden=true});
 copy.addEventListener('click',async()=>{
  try{await navigator.clipboard.writeText(draft.value);copy.textContent='Kopyalandı'}catch{draft.focus();draft.select();copy.textContent='Mətn seçildi: Ctrl+C'}
 });
}
