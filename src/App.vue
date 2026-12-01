<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { Search, Sun, Moon, Menu, X, Gamepad2, Download, Star, MessageCircle, HardDrive, CalendarDays, ChevronLeft, Home, Monitor, ShieldCheck, LayoutDashboard, Plus, Trash2, Check, Eye, Tag, ArrowUp, List, ExternalLink, Bold, Italic, Underline, Link2, Table2, ListOrdered, Save, FileText, BadgeCheck } from 'lucide-vue-next'

const seed = [
  {id:1,slug:'zumbi-blocks',title:'دانلود بازی Zumbi Blocks برای کامپیوتر',name:'Zumbi Blocks',category:'ترسناک و بقا',platform:'Windows',size:'420 مگابایت',version:'1.0.0',rating:4.8,date:'۱۴۰۵/۰۹/۰۱',views:'۱۲٬۴۰۰',downloads:'۸٬۲۰۰',excerpt:'در دنیایی پر از زامبی زنده بمانید، منابع جمع‌آوری کنید و برای بقا پناهگاه بسازید.',description:'Zumbi Blocks یک بازی بقا با محوریت زامبی‌هاست. برای زنده ماندن باید محیط اطراف را جست‌وجو کنید، منابع مورد نیازتان را پیدا کنید و در برابر موج حمله زامبی‌ها دوام بیاورید. این نسخه برای اجرای ویندوز معرفی شده است.',color:'zumbi',initials:'ZB',featured:true,downloadUrl:'#'},
  {id:2,slug:'counter-strike-2d',title:'دانلود بازی Counter Strike 2D برای کامپیوتر',name:'Counter Strike 2D',category:'اکشن و تیراندازی',platform:'Windows',size:'85 مگابایت',version:'1.2.4',rating:4.7,date:'۱۴۰۵/۰۸/۲۸',views:'۸٬۱۰۰',downloads:'۵٬۹۰۰',excerpt:'نسخه دوبعدی و کم‌حجم کانتر استرایک با نقشه‌ها و حالت‌های متنوع مبارزه.',description:'Counter Strike 2D تجربه‌ای دوبعدی از نبردهای تاکتیکی و تیمی ارائه می‌کند. در نقشه‌های مختلف با سلاح‌های متنوع بازی کنید و در حالت‌های چندنفره یا آفلاین مهارت خود را بسنجید.',color:'counter',initials:'CS2D',featured:true,downloadUrl:'#'},
  {id:3,slug:'minecraft',title:'دانلود بازی Minecraft برای کامپیوتر',name:'Minecraft',category:'ماجراجویی و سندباکس',platform:'Windows',size:'۱.۲ گیگابایت',version:'1.21',rating:4.9,date:'۱۴۰۵/۰۸/۲۵',views:'۳۲٬۰۰۰',downloads:'۲۷٬۵۰۰',excerpt:'جهانی بی‌انتها برای ساخت‌وساز، اکتشاف و ماجراجویی؛ تنها محدودیت، خلاقیت شماست.',description:'Minecraft یک بازی سندباکس جهان‌باز است که در آن می‌توانید منابع جمع‌آوری کنید، ابزار بسازید، سازه‌های مختلف طراحی کنید و در محیطی گسترده به اکتشاف بپردازید. بازی دارای حالت‌های بقا و خلاقانه است.',color:'minecraft',initials:'MC',featured:true,downloadUrl:'#'},
  {id:4,slug:'gta-san-andreas',title:'دانلود بازی GTA San Andreas برای کامپیوتر',name:'GTA San Andreas',image:'https://cdn.cloudflare.steamstatic.com/steam/apps/12120/header.jpg',category:'جهان‌باز و اکشن',platform:'Windows',size:'۴.۷ گیگابایت',version:'Classic',rating:4.8,date:'۱۴۰۵/۰۸/۲۰',views:'۲۱٬۰۰۰',downloads:'۱۸٬۳۰۰',excerpt:'به سن آندریاس برگردید و داستان CJ را در یکی از محبوب‌ترین بازی‌های جهان‌باز تجربه کنید.',description:'Grand Theft Auto: San Andreas بازیکن را به ایالت خیالی سن آندریاس می‌برد؛ جایی که در نقش کارل جانسون می‌توانید داستان بازی را دنبال کنید، مأموریت انجام دهید و آزادانه در شهرها و مناطق مختلف گشت‌وگذار کنید.',color:'gta',initials:'GTA',featured:true,downloadUrl:'#'},
  {id:5,slug:'project-zomboid',title:'دانلود بازی Project Zomboid برای کامپیوتر',name:'Project Zomboid',image:'https://cdn.cloudflare.steamstatic.com/steam/apps/108600/header.jpg',category:'ترسناک و بقا',platform:'Windows',size:'۳.۱ گیگابایت',version:'Build 42',rating:4.9,date:'۱۴۰۵/۰۸/۱۷',views:'۶٬۷۰۰',downloads:'۴٬۸۰۰',excerpt:'یک شبیه‌ساز بقای دشوار؛ غذا پیدا کنید، پناهگاه بسازید و مراقب هر صدایی باشید.',description:'Project Zomboid یک بازی بقای زامبی‌محور با تمرکز بر مدیریت منابع، گرسنگی، خستگی و خطرهای محیطی است. هر تصمیم می‌تواند آخرین اشتباه شما باشد.',color:'zomboid',initials:'PZ',featured:false,downloadUrl:'#'},
  {id:6,slug:'terraria',title:'دانلود بازی Terraria برای کامپیوتر',name:'Terraria',image:'https://cdn.cloudflare.steamstatic.com/steam/apps/105600/header.jpg',category:'ماجراجویی و سندباکس',platform:'Windows',size:'۵۵۰ مگابایت',version:'1.4.4',rating:4.8,date:'۱۴۰۵/۰۸/۱۲',views:'۹٬۳۰۰',downloads:'۷٬۱۰۰',excerpt:'غارها را کشف کنید، تجهیزات بسازید و در دنیایی دوبعدی با باس‌های مختلف بجنگید.',description:'Terraria ترکیبی از اکتشاف، ساخت‌وساز و مبارزه است. در دنیایی دوبعدی منابع جمع‌آوری کنید، تجهیزات خود را ارتقا دهید و به سراغ دشمنان و باس‌های قدرتمند بروید.',color:'terraria',initials:'T',featured:false,downloadUrl:'#'},
  {id:7,slug:'valheim',title:'دانلود بازی Valheim برای کامپیوتر',name:'Valheim',image:'https://cdn.cloudflare.steamstatic.com/steam/apps/892970/header.jpg',category:'ترسناک و بقا',platform:'Windows',size:'۱.۸ گیگابایت',version:'0.219',rating:4.6,date:'۱۴۰۵/۰۸/۰۹',views:'۴٬۲۰۰',downloads:'۳٬۳۰۰',excerpt:'در سرزمین وایکینگ‌ها بسازید، شکار کنید و برای نبرد با موجودات افسانه‌ای آماده شوید.',description:'Valheim یک بازی بقا با فضای اساطیری اسکاندیناوی است. در محیطی گسترده منابع جمع‌آوری کنید، پایگاه بسازید، قایق‌سواری کنید و با موجودات افسانه‌ای روبه‌رو شوید.',color:'valheim',initials:'VH',featured:false,downloadUrl:'#'},
  {id:8,slug:'stardew-valley',title:'دانلود بازی Stardew Valley برای کامپیوتر',name:'Stardew Valley',image:'https://cdn.cloudflare.steamstatic.com/steam/apps/413150/header.jpg',category:'شبیه‌سازی',platform:'Windows',size:'۵۰۰ مگابایت',version:'1.6',rating:4.9,date:'۱۴۰۵/۰۸/۰۵',views:'۵٬۸۰۰',downloads:'۴٬۵۰۰',excerpt:'مزرعه قدیمی خود را احیا کنید، محصولات بکارید و با اهالی شهر آشنا شوید.',description:'در Stardew Valley مزرعه‌ای قدیمی را تحویل می‌گیرید و می‌توانید آن را به خانه‌ای تازه تبدیل کنید. کشاورزی، ماهیگیری، معدن‌کاوی و ارتباط با اهالی شهر بخش‌های اصلی این تجربه هستند.',color:'stardew',initials:'SV',featured:false,downloadUrl:'#'}
]
const games=ref(seed.map(x=>({...x})))
const comments=ref([])
const pages=ref([])
const adminTab=ref('editor')
const editorTitle=ref('')
const editorSlug=ref('')
const editorHtml=ref('<h2>عنوان بخش</h2><p>محتوای صفحه را اینجا بنویسید...</p>')
const adminCommentText=ref('')
const managers=[{name:'DeathAmir',role:'بنیان‌گذار و مدیر ارشد',description:'مدیریت توسعه، طراحی و انتشار محتوای IRDownload؛ مسئول نگهداری و مسیر فنی وب‌سایت.'},{name:'تیم تحریریه IRDownload',role:'مدیر محتوا',description:'بررسی اطلاعات بازی‌ها، آماده‌سازی راهنماها و رسیدگی به پیشنهادها و دیدگاه‌های کاربران.'}]
const adminManager=ref('DeathAmir')
const selectedManager=computed(()=>managers.find(m=>m.name===adminManager.value)||managers[0])
const dark=ref(localStorage.getItem('ird-theme')==='dark')
const query=ref('')
const category=ref('همه بازی‌ها')
const sort=ref('newest')
const route=ref({type:'home',slug:''})
const menu=ref(false)
const adminOpen=ref(false)
const adminLogin=ref(false)
const password=ref('')
const newTitle=ref('')
const newCategory=ref('اکشن و تیراندازی')
const newDesc=ref('')
const commentName=ref('')
const commentText=ref('')
const commentRating=ref(5)
const notice=ref('')
const currentPage=ref(1)
const categories=['اکشن و تیراندازی','ترسناک و بقا','جهان‌باز و اکشن','ماجراجویی و سندباکس','شبیه‌سازی']
const currentGame=computed(()=>games.value.find(g=>g.slug===route.value.slug)||null)
const archiveGames=computed(()=>{ let list=games.value.filter(g=>(route.value.slug==='همه بازی‌ها'||g.category===route.value.slug)&&[g.title,g.excerpt].join(' ').toLowerCase().includes(query.value.toLowerCase())); if(sort.value==='popular')list=[...list].sort((x,y)=>Number(y.views.replace(/[^0-9]/g,''))-Number(x.views.replace(/[^0-9]/g,''))); if(sort.value==='name')list=[...list].sort((x,y)=>x.name.localeCompare(y.name)); return list })
const pageCount=computed(()=>Math.max(1,Math.ceil(archiveGames.value.length/6)))
const paginatedGames=computed(()=>archiveGames.value.slice((currentPage.value-1)*6,currentPage.value*6))
watch([()=>route.value.slug,query,sort],()=>currentPage.value=1)
const visibleGames=computed(()=>{
 let list=games.value.filter(g=>(category.value==='همه بازی‌ها'||g.category===category.value)&&[g.title,g.name,g.category,g.excerpt].join(' ').toLowerCase().includes(query.value.toLowerCase()))
 if(sort.value==='popular') list=[...list].sort((a,b)=>Number(b.views.replace(/[^0-9]/g,''))-Number(a.views.replace(/[^0-9]/g,'')))
 if(sort.value==='name') list=[...list].sort((a,b)=>a.name.localeCompare(b.name))
 return list
})
const related=computed(()=>games.value.filter(g=>g.slug!==currentGame.value?.slug && g.category===currentGame.value?.category).slice(0,3))
const gameComments=computed(()=>comments.value.filter(c=>c.slug===route.value.slug&&!c.hidden))
const currentPageDoc=computed(()=>pages.value.find(p=>p.slug===route.value.slug)||null)
const pageTitle=computed(()=>route.value.type==='game'?(currentGame.value?.title||'بازی پیدا نشد'):route.value.type==='tag'?'بازی‌های '+route.value.slug:route.value.type==='page'?(currentPageDoc.value?.title||'صفحه پیدا نشد'):route.value.type==='about'?'درباره مدیران':'دانلود بازی کامپیوتر')
function go(path){history.pushState({},'',path);readRoute();window.scrollTo({top:0,behavior:'instant'});menu.value=false}
function gameUrl(g){return '#/game/'+g.slug}
function tagUrl(c){return '#/tag/'+encodeURIComponent(c)}
function readRoute(){
 const p=decodeURIComponent(location.hash.replace(/^#\/?/,''))
 if(p.startsWith('game/')) route.value={type:'game',slug:p.slice(5)}
 else if(p.startsWith('tag/')) route.value={type:'tag',slug:p.slice(4)}
 else if(p==='about') route.value={type:'about',slug:''}
 else if(p.startsWith('page/')) route.value={type:'page',slug:p.slice(5)}
 else route.value={type:'home',slug:''}
}
function persist(){localStorage.setItem('ird-games',JSON.stringify(games.value));localStorage.setItem('ird-comments',JSON.stringify(comments.value));localStorage.setItem('ird-pages',JSON.stringify(pages.value))}
function pageUrl(p){return '#/page/'+p.slug}
function editPage(p){editorTitle.value=p.title;editorSlug.value=p.slug;editorHtml.value=p.html;adminTab.value='editor'}
function newPage(){editorTitle.value='';editorSlug.value='';editorHtml.value='<h2>عنوان بخش</h2><p>متن صفحه را از اینجا بنویسید...</p>';adminTab.value='editor'}
function savePage(){const title=editorTitle.value.trim();if(!title)return;const slug=(editorSlug.value.trim()||'page-'+Date.now()).toLowerCase().replace(/[^a-z0-9-]/g,'-');const doc={slug,title,html:editorHtml.value,updated:new Date().toLocaleDateString('fa-IR')};const i=pages.value.findIndex(p=>p.slug===slug);if(i>=0)pages.value[i]=doc;else pages.value.unshift(doc);persist();editorSlug.value=slug;notice.value='صفحه ذخیره شد.';setTimeout(()=>notice.value='',2200)}
function formatEditor(command,value=null){document.execCommand(command,false,value)}
function insertEditorTable(){document.execCommand('insertHTML',false,'<table><tbody><tr><th>عنوان ستون</th><th>توضیحات</th></tr><tr><td>ردیف اول</td><td>محتوای جدول</td></tr><tr><td>ردیف دوم</td><td>محتوای جدول</td></tr></tbody></table><p><br></p>')}
function addEditorLink(){const url=prompt('آدرس لینک را وارد کنید');if(url)document.execCommand('createLink',false,url)}
function addAdminComment(){if(!adminCommentText.value.trim()||!currentGame.value)return;comments.value.unshift({id:Date.now(),slug:currentGame.value.slug,name:selectedManager.value.name,role:selectedManager.value.role,text:adminCommentText.value.trim(),rating:5,date:new Date().toLocaleDateString('fa-IR'),hidden:false,admin:true});persist();adminCommentText.value='';notice.value='دیدگاه رسمی مدیر ثبت شد.';setTimeout(()=>notice.value='',2200)}
function removePage(slug){pages.value=pages.value.filter(p=>p.slug!==slug);persist()}
function toggleTheme(){dark.value=!dark.value;localStorage.setItem('ird-theme',dark.value?'dark':'light')}
function addComment(){
 if(!commentText.value.trim()||!currentGame.value)return
 comments.value.unshift({id:Date.now(),slug:currentGame.value.slug,name:commentName.value.trim()||'کاربر مهمان',text:commentText.value.trim(),rating:commentRating.value,date:new Date().toLocaleDateString('fa-IR'),hidden:false,admin:false})
 persist();commentText.value='';notice.value='دیدگاه شما ثبت شد.';setTimeout(()=>notice.value='',2500)
}
function adminAdd(){
 if(!newTitle.value.trim())return
 const slug='game-'+Date.now()
 games.value.unshift({id:Date.now(),slug,title:'دانلود بازی '+newTitle.value+' برای کامپیوتر',name:newTitle.value,category:newCategory.value,platform:'Windows',size:'نامشخص',version:'نامشخص',rating:0,date:new Date().toLocaleDateString('fa-IR'),views:'۰',downloads:'۰',excerpt:newDesc.value||'اطلاعات این بازی به‌زودی تکمیل می‌شود.',description:newDesc.value||'اطلاعات این بازی به‌زودی تکمیل می‌شود.',color:'generic',initials:newTitle.value.slice(0,4).toUpperCase(),featured:false,downloadUrl:'#'})
 persist();newTitle.value='';newDesc.value='';notice.value='بازی به فهرست محلی اضافه شد.';setTimeout(()=>notice.value='',2500)
}
function adminDelete(slug){games.value=games.value.filter(g=>g.slug!==slug);persist()}
watch(dark,v=>document.documentElement.classList.toggle('dark',v),{immediate:true})
onMounted(()=>{
 try{const a=JSON.parse(localStorage.getItem('ird-games')||'null');const b=JSON.parse(localStorage.getItem('ird-comments')||'[]');const d=JSON.parse(localStorage.getItem('ird-pages')||'[]');if(Array.isArray(a)&&a.length)games.value=a;if(Array.isArray(b))comments.value=b;if(Array.isArray(d))pages.value=d}catch{}
 window.addEventListener('hashchange',readRoute);window.addEventListener('popstate',readRoute);readRoute()
})
</script>

<template>
<div class="site" :class="{dark}" dir="rtl">
 <div v-if="notice" class="notice">{{notice}}</div>
 <div class="topline"><div class="wrap topline-inner"><span>مرجع معرفی و دانلود بازی کامپیوتر</span><span>بازی‌های جدید، معرفی و راهنمای نصب</span></div></div>
 <header class="header">
  <div class="wrap header-inner">
   <a href="#/" class="brand" @click.prevent="go('#/')"><span class="brand-mark"><img src="./logo.svg" alt="نشان IRDownload"></span><span><b>IRDOWNLOAD</b><small>ایران دانلود</small></span></a>
   <nav class="nav"><a href="#/" @click.prevent="go('#/')">صفحه اصلی</a><a href="#/tag/اکشن و تیراندازی" @click.prevent="go(tagUrl('اکشن و تیراندازی'))">بازی اکشن</a><a href="#/tag/ترسناک و بقا" @click.prevent="go(tagUrl('ترسناک و بقا'))">ترسناک و بقا</a><a href="#/tag/جهان‌باز و اکشن" @click.prevent="go(tagUrl('جهان‌باز و اکشن'))">جهان‌باز</a><a href="#/tag/ماجراجویی و سندباکس" @click.prevent="go(tagUrl('ماجراجویی و سندباکس'))">ماجراجویی</a><a href="#/about" @click.prevent="go('#/about')">مدیران سایت</a></nav>
   <div class="header-actions"><button class="icon-btn" @click="toggleTheme" :aria-label="dark?'حالت روشن':'حالت تاریک'"><Sun v-if="dark" :size="18"/><Moon v-else :size="18"/></button><button class="icon-btn mobile-toggle" @click="menu=!menu"><Menu v-if="!menu"/><X v-else/></button></div>
  </div>
  <div v-if="menu" class="mobile-nav"><a href="#/" @click.prevent="go('#/')">صفحه اصلی</a><a v-for="c in categories" :key="c" href="#" @click.prevent="go(tagUrl(c))">{{c}}</a></div>
 </header>
 <div class="wrap page-layout">
  <main class="content">
   <template v-if="route.type==='home'">
    <section class="landing-hero"><div class="landing-copy"><span class="hero-kicker">IRDOWNLOAD · GAME DISCOVERY</span><h1>بازی بعدی‌ات را <em>اینجا پیدا کن.</em></h1><p>معرفی، بررسی و راهنمای دریافت بازی‌های کامپیوتر؛ مرتب، ساده و بی‌دردسر.</p><div class="hero-actions"><a class="hero-primary" href="#/tag/همه بازی‌ها" @click.prevent="go(tagUrl('همه بازی‌ها'))">مشاهده آرشیو بازی‌ها <ChevronLeft :size="17"/></a><a class="hero-secondary" href="#latest">آخرین مطالب</a></div><div class="hero-metrics"><span><b>{{games.length}}+</b> بازی معرفی‌شده</span><span><b>{{categories.length}}</b> دسته‌بندی</span><span><b>IR</b> با هویت ایرانی</span></div></div><div class="hero-art"><div class="hero-art-glow"></div><img src="./logo.svg" alt="نشان ایران دانلود"><span class="hero-art-label">PLAY · DISCOVER · DOWNLOAD</span></div></section><div class="page-heading"><div><div class="eyebrow">IRDOWNLOAD / HOME</div><h2>دانلود بازی کامپیوتر</h2><p>جدیدترین بازی‌ها، نسخه‌های منتخب و معرفی کامل بازی‌های کامپیوتری</p></div><div class="heading-count">{{games.length}} بازی</div></div>
    <div class="section-title" id="latest"><div><span class="eyebrow">LATEST POSTS</span><h2>آخرین مطالب</h2></div><a href="#/tag/همه بازی‌ها" @click.prevent="go(tagUrl('همه بازی‌ها'))">آرشیو بازی‌ها <ChevronLeft :size="15"/></a></div>
    <div class="post-list">
     <article v-for="g in visibleGames.slice(0,6)" :key="g.slug" class="post-card">
      <a class="post-thumb" :class="g.color" :href="gameUrl(g)" @click.prevent="go(gameUrl(g))"><img v-if="g.image" :src="g.image" :alt="g.name" loading="lazy"><span v-else>{{g.initials}}</span><small>PC GAME</small></a>
      <div class="post-body"><div class="post-meta"><span><CalendarDays :size="13"/>{{g.date}}</span><a href="#" @click.prevent="go(tagUrl(g.category))"><Tag :size="13"/>{{g.category}}</a></div><h2><a :href="gameUrl(g)" @click.prevent="go(gameUrl(g))">{{g.title}}</a></h2><p>{{g.excerpt}}</p><div class="post-bottom"><span><Eye :size="13"/> {{g.views}} بازدید</span><a :href="gameUrl(g)" @click.prevent="go(gameUrl(g))">ادامه مطلب و دانلود <ChevronLeft :size="15"/></a></div></div>
     </article>
    </div>
    <div class="home-table-wrap"><div class="section-title"><div><span class="eyebrow">QUICK INDEX</span><h2>فهرست سریع بازی‌ها</h2></div></div><table class="home-table"><thead><tr><th>نام بازی</th><th>دسته‌بندی</th><th>حجم</th><th>نسخه</th><th>صفحه بازی</th></tr></thead><tbody><tr v-for="g in games.slice(0,6)" :key="g.slug"><td>{{g.name}}</td><td>{{g.category}}</td><td>{{g.size}}</td><td>{{g.version}}</td><td><a :href="gameUrl(g)" @click.prevent="go(gameUrl(g))">مشاهده <ChevronLeft :size="13"/></a></td></tr></tbody></table></div>
   </template>
   <template v-else-if="route.type==='tag'">
    <div class="breadcrumbs"><a href="#/" @click.prevent="go('#/')">خانه</a><ChevronLeft :size="13"/><span>دسته‌بندی بازی‌ها</span></div>
    <div class="page-heading archive-heading"><div><div class="eyebrow">GAME ARCHIVE / CATEGORY</div><h1>{{route.slug==='همه بازی‌ها'?'آرشیو همه بازی‌ها':'دانلود بازی '+route.slug}}</h1><p>فهرست بازی‌های این دسته‌بندی به همراه توضیحات و لینک صفحه اختصاصی هر بازی</p></div><div class="heading-count">{{archiveGames.length}} مطلب</div></div>
    <div class="archive-tools"><div class="searchbox"><Search :size="17"/><input v-model="query" placeholder="جستجو در این دسته..."></div><select v-model="sort"><option value="newest">جدیدترین</option><option value="popular">پربازدیدترین</option><option value="name">نام بازی</option></select></div>
    <div class="post-list">
     <article v-for="g in paginatedGames" :key="g.slug" class="post-card">
      <a class="post-thumb" :class="g.color" :href="gameUrl(g)" @click.prevent="go(gameUrl(g))"><span>{{g.initials}}</span><small>PC GAME</small></a>
      <div class="post-body"><div class="post-meta"><span><CalendarDays :size="13"/>{{g.date}}</span><span><HardDrive :size="13"/>{{g.size}}</span></div><h2><a :href="gameUrl(g)" @click.prevent="go(gameUrl(g))">{{g.title}}</a></h2><p>{{g.excerpt}}</p><div class="post-bottom"><span><Eye :size="13"/> {{g.views}} بازدید</span><a :href="gameUrl(g)" @click.prevent="go(gameUrl(g))">ادامه مطلب / دانلود <ChevronLeft :size="15"/></a></div></div>
     </article>
     <div v-if="!archiveGames.length" class="empty">هنوز مطلبی در این دسته ثبت نشده است.</div>
    </div>
    <div v-if="pageCount>1" class="pagination"><button :disabled="currentPage===1" @click="currentPage--">قبلی</button><button v-for="p in pageCount" :key="p" :class="{active:currentPage===p}" @click="currentPage=p">{{p}}</button><button :disabled="currentPage===pageCount" @click="currentPage++">بعدی <ChevronLeft :size="14"/></button></div>
   </template>
   <template v-else-if="route.type==='game' && currentGame">
    <div class="breadcrumbs"><a href="#/" @click.prevent="go('#/')">خانه</a><ChevronLeft :size="13"/><a href="#" @click.prevent="go(tagUrl(currentGame.category))">{{currentGame.category}}</a><ChevronLeft :size="13"/><span>{{currentGame.name}}</span></div>
    <article class="article">
     <div class="article-head"><div class="post-meta"><span><CalendarDays :size="13"/>{{currentGame.date}}</span><span><Eye :size="13"/>{{currentGame.views}} بازدید</span><span><MessageCircle :size="13"/>{{gameComments.length}} دیدگاه</span><span>نویسنده: تحریریه IRDownload</span></div><h1>{{currentGame.title}}</h1><div class="article-lead">{{currentGame.excerpt}}</div><div class="article-rating"><span class="article-stars"><Star v-for="n in 5" :key="n" :size="17" :fill="n<=Math.round(currentGame.rating)?'currentColor':'none'"/></span><b>{{currentGame.rating}} از ۵</b><small>امتیاز کاربران</small></div><nav class="article-tabs"><a href="#overview">معرفی بازی</a><a href="#download">لینک دانلود</a><a href="#requirements">سیستم مورد نیاز</a><a href="#comments">دیدگاه‌ها</a></nav></div>
     <div class="article-cover" :class="currentGame.color"><img v-if="currentGame.image" :src="currentGame.image" :alt="currentGame.name"><span v-else>{{currentGame.initials}}</span><small>IRDOWNLOAD · PC GAME</small></div>
     <div id="overview" class="article-content">
      <p>{{currentGame.description}}</p>
      <h2>معرفی بازی {{currentGame.name}}</h2><p>{{currentGame.description}} این صفحه برای معرفی نسخه، مشخصات فنی و اطلاعات دریافت بازی در ایران دانلود آماده شده است. پیش از نصب، مشخصات سیستم خود را با اطلاعات نسخه بازی تطبیق دهید.</p>
      <div class="info-title"><Monitor :size="18"/> مشخصات بازی</div>
      <table class="spec-table"><tbody><tr><th>نام بازی</th><td>{{currentGame.name}}</td></tr><tr><th>پلتفرم</th><td>{{currentGame.platform}}</td></tr><tr><th>ژانر</th><td>{{currentGame.category}}</td></tr><tr><th>نسخه</th><td>{{currentGame.version}}</td></tr><tr><th>حجم فایل</th><td>{{currentGame.size}}</td></tr><tr><th>امتیاز کاربران</th><td><Star :size="14" class="star"/> {{currentGame.rating}} از ۵</td></tr></tbody></table>
      <div id="download" class="download-panel"><div><b>دریافت بازی {{currentGame.name}}</b><span>نسخه: {{currentGame.version}} · حجم: {{currentGame.size}}</span></div><a :href="currentGame.downloadUrl" @click="currentGame.downloadUrl==='#'?$event.preventDefault():null" class="download-button"><Download :size="17"/> دانلود بازی</a><small v-if="currentGame.downloadUrl==='#'">لینک دانلود این بازی هنوز در پنل مدیریت ثبت نشده است.</small></div>
      <h2 id="requirements">سیستم مورد نیاز</h2><table class="spec-table"><tbody><tr><th>سیستم عامل</th><td>Windows 10 / 11</td></tr><tr><th>پردازنده</th><td>چهار هسته‌ای یا معادل آن</td></tr><tr><th>حافظه RAM</th><td>۸ گیگابایت</td></tr><tr><th>کارت گرافیک</th><td>سازگار با DirectX</td></tr></tbody></table><p class="disclaimer">توجه: سیستم موردنیاز بالا نمونه است و تا زمان تکمیل اطلاعات رسمی بازی، نباید به‌عنوان مشخصات قطعی در نظر گرفته شود.</p>
      <div class="tag-row"><span>دسته‌بندی:</span><a href="#" @click.prevent="go(tagUrl(currentGame.category))">{{currentGame.category}}</a></div>
     </div>
    </article>
    <section id="comments" class="comments">
     <div class="section-title"><div><span class="eyebrow">COMMENTS</span><h2>دیدگاه کاربران</h2></div><span class="heading-count">{{gameComments.length}} نظر</span></div>
     <div v-if="adminLogin" class="admin-comment-compose"><b>ثبت پاسخ رسمی مدیر</b><select v-model="adminManager" aria-label="نام مدیر"><option v-for="m in managers" :key="m.name" :value="m.name">{{m.name}} — {{m.role}}</option></select><textarea v-model="adminCommentText" rows="3" placeholder="پیام مدیر سایت..."></textarea><button @click="addAdminComment" :disabled="!adminCommentText.trim()" class="submit-comment">ارسال با نشان رسمی</button></div><div class="comment-form"><input v-model="commentName" placeholder="نام شما"><div class="rating-select"><span>امتیاز:</span><button v-for="n in 5" :key="n" @click="commentRating=n"><Star :size="17" :fill="n<=commentRating?'currentColor':'none'" :class="n<=commentRating?'star':'muted'"/></button></div><textarea v-model="commentText" rows="4" placeholder="نظر خود را درباره این بازی بنویسید..."></textarea><button @click="addComment" :disabled="!commentText.trim()" class="submit-comment">ثبت دیدگاه</button></div>
     <div v-for="c in gameComments" :key="c.id" class="comment-item" :class="{'admin-comment':c.admin}"><div class="comment-author"><div><b>{{c.name}}<img v-if="c.admin" src="/logo.svg" alt="نشان ایران دانلود" class="admin-comment-logo"><BadgeCheck v-if="c.admin" :size="17" class="blue-check comment-blue-check" aria-label="مدیر تأییدشده"/></b><a v-if="c.admin" href="#/about" @click.prevent="go('#/about')" class="admin-site-link"><span>مدیریت رسمی IRDownload</span></a></div><span>{{c.date}}</span></div><p>{{c.text}}</p><small v-if="!c.admin">امتیاز: {{c.rating}} از ۵</small><small v-else class="official-note">{{c.role||'پیام رسمی مدیریت سایت'}}</small></div><div v-if="!gameComments.length" class="empty">هنوز دیدگاهی برای این بازی ثبت نشده است.</div>
    </section>
    <section v-if="related.length" class="related"><div class="section-title"><div><span class="eyebrow">YOU MAY ALSO LIKE</span><h2>بازی‌های مرتبط</h2></div></div><div class="related-grid"><a v-for="g in related" :key="g.slug" :href="gameUrl(g)" @click.prevent="go(gameUrl(g))" class="related-card"><span class="post-thumb" :class="g.color"><img v-if="g.image" :src="g.image" :alt="g.name" loading="lazy"><span v-else>{{g.initials}}</span></span><b>{{g.name}}</b><small>مشاهده و دانلود</small></a></div></section>
   </template>
   <template v-else-if="route.type==='page' && currentPageDoc"><div class="breadcrumbs"><a href="#/" @click.prevent="go('#/')">خانه</a><ChevronLeft :size="13"/><span>{{currentPageDoc.title}}</span></div><article class="article custom-page"><div class="article-head"><div class="eyebrow">IRDOWNLOAD / PAGE</div><h1>{{currentPageDoc.title}}</h1><div class="post-meta">آخرین ویرایش: {{currentPageDoc.updated}}</div></div><div class="article-content editor-output" v-html="currentPageDoc.html"></div></article></template><template v-else-if="route.type==='about'"><div class="breadcrumbs"><a href="#/" @click.prevent="go('#/')">خانه</a><ChevronLeft :size="13"/><span>مدیران سایت</span></div><div class="page-heading"><div><div class="eyebrow">THE PEOPLE BEHIND IRDOWNLOAD</div><h1>درباره مدیران سایت</h1><p>آشنایی با افرادی که پشت ایران دانلود هستند.</p></div><div class="heading-count">تیم رسمی</div></div><section class="manager-grid"><article v-for="m in managers" :key="m.name" class="manager-card"><div class="manager-avatar"><img src="/logo.svg" alt="نشان سایت"></div><div class="manager-identity"><h2>{{m.name}} <img src="/logo.svg" alt="" class="manager-name-logo"><BadgeCheck :size="17" class="blue-check" aria-label="مدیر تأییدشده"/></h2><div class="manager-badges"><span class="verified-site"><BadgeCheck :size="14" class="blue-check"/> مدیر تأییدشده IRDownload</span></div><b>{{m.role}}</b><p>{{m.description}}</p></div></article></section></template><div v-else class="empty">این صفحه پیدا نشد. <a href="#/" @click.prevent="go('#/')">بازگشت به صفحه اصلی</a></div>
  </main>
  <aside class="sidebar">
   <div class="side-widget search-widget"><h3>جستجو در سایت</h3><div class="searchbox"><Search :size="16"/><input v-model="query" placeholder="نام بازی را وارد کنید..."></div></div>
   <div class="side-widget"><h3>دسته‌بندی بازی‌ها</h3><ul class="category-list"><li v-for="c in categories" :key="c"><a href="#" @click.prevent="go(tagUrl(c))"><ChevronLeft :size="14"/>{{c}}</a><span>{{games.filter(g=>g.category===c).length}}</span></li></ul></div>
   <div class="side-widget"><h3>پربازدیدترین بازی‌ها</h3><a v-for="g in [...games].sort((a,b)=>Number(b.views.replace(/[^0-9]/g,''))-Number(a.views.replace(/[^0-9]/g,''))).slice(0,4)" :key="g.slug" class="popular-item" href="#" @click.prevent="go(gameUrl(g))"><span class="popular-thumb" :class="g.color">{{g.initials}}</span><span><b>{{g.name}}</b><small>{{g.category}}</small></span></a></div>
   <div class="side-widget side-about"><h3>درباره ایران دانلود</h3><p>مرجعی برای معرفی بازی‌های کامپیوتر، بررسی مشخصات و دسترسی ساده به مطالب دانلود.</p><a href="https://github.com/DeathAmir/IRDownload" target="_blank">مشاهده سورس پروژه <ExternalLink :size="13"/></a></div>
  </aside>
 </div>
 <footer class="footer"><div class="wrap footer-inner"><a href="#/" @click.prevent="go('#/')"><b>IRDOWNLOAD</b><small>ایران دانلود</small></a><span>© {{new Date().getFullYear()}} IRDownload · تمامی حقوق محفوظ است.</span><button @click="adminOpen=true">مدیریت سایت</button><button class="to-top" @click="window.scrollTo({top:0,behavior:'smooth'})"><ArrowUp :size="17"/></button></div></footer>
 <div v-if="adminOpen" class="admin-backdrop" @click.self="adminOpen=false"><section class="admin-box admin-workspace"><div class="admin-head"><b><LayoutDashboard :size="19"/> پنل مدیریت IRDownload</b><button @click="adminOpen=false"><X/></button></div><div v-if="!adminLogin" class="admin-login"><p>ورود به میز مدیریت</p><input v-model="password" type="password" placeholder="رمز عبور مدیر"><button @click="adminLogin=password==='irdownload-demo'">ورود</button><small>این نسخه نمایشی و محلی است؛ برای مدیریت چندکاربره باید ورود امن و پایگاه داده متصل شود.</small></div><div v-else class="admin-shell"><nav class="admin-tabs"><button :class="{active:adminTab==='editor'}" @click="adminTab='editor'"><FileText :size="16"/> ویرایشگر صفحات</button><button :class="{active:adminTab==='games'}" @click="adminTab='games'"><Gamepad2 :size="16"/> مدیریت بازی‌ها</button><button :class="{active:adminTab==='pages'}" @click="adminTab='pages'"><List :size="16"/> فهرست صفحات</button><button :class="{active:adminTab==='links'}" @click="adminTab='links'"><Link2 :size="16"/> لینک‌ها</button></nav><div v-if="adminTab==='editor'" class="admin-editor"><div class="editor-heading"><div><h3>ویرایشگر صفحه</h3><p>مثل Word بنویس، جدول بساز، لینک بچین و ذخیره کن.</p></div><button class="admin-save" @click="savePage"><Save :size="16"/> ذخیره صفحه</button></div><div class="editor-fields"><label>عنوان صفحه<input v-model="editorTitle" placeholder="مثلاً درباره ما"></label><label>شناسه URL<input v-model="editorSlug" placeholder="about-us (اختیاری)"></label></div><div class="editor-toolbar"><button title="Bold" @click="formatEditor('bold')"><Bold :size="16"/></button><button title="Italic" @click="formatEditor('italic')"><Italic :size="16"/></button><button title="Underline" @click="formatEditor('underline')"><Underline :size="16"/></button><button title="فهرست" @click="formatEditor('insertUnorderedList')"><List :size="16"/></button><button title="شماره‌گذاری" @click="formatEditor('insertOrderedList')"><ListOrdered :size="16"/></button><button title="افزودن لینک" @click="addEditorLink"><Link2 :size="16"/></button><button title="افزودن جدول" @click="insertEditorTable"><Table2 :size="16"/></button><select @change="formatEditor('formatBlock',$event.target.value);$event.target.value='P'"><option value="P">متن عادی</option><option value="H2">تیتر ۲</option><option value="H3">تیتر ۳</option><option value="BLOCKQUOTE">نقل‌قول</option></select></div><div class="word-editor" contenteditable="true" dir="rtl" spellcheck="true" @input="editorHtml=$event.target.innerHTML" v-html="editorHtml"></div><div class="editor-hint">جدول و لینک را از نوار ابزار اضافه کن و محتوا را مستقیم مثل Word ویرایش کن.</div></div><div v-else-if="adminTab==='games'" class="admin-content"><h3>افزودن بازی</h3><input v-model="newTitle" placeholder="نام بازی"><select v-model="newCategory"><option v-for="c in categories" :key="c">{{c}}</option></select><textarea v-model="newDesc" placeholder="خلاصه و توضیحات"></textarea><button @click="adminAdd">افزودن بازی</button><h3>مطالب فعلی</h3><div v-for="g in games" :key="g.slug" class="admin-game"><span>{{g.name}}</span><button @click="adminDelete(g.slug)"><Trash2 :size="15"/></button></div></div><div v-else-if="adminTab==='pages'" class="admin-content"><div class="editor-heading"><h3>صفحات ساخته‌شده</h3><button class="admin-save" @click="newPage"><Plus :size="15"/> صفحه جدید</button></div><div v-for="p in pages" :key="p.slug" class="admin-game"><span><b>{{p.title}}</b><small> · /#/page/{{p.slug}}</small></span><div><button @click="editPage(p)">ویرایش</button><button @click="removePage(p.slug)"><Trash2 :size="15"/></button><button @click="go(pageUrl(p));adminOpen=false">نمایش</button></div></div></div><div v-else class="admin-content"><h3>مدیریت لینک‌های سایت</h3><p class="editor-hint">صفحات ساخته‌شده خودکار اینجا فهرست می‌شوند. لینک‌های خارجی را از ابزار افزودن لینک در ویرایشگر درج کن.</p><div class="admin-game"><span>صفحه اصلی</span><a href="#/" @click.prevent="go('#/');adminOpen=false">بازکردن</a></div><div class="admin-game"><span>درباره مدیران</span><a href="#/about" @click.prevent="go('#/about');adminOpen=false">بازکردن</a></div><div v-for="p in pages" :key="p.slug" class="admin-game"><span>{{p.title}}</span><a :href="pageUrl(p)" @click.prevent="go(pageUrl(p));adminOpen=false">بازکردن</a></div></div></div></section></div>
</div>
</template>
