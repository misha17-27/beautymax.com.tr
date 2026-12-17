'use strict';
/* Supply request form: saves the request for the admin panel, then offers e-mail / WhatsApp. */
const form = document.getElementById('bm-order-form');
if(form){
 const BM=window.BM||{};
 const lang=(document.documentElement.lang||'az').slice(0,2);
 const T={
  az:{captcha:'Zəhmət olmasa, robot olmadığınızı təsdiqləyin.',intro:'Salam, BeautyMax məhsulları üçün təchizat / məlumat sorğum var.',product:'Məhsul',quantity:'Miqdar',type:'Sorğu növü',company:'Şirkət/Klinika',name:'Əlaqədar şəxs',phone:'Telefon',email:'E-poçt',city:'Şəhər',note:'Qeyd',outro:'Məhsulun mövcudluğu, təchizat şərtləri və qiymət barədə geri dönüş xahiş edirəm.',subject:'BeautyMax məhsul təchizatı sorğusu',copied:'Kopyalandı',selected:'Mətn seçildi: Ctrl+C'},
  ru:{captcha:'Пожалуйста, подтвердите, что вы не робот.',intro:'Здравствуйте, у меня запрос на поставку / информацию о продукции BeautyMax.',product:'Продукт',quantity:'Количество',type:'Тип запроса',company:'Компания/клиника',name:'Контактное лицо',phone:'Телефон',email:'E-mail',city:'Город',note:'Комментарий',outro:'Прошу сообщить о наличии, условиях поставки и цене.',subject:'Запрос на поставку продукции BeautyMax',copied:'Скопировано',selected:'Текст выделен: Ctrl+C'},
  en:{captcha:'Please confirm that you are not a robot.',intro:'Hello, I have a supply / information request for BeautyMax products.',product:'Product',quantity:'Quantity',type:'Request type',company:'Company/clinic',name:'Contact person',phone:'Phone',email:'E-mail',city:'City',note:'Note',outro:'Please get back to me about availability, supply terms and pricing.',subject:'BeautyMax product supply request',copied:'Copied',selected:'Text selected: Ctrl+C'}
 }[lang]||null;
 const L=T||{};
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
  if(form.querySelector('.cf-turnstile')&&!get('cf-turnstile-response')){alert(L.captcha);return}
  const text=[L.intro,'',L.product+': '+get('product'),L.quantity+': '+get('quantity'),L.type+': '+get('type'),L.company+': '+get('company'),L.name+': '+get('name'),L.phone+': '+get('phone'),L.email+': '+get('email'),L.city+': '+get('city'),L.note+': '+(get('note')||'-'),'',L.outro].join('\n');
  draft.value=text;
  mail.href='mailto:'+(BM.email||'')+'?subject='+encodeURIComponent(L.subject)+'&body='+encodeURIComponent(text);
  if(whatsapp)whatsapp.href='https://wa.me/'+(BM.wa||'')+'?text='+encodeURIComponent(text);
  fetch('/api/request',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify({
   type:'supply',lang:lang,product:get('product'),quantity:get('quantity'),type_label:get('type'),company:get('company'),
   name:get('name'),phone:get('phone'),email:get('email'),city:get('city'),note:get('note'),website:get('website'),
   'cf-turnstile-response':get('cf-turnstile-response')
  })}).catch(()=>{}).finally(()=>{if(window.turnstile)window.turnstile.reset()});
  out.hidden=false;out.scrollIntoView({behavior:'smooth',block:'center'});
 });
 form.addEventListener('input',()=>{out.hidden=true});
 copy.addEventListener('click',async()=>{
  try{await navigator.clipboard.writeText(draft.value);copy.textContent=L.copied}catch{draft.focus();draft.select();copy.textContent=L.selected}
 });
}
