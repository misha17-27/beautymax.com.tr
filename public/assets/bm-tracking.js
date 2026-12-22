/* BeautyMax privacy-first measurement. GTM container ID comes from the admin settings (window.BM.gtm). */
(function(){
"use strict";
var GTM=(window.BM&&window.BM.gtm)||"",KEY="beautymax.cookieConsent.v1";
var lang=(document.documentElement.lang||"tr").toLowerCase().split("-")[0];
var words={
tr:["Gizlilik tercihleri","Analitik ve reklam teknolojilerini yalnızca izninizle kullanıyoruz. Tercihinizi sayfanın altından değiştirebilirsiniz.","Tümünü kabul et","Yalnızca analitik","Reddet","Çerez tercihleri","Çerez Politikası"],
en:["Privacy preferences","We use analytics and advertising technologies only with your consent. You can change your choice in the footer.","Accept all","Analytics only","Reject","Cookie settings","Cookie Policy"],
az:["Məxfilik seçimləri","Analitika və reklam texnologiyalarından yalnız razılığınızla istifadə edirik. Seçiminizi səhifənin altından dəyişə bilərsiniz.","Hamısını qəbul et","Yalnız analitika","Rədd et","Kuki seçimləri","Kuki Siyasəti"],
de:["Datenschutzeinstellungen","Analyse- und Werbetechnologien nutzen wir nur mit Ihrer Einwilligung. Ihre Auswahl können Sie in der Fußzeile ändern.","Alle akzeptieren","Nur Analyse","Ablehnen","Cookie-Einstellungen","Cookie-Richtlinie"],
ru:["Настройки конфиденциальности","Аналитические и рекламные технологии используются только с вашего согласия. Изменить выбор можно внизу страницы.","Принять все","Только аналитика","Отклонить","Настройки cookie","Политика cookie"],
ar:["إعدادات الخصوصية","نستخدم تقنيات التحليلات والإعلانات فقط بموافقتك. ويمكنك تغيير اختيارك في تذييل الصفحة.","قبول الكل","التحليلات فقط","رفض","إعدادات ملفات الارتباط","سياسة ملفات الارتباط"]};
var w=words[lang]||words.tr;
var dl=window.dataLayer=window.dataLayer||[];
function consent(next){
if(typeof window.gtag==="function")window.gtag("consent","update",{
analytics_storage:next.analytics?"granted":"denied",
ad_storage:next.ads?"granted":"denied",
ad_user_data:next.ads?"granted":"denied",
ad_personalization:next.ads?"granted":"denied",
functionality_storage:"granted",
security_storage:"granted",
personalization_storage:"denied"
});
}
function event(name,data){
var item={event:name,bm_site_language:lang};
Object.keys(data||{}).forEach(function(k){item[k]=data[k];});
dl.push(item);
}
window.beautymaxTrack=event;
var settings=null,loaded=false;
try{var s=JSON.parse(localStorage.getItem(KEY)||"null");if(s&&s.v===1)settings={analytics:s.analytics===true,ads:s.ads===true};}catch(e){}
function loadTag(){
if(loaded||!GTM)return;
loaded=true;
dl.push({"gtm.start":new Date().getTime(),event:"gtm.js"});
var script=document.createElement("script");
script.async=true;
script.src="https://www.googletagmanager.com/gtm.js?id="+GTM;
document.head.appendChild(script);
}
function apply(next){
consent(next);
if(next.analytics||next.ads)loadTag();
}
if(settings)apply(settings);
function node(tag,cls,content){
var e=document.createElement(tag);
if(cls)e.className=cls;
if(content)e.textContent=content;
return e;
}
var banner=node("section","bm-consent-banner");
banner.setAttribute("role","region");
banner.setAttribute("aria-label",w[0]);
banner.setAttribute("dir",lang==="ar"?"rtl":"ltr");
banner.hidden=!!settings;
banner.appendChild(node("strong","bm-consent-title",w[0]));
banner.appendChild(node("p","bm-consent-description",w[1]));
var link=node("a","bm-consent-policy",w[6]);
link.href=(window.BM&&BM.links&&BM.links.cookies)||"cerez-politikasi";
banner.appendChild(link);
var controls=node("div","bm-consent-controls");
function addButton(title,analytics,ads,cls){
var b=node("button","bm-consent-btn "+cls,title);b.type="button";
b.addEventListener("click",function(){
var active=loaded;var next={analytics:analytics,ads:ads};
try{localStorage.setItem(KEY,JSON.stringify({v:1,analytics:analytics,ads:ads,time:new Date().toISOString()}));}catch(e){}
settings=next;apply(next);banner.hidden=true;
event("bm_consent_choice",{bm_analytics_allowed:analytics,bm_ads_allowed:ads});
if(active&&!analytics&&!ads)window.location.reload();
});controls.appendChild(b);
}
addButton(w[2],true,true,"bm-consent-primary");
addButton(w[3],true,false,"bm-consent-secondary");
addButton(w[4],false,false,"bm-consent-deny");
banner.appendChild(controls);
function mount(){
if(!document.body)return;
document.body.appendChild(banner);
var foot=document.querySelector(".bm-footer-bottom")||document.querySelector("footer");
if(foot){
var edit=node("button","bm-consent-open",w[5]);edit.type="button";
edit.addEventListener("click",function(){banner.hidden=false;banner.querySelector("button").focus();});
foot.appendChild(edit);
}
}
if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",mount,{once:true});else mount();
/* No person-level form data is exported; these are clicks/draft intent signals, NOT actual completed leads. */
document.addEventListener("click",function(e){
var a=e.target.closest&&e.target.closest("a[href]");
if(!a)return;
var href=a.getAttribute("href")||"",name="";
if(href.indexOf("tel:")===0)name="bm_phone_click";
else if(href.indexOf("mailto:")===0)name=a.hasAttribute("data-application-mail")?"bm_dealer_email_open":a.id==="bm-order-mail"?"bm_supply_email_open":"bm_email_click";
else if(/^(https?:)?\/\/(?:api\.)?wa\.me\/|^https?:\/\/(?:www\.)?whatsapp\.com\//i.test(href))name=a.id==="bm-order-whatsapp"?"bm_supply_whatsapp_open":"bm_whatsapp_click";
if(name)event(name,{bm_page_path:location.pathname});
},true);
document.addEventListener("submit",function(e){
var f=e.target;
if(!f||!f.matches)return;
if(f.matches("#bm-order-form")){
var p=f.elements.product?f.elements.product.value:"";
event("bm_supply_draft_prepared",{bm_product:p});
}else if(f.matches("form[data-application]"))event("bm_dealer_draft_prepared",{});
},false);
})();