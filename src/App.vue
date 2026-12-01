<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { Search, Sun, Moon, Menu, X, Gamepad2, Download, Star, MessageCircle, HardDrive, CalendarDays, ChevronLeft, Home, Monitor, ShieldCheck, LayoutDashboard, Plus, Trash2, Check, Eye, Tag, ArrowUp, List, ExternalLink, Bold, Italic, Underline, Link2, Table2, ListOrdered, Save, FileText, BadgeCheck } from 'lucide-vue-next'

const games=ref([])
const comments=ref([])
const pages=ref([])
const announcements=ref([])
const forumTopics=ref([])
const announcementTitle=ref('')
const announcementMessage=ref('')
const announcementUrl=ref('')
const adminUsername=ref('DeathAmir')
const csrfToken=ref('')
const newSize=ref('')
const newVersion=ref('')
const newRequirements=ref('')
const newInstallGuide=ref('')
const newImage=ref('')
const newDownloadUrl=ref('')
const forumTitle=ref('')
const forumBody=ref('')
const forumAuthor=ref('')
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
const user=ref(null)
const authOpen=ref(false)
const authMode=ref('login')
const authUsername=ref('')
const authDisplayName=ref('')
const authPassword=ref('')
const password=ref('')
const newTitle=ref('')
const editingGameSlug=ref('')
const newCategory=ref('')
const newDesc=ref('')
const commentName=ref('')
const commentText=ref('')
const commentRating=ref(5)
const notice=ref('')
const currentPage=ref(1)
const categories=ref([])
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
 else if(p==='forum') route.value={type:'forum',slug:''}
 else if(p.startsWith('page/')) route.value={type:'page',slug:p.slice(5)}
 else route.value={type:'home',slug:''}
}
const API_URL = new URL('./api.php', window.location.href).toString()
async function api(action,data={}) {
 const response=await fetch(API_URL+'?action='+encodeURIComponent(action),{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-Token':csrfToken.value},body:JSON.stringify(data)})
 const result=await response.json().catch(()=>({ok:false,error:'پاسخ سرور معتبر نیست.'}))
 if(result.csrf)csrfToken.value=result.csrf
 if(!response.ok||result.ok===false)throw new Error(result.error||'ارتباط با سرور ناموفق بود.')
 return result
}
async function loadData(){
 const response=await fetch(API_URL+'?action=bootstrap',{credentials:'same-origin',headers:{'Accept':'application/json'}})
 const result=await response.json()
 if(!response.ok||result.ok===false)throw new Error(result.error||'دریافت اطلاعات سایت ناموفق بود.')
 csrfToken.value=result.csrf||csrfToken.value;adminLogin.value=!!result.logged_in;user.value=result.user||null
 games.value=result.games||[];comments.value=result.comments||[];pages.value=result.pages||[]
 categories.value=result.categories||[];announcements.value=result.announcements||[];forumTopics.value=result.forum_topics||[]
}
const activeAnnouncement=computed(()=>announcements.value.find(a=>a.active)||null)
async function submitUserAuth(){
 try{
  const action=authMode.value==='register'?'register_user':'login_user'
  const payload=authMode.value==='register'?{username:authUsername.value,display_name:authDisplayName.value,password:authPassword.value}:{username:authUsername.value,password:authPassword.value}
  await api(action,payload)
  authOpen.value=false;authPassword.value='';authDisplayName.value=''
  await loadData();notice.value=authMode.value==='register'?'حساب کاربری ساخته شد.':'خوش آمدی!'
 }catch(e){notice.value=e.message}
}
async function logoutUser(){try{await api('logout_user');await loadData();notice.value='از حساب کاربری خارج شدی.'}catch(e){notice.value=e.message}}
function openAdmin(){adminOpen.value=true}
async function loginAdmin(){try{await api('login',{username:adminUsername.value,password:password.value});adminLogin.value=true;password.value='';await loadData();notice.value='ورود موفق بود.'}catch(e){notice.value=e.message}}
async function logoutAdmin(){try{await api('logout');await loadData();adminLogin.value=false;adminOpen.value=false;notice.value='از پنل خارج شدی.'}catch(e){notice.value=e.message}}
async function saveAnnouncement(){if(!announcementTitle.value.trim()||!announcementMessage.value.trim())return;try{await api('save_announcement',{title:announcementTitle.value,message:announcementMessage.value,url:announcementUrl.value});announcementTitle.value='';announcementMessage.value='';announcementUrl.value='';await loadData();notice.value='اعلان منتشر شد.'}catch(e){notice.value=e.message}}
async function deleteAnnouncement(id){try{await api('delete_announcement',{id});await loadData()}catch(e){notice.value=e.message}}
async function moderateTopic(id,status){try{await api('moderate_topic',{id,status});await loadData()}catch(e){notice.value=e.message}}
async function deleteTopic(id){try{await api('delete_topic',{id});await loadData()}catch(e){notice.value=e.message}}
async function persist(){await loadData()}
function pageUrl(p){return '#/page/'+p.slug}
async function createForumTopic(){if(!forumTitle.value.trim()||!forumBody.value.trim())return;try{await api('create_topic',{title:forumTitle.value,text:forumBody.value,author:forumAuthor.value||'کاربر مهمان',category:'عمومی'});forumTitle.value='';forumBody.value='';forumAuthor.value='';notice.value='موضوع برای بررسی مدیر ارسال شد.';await loadData()}catch(e){notice.value=e.message}}
async function replyForumTopic(id){const text=prompt('متن پاسخ را وارد کنید');if(!text)return;try{await api('reply_topic',{topic_id:id,text,author:'کاربر مهمان'});await loadData()}catch(e){notice.value=e.message}}
function editPage(p){editorTitle.value=p.title;editorSlug.value=p.slug;editorHtml.value=p.html;adminTab.value='editor'}
function newPage(){editorTitle.value='';editorSlug.value='';editorHtml.value='<h2>عنوان بخش</h2><p>متن صفحه را از اینجا بنویسید...</p>';adminTab.value='editor'}
async function savePage(){const title=editorTitle.value.trim();if(!title)return;try{const result=await api('save_page',{title,slug:editorSlug.value,html:editorHtml.value});editorSlug.value=result.page.slug;await loadData();notice.value='صفحه ذخیره شد.'}catch(e){notice.value=e.message}}
function formatEditor(command,value=null){document.execCommand(command,false,value)}
function insertEditorTable(){document.execCommand('insertHTML',false,'<table><tbody><tr><th>عنوان ستون</th><th>توضیحات</th></tr><tr><td>ردیف اول</td><td>محتوای جدول</td></tr><tr><td>ردیف دوم</td><td>محتوای جدول</td></tr></tbody></table><p><br></p>')}
function addEditorLink(){const url=prompt('آدرس لینک را وارد کنید');if(url)document.execCommand('createLink',false,url)}
async function addAdminComment(){if(!adminCommentText.value.trim()||!currentGame.value)return;try{await api('add_admin_comment',{slug:currentGame.value.slug,text:adminCommentText.value.trim(),manager:adminManager.value});adminCommentText.value='';await loadData();notice.value='پاسخ رسمی مدیر ثبت شد.'}catch(e){notice.value=e.message}}
async function removePage(slug){try{await api('delete_page',{slug});await loadData()}catch(e){notice.value=e.message}}
function toggleTheme(){dark.value=!dark.value;localStorage.setItem('ird-theme',dark.value?'dark':'light')}
async function addComment(){if(!commentText.value.trim()||!currentGame.value)return;try{await api('add_comment',{slug:currentGame.value.slug,name:commentName.value.trim()||'کاربر مهمان',text:commentText.value.trim(),rating:commentRating.value});commentText.value='';await loadData();notice.value='دیدگاه شما ثبت شد.'}catch(e){notice.value=e.message}}
async function editGame(g){editingGameSlug.value=g.slug;newTitle.value=g.name;newCategory.value=g.category;newSize.value=g.size;newVersion.value=g.version;newDesc.value=g.excerpt||g.description||'';newRequirements.value=g.requirements||'';newInstallGuide.value=g.install_guide||'';newImage.value=g.image||'';newDownloadUrl.value=(g.parts||[]).map(p=>p.url).join(String.fromCharCode(10));adminTab.value='games'}
async function adminAdd(){if(!newTitle.value.trim())return;try{await api('save_game',{slug:editingGameSlug.value,name:newTitle.value.trim(),title:'دانلود بازی '+newTitle.value.trim()+' برای کامپیوتر',category:newCategory.value,platform:'Windows',size:newSize.value||'نامشخص',version:newVersion.value||'نامشخص',excerpt:newDesc.value,description:newDesc.value,requirements:newRequirements.value,install_guide:newInstallGuide.value,image:newImage.value,parts:newDownloadUrl.value.split(String.fromCharCode(10)).map((url,i)=>({label:'بخش '+(i+1),url:url.trim()})).filter(x=>x.url)});newTitle.value='';editingGameSlug.value='';newDesc.value='';newCategory.value='';newSize.value='';newVersion.value='';newRequirements.value='';newInstallGuide.value='';newImage.value='';newDownloadUrl.value='';await loadData();notice.value='بازی ذخیره شد.'}catch(e){notice.value=e.message}}
async function adminDelete(slug){try{await api('delete_game',{slug});await loadData()}catch(e){notice.value=e.message}}
watch(dark,v=>document.documentElement.classList.toggle('dark',v),{immediate:true})
onMounted(async()=>{window.addEventListener('hashchange',readRoute);window.addEventListener('popstate',readRoute);readRoute();try{await loadData()}catch(e){notice.value=e.message}})
</script>

<template>
<div class="site" :class="{dark}" dir="rtl">
 <div v-if="notice" class="notice">{{notice}}</div><div v-if="activeAnnouncement" class="site-announcement"><span>{{activeAnnouncement.title}}</span><span>{{activeAnnouncement.message}}</span><a v-if="activeAnnouncement.url" :href="activeAnnouncement.url" target="_blank" rel="noopener">مشاهده <ChevronLeft :size="13"/></a></div>
 <div class="topline"><div class="wrap topline-inner"><span>مرجع معرفی و دانلود بازی کامپیوتر</span><span>بازی‌های جدید، معرفی و راهنمای نصب</span></div></div>
 <header class="header">
  <div class="wrap header-inner">
   <a href="#/" class="brand" @click.prevent="go('#/')"><span class="brand-mark"><img src="./logo.svg" alt="نشان IRDownload"></span><span><b>IRDOWNLOAD</b><small>ایران دانلود</small></span></a>
   <nav class="nav"><a href="#/" @click.prevent="go('#/')">صفحه اصلی</a><a href="#/tag/اکشن و تیراندازی" @click.prevent="go(tagUrl('اکشن و تیراندازی'))">بازی اکشن</a><a href="#/tag/ترسناک و بقا" @click.prevent="go(tagUrl('ترسناک و بقا'))">ترسناک و بقا</a><a href="#/tag/جهان‌باز و اکشن" @click.prevent="go(tagUrl('جهان‌باز و اکشن'))">جهان‌باز</a><a href="#/tag/ماجراجویی و سندباکس" @click.prevent="go(tagUrl('ماجراجویی و سندباکس'))">ماجراجویی</a><a href="#/about" @click.prevent="go('#/about')">مدیران سایت</a><a href="#/forum" @click.prevent="go('#/forum')">انجمن</a></nav>
   <div class="header-actions"><button class="header-action-btn" @click="openAdmin"><LayoutDashboard :size="15"/> پنل مدیریت</button><button v-if="!user" class="header-action-btn user-entry" @click="authMode='login';authOpen=true">ورود / ثبت‌نام</button><span v-else class="header-user">{{user.display_name}}</span><button v-if="user" class="header-action-btn user-entry" @click="logoutUser">خروج</button><button class="icon-btn" @click="toggleTheme" :aria-label="dark?'حالت روشن':'حالت تاریک'"><Sun v-if="dark" :size="18"/><Moon v-else :size="18"/></button><button class="icon-btn mobile-toggle" @click="menu=!menu"><Menu v-if="!menu"/><X v-else/></button></div>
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
      <div id="download" class="download-panel"><div><b>دریافت بازی {{currentGame.name}}</b><span>نسخه: {{currentGame.version}} · حجم: {{currentGame.size}}</span></div><a v-for="(part,i) in currentGame.parts" :key="i" :href="part.url" target="_blank" rel="noopener" class="download-button"><Download :size="17"/> {{part.label||'دانلود بخش '+(i+1)}}</a><a v-if="!currentGame.parts||!currentGame.parts.length" href="#" @click.prevent class="download-button"><Download :size="17"/> لینک دانلود ثبت نشده</a><small v-if="currentGame.downloadUrl==='#'">لینک دانلود این بازی هنوز در پنل مدیریت ثبت نشده است.</small></div>
      <h2 id="requirements">سیستم مورد نیاز</h2><div class="requirements-text">{{currentGame.requirements||'اطلاعات سیستم مورد نیاز ثبت نشده است.'}}</div><h2>راهنمای نصب</h2><div class="requirements-text">{{currentGame.install_guide||'راهنمای نصب ثبت نشده است.'}}</div>
      <div class="tag-row"><span>دسته‌بندی:</span><a href="#" @click.prevent="go(tagUrl(currentGame.category))">{{currentGame.category}}</a></div>
     </div>
    </article>
    <section id="comments" class="comments">
     <div class="section-title"><div><span class="eyebrow">COMMENTS</span><h2>دیدگاه کاربران</h2></div><span class="heading-count">{{gameComments.length}} نظر</span></div>
     <div v-if="adminLogin" class="admin-comment-compose"><b>ثبت پاسخ رسمی مدیر</b><select v-model="adminManager" aria-label="نام مدیر"><option v-for="m in managers" :key="m.name" :value="m.name">{{m.name}} — {{m.role}}</option></select><textarea v-model="adminCommentText" rows="3" placeholder="پیام مدیر سایت..."></textarea><button @click="addAdminComment" :disabled="!adminCommentText.trim()" class="submit-comment">ارسال با نشان رسمی</button></div><div class="comment-form"><input v-model="commentName" placeholder="نام شما"><div class="rating-select"><span>امتیاز:</span><button v-for="n in 5" :key="n" @click="commentRating=n"><Star :size="17" :fill="n<=commentRating?'currentColor':'none'" :class="n<=commentRating?'star':'muted'"/></button></div><textarea v-model="commentText" rows="4" placeholder="نظر خود را درباره این بازی بنویسید..."></textarea><button @click="addComment" :disabled="!commentText.trim()" class="submit-comment">ثبت دیدگاه</button></div>
     <div v-for="c in gameComments" :key="c.id" class="comment-item" :class="{'admin-comment':c.admin}"><div class="comment-author"><div><b>{{c.name}}<img v-if="c.admin" src="./logo.svg" alt="نشان ایران دانلود" class="admin-comment-logo"><BadgeCheck v-if="c.admin" :size="17" class="blue-check comment-blue-check" aria-label="مدیر تأییدشده"/></b><a v-if="c.admin" href="#/about" @click.prevent="go('#/about')" class="admin-site-link"><span>مدیریت رسمی IRDownload</span></a></div><span>{{c.date}}</span></div><p>{{c.text}}</p><small v-if="!c.admin">امتیاز: {{c.rating}} از ۵</small><small v-else class="official-note">{{c.role||'پیام رسمی مدیریت سایت'}}</small></div><div v-if="!gameComments.length" class="empty">هنوز دیدگاهی برای این بازی ثبت نشده است.</div>
    </section>
    <section v-if="related.length" class="related"><div class="section-title"><div><span class="eyebrow">YOU MAY ALSO LIKE</span><h2>بازی‌های مرتبط</h2></div></div><div class="related-grid"><a v-for="g in related" :key="g.slug" :href="gameUrl(g)" @click.prevent="go(gameUrl(g))" class="related-card"><span class="post-thumb" :class="g.color"><img v-if="g.image" :src="g.image" :alt="g.name" loading="lazy"><span v-else>{{g.initials}}</span></span><b>{{g.name}}</b><small>مشاهده و دانلود</small></a></div></section>
   </template>
   <template v-else-if="route.type==='page' && currentPageDoc"><div class="breadcrumbs"><a href="#/" @click.prevent="go('#/')">خانه</a><ChevronLeft :size="13"/><span>{{currentPageDoc.title}}</span></div><article class="article custom-page"><div class="article-head"><div class="eyebrow">IRDOWNLOAD / PAGE</div><h1>{{currentPageDoc.title}}</h1><div class="post-meta">آخرین ویرایش: {{currentPageDoc.updated}}</div></div><div class="article-content editor-output" v-html="currentPageDoc.html"></div></article></template><template v-else-if="route.type==='forum'"><div class="breadcrumbs"><a href="#/" @click.prevent="go('#/')">خانه</a><ChevronLeft :size="13"/><span>انجمن</span></div><div class="page-heading"><div><div class="eyebrow">IRDOWNLOAD COMMUNITY</div><h1>انجمن کاربران</h1><p>پرسش‌ها و گفتگوهای مربوط به بازی‌ها</p></div></div><section class="comments"><div class="comment-form"><input v-model="forumAuthor" placeholder="نام شما"><input v-model="forumTitle" placeholder="عنوان موضوع"><textarea v-model="forumBody" rows="4" placeholder="متن موضوع..."></textarea><button class="submit-comment" @click="createForumTopic" :disabled="!forumTitle.trim()||!forumBody.trim()">ارسال برای بررسی</button></div><article v-for="t in forumTopics" :key="t.id" class="comment-item"><div class="comment-author"><b>{{t.title}}</b><span>{{t.author}} · {{t.created_at}}</span></div><p>{{t.body}}</p><div v-for="r in t.replies||[]" :key="r.id" class="comment-item"><div class="comment-author"><b>{{r.author}}</b><span>{{r.created_at}}</span></div><p>{{r.body}}</p></div><button class="submit-comment" @click="replyForumTopic(t.id)">پاسخ</button></article><div v-if="!forumTopics.length" class="empty">هنوز موضوعی در انجمن منتشر نشده است.</div></section></template><template v-else-if="route.type==='about'"><div class="breadcrumbs"><a href="#/" @click.prevent="go('#/')">خانه</a><ChevronLeft :size="13"/><span>مدیران سایت</span></div><div class="page-heading"><div><div class="eyebrow">THE PEOPLE BEHIND IRDOWNLOAD</div><h1>درباره مدیران سایت</h1><p>آشنایی با افرادی که پشت ایران دانلود هستند.</p></div><div class="heading-count">تیم رسمی</div></div><section class="manager-grid"><article v-for="m in managers" :key="m.name" class="manager-card"><div class="manager-avatar"><img src="/logo.svg" alt="نشان سایت"></div><div class="manager-identity"><h2>{{m.name}} <img src="/logo.svg" alt="" class="manager-name-logo"><BadgeCheck :size="17" class="blue-check" aria-label="مدیر تأییدشده"/></h2><div class="manager-badges"><span class="verified-site"><BadgeCheck :size="14" class="blue-check"/> مدیر تأییدشده IRDownload</span></div><b>{{m.role}}</b><p>{{m.description}}</p></div></article></section></template><div v-else class="empty">این صفحه پیدا نشد. <a href="#/" @click.prevent="go('#/')">بازگشت به صفحه اصلی</a></div>
  </main>
  <aside class="sidebar">
   <div class="side-widget search-widget"><h3>جستجو در سایت</h3><div class="searchbox"><Search :size="16"/><input v-model="query" placeholder="نام بازی را وارد کنید..."></div></div>
   <div class="side-widget"><h3>دسته‌بندی بازی‌ها</h3><ul class="category-list"><li v-for="c in categories" :key="c"><a href="#" @click.prevent="go(tagUrl(c))"><ChevronLeft :size="14"/>{{c}}</a><span>{{games.filter(g=>g.category===c).length}}</span></li></ul></div>
   <div class="side-widget"><h3>پربازدیدترین بازی‌ها</h3><a v-for="g in [...games].sort((a,b)=>Number(b.views.replace(/[^0-9]/g,''))-Number(a.views.replace(/[^0-9]/g,''))).slice(0,4)" :key="g.slug" class="popular-item" href="#" @click.prevent="go(gameUrl(g))"><span class="popular-thumb" :class="g.color">{{g.initials}}</span><span><b>{{g.name}}</b><small>{{g.category}}</small></span></a></div>
   <div class="side-widget side-about"><h3>درباره ایران دانلود</h3><p>مرجعی برای معرفی بازی‌های کامپیوتر، بررسی مشخصات و دسترسی ساده به مطالب دانلود.</p><a href="https://github.com/DeathAmir/IRDownload" target="_blank">مشاهده سورس پروژه <ExternalLink :size="13"/></a></div>
  </aside>
 </div>
 <footer class="footer"><div class="wrap footer-inner"><a href="#/" @click.prevent="go('#/')"><b>IRDOWNLOAD</b><small>ایران دانلود</small></a><span>© {{new Date().getFullYear()}} IRDownload · تمامی حقوق محفوظ است.</span><button @click="openAdmin">پنل مدیریت</button><button class="to-top" @click="window.scrollTo({top:0,behavior:'smooth'})"><ArrowUp :size="17"/></button></div></footer>
 <div v-if="authOpen" class="auth-backdrop" @click.self="authOpen=false"><section class="auth-card"><div class="auth-head"><b>{{authMode==='register'?'ساخت حساب کاربری':'ورود به حساب کاربری'}}</b><button @click="authOpen=false"><X :size="18"/></button></div><div class="auth-switch"><button :class="{active:authMode==='login'}" @click="authMode='login'">ورود</button><button :class="{active:authMode==='register'}" @click="authMode='register'">ثبت‌نام</button></div><form class="auth-form" @submit.prevent="submitUserAuth"><label>نام کاربری<input v-model="authUsername" autocomplete="username" minlength="3" maxlength="32" required placeholder="نام کاربری"></label><label v-if="authMode==='register'">نام نمایشی<input v-model="authDisplayName" maxlength="80" required placeholder="نامی که دیگران می‌بینند"></label><label>رمز عبور<input v-model="authPassword" type="password" :autocomplete="authMode==='register'?'new-password':'current-password'" minlength="8" required placeholder="حداقل ۸ کاراکتر"></label><button class="auth-submit" type="submit">{{authMode==='register'?'ساخت حساب':'ورود'}}</button><small>حساب کاربری معمولی است و هیچ دسترسی مدیریتی ایجاد نمی‌کند.</small></form></section></div>
 <div v-if="adminOpen" class="admin-backdrop" @click.self="adminOpen=false"><section class="admin-box admin-workspace"><div class="admin-head"><b><LayoutDashboard :size="19"/> پنل مدیریت IRDownload</b><button @click="adminOpen=false"><X/></button></div><div v-if="!adminLogin" class="admin-login"><p>ورود به میز مدیریت</p><input v-model="adminUsername" autocomplete="username" placeholder="نام کاربری"><input v-model="password" type="password" autocomplete="current-password" placeholder="رمز عبور"><button @click="loginAdmin">ورود امن</button><small>ورود از طریق نشست امن PHP انجام می‌شود.</small></div><div v-else class="admin-shell"><nav class="admin-tabs"><button :class="{active:adminTab==='editor'}" @click="adminTab='editor'"><FileText :size="16"/> ویرایشگر صفحات</button><button :class="{active:adminTab==='games'}" @click="adminTab='games'"><Gamepad2 :size="16"/> مدیریت بازی‌ها</button><button :class="{active:adminTab==='pages'}" @click="adminTab='pages'"><List :size="16"/> فهرست صفحات</button><button :class="{active:adminTab==='links'}" @click="adminTab='links'"><Link2 :size="16"/> لینک‌ها</button><button :class="{active:adminTab==='announcements'}" @click="adminTab='announcements'"><MessageCircle :size="16"/> اعلان‌ها</button><button :class="{active:adminTab==='forum'}" @click="adminTab='forum'"><List :size="16"/> انجمن</button><button @click="logoutAdmin"><X :size="16"/> خروج</button></nav><div v-if="adminTab==='editor'" class="admin-editor"><div class="editor-heading"><div><h3>ویرایشگر صفحه</h3><p>مثل Word بنویس، جدول بساز، لینک بچین و ذخیره کن.</p></div><button class="admin-save" @click="savePage"><Save :size="16"/> ذخیره صفحه</button></div><div class="editor-fields"><label>عنوان صفحه<input v-model="editorTitle" placeholder="مثلاً درباره ما"></label><label>شناسه URL<input v-model="editorSlug" placeholder="about-us (اختیاری)"></label></div><div class="editor-toolbar"><button title="Bold" @click="formatEditor('bold')"><Bold :size="16"/></button><button title="Italic" @click="formatEditor('italic')"><Italic :size="16"/></button><button title="Underline" @click="formatEditor('underline')"><Underline :size="16"/></button><button title="فهرست" @click="formatEditor('insertUnorderedList')"><List :size="16"/></button><button title="شماره‌گذاری" @click="formatEditor('insertOrderedList')"><ListOrdered :size="16"/></button><button title="افزودن لینک" @click="addEditorLink"><Link2 :size="16"/></button><button title="افزودن جدول" @click="insertEditorTable"><Table2 :size="16"/></button><select @change="formatEditor('formatBlock',$event.target.value);$event.target.value='P'"><option value="P">متن عادی</option><option value="H2">تیتر ۲</option><option value="H3">تیتر ۳</option><option value="BLOCKQUOTE">نقل‌قول</option></select></div><div class="word-editor" contenteditable="true" dir="rtl" spellcheck="true" @input="editorHtml=$event.target.innerHTML" v-html="editorHtml"></div><div class="editor-hint">جدول و لینک را از نوار ابزار اضافه کن و محتوا را مستقیم مثل Word ویرایش کن.</div></div><div v-else-if="adminTab==='games'" class="admin-content"><h3>افزودن بازی</h3><input v-model="newTitle" placeholder="نام بازی"><input v-model="newCategory" placeholder="دسته‌بندی بازی"><input v-model="newSize" placeholder="حجم بازی"><input v-model="newVersion" placeholder="نسخه"><input v-model="newImage" placeholder="آدرس تصویر (اختیاری)"><textarea v-model="newDesc" placeholder="خلاصه و توضیحات"></textarea><textarea v-model="newRequirements" placeholder="سیستم مورد نیاز"></textarea><textarea v-model="newInstallGuide" placeholder="راهنمای نصب"></textarea><textarea v-model="newDownloadUrl" placeholder="لینک‌های دانلود؛ هر لینک در یک خط"></textarea><button @click="adminAdd">ذخیره بازی</button><h3>مطالب فعلی</h3><div v-for="g in games" :key="g.slug" class="admin-game"><span>{{g.name}}</span><div><button @click="editGame(g)">ویرایش</button><button @click="adminDelete(g.slug)"><Trash2 :size="15"/></button></div></div></div><div v-else-if="adminTab==='pages'" class="admin-content"><div class="editor-heading"><h3>صفحات ساخته‌شده</h3><button class="admin-save" @click="newPage"><Plus :size="15"/> صفحه جدید</button></div><div v-for="p in pages" :key="p.slug" class="admin-game"><span><b>{{p.title}}</b><small> · /#/page/{{p.slug}}</small></span><div><button @click="editPage(p)">ویرایش</button><button @click="removePage(p.slug)"><Trash2 :size="15"/></button><button @click="go(pageUrl(p));adminOpen=false">نمایش</button></div></div></div><div v-else-if="adminTab==='announcements'" class="admin-content"><h3>مدیریت اعلان‌های سربرگ</h3><input v-model="announcementTitle" placeholder="عنوان اعلان"><textarea v-model="announcementMessage" placeholder="متن اعلان"></textarea><input v-model="announcementUrl" placeholder="لینک (اختیاری)"><button @click="saveAnnouncement">انتشار اعلان</button><div v-for="a in announcements" :key="a.id" class="admin-game"><span><b>{{a.title}}</b><small>{{a.message}}</small></span><button @click="deleteAnnouncement(a.id)"><Trash2 :size="15"/></button></div></div><div v-else-if="adminTab==='forum'" class="admin-content"><h3>مدیریت انجمن</h3><div v-for="t in forumTopics" :key="t.id" class="admin-game"><span><b>{{t.title}}</b><small>{{t.author}} · {{t.category}} · {{t.status}}</small></span><div><button @click="moderateTopic(t.id,'approved')">تأیید</button><button @click="moderateTopic(t.id,'hidden')">مخفی</button><button @click="deleteTopic(t.id)"><Trash2 :size="15"/></button></div></div><p v-if="!forumTopics.length" class="editor-hint">هنوز موضوعی در انجمن ثبت نشده است.</p></div><div v-else class="admin-content"><h3>مدیریت لینک‌های سایت</h3><p class="editor-hint">صفحات ساخته‌شده خودکار اینجا فهرست می‌شوند. لینک‌های خارجی را از ابزار افزودن لینک در ویرایشگر درج کن.</p><div class="admin-game"><span>صفحه اصلی</span><a href="#/" @click.prevent="go('#/');adminOpen=false">بازکردن</a></div><div class="admin-game"><span>درباره مدیران</span><a href="#/about" @click.prevent="go('#/about');adminOpen=false">بازکردن</a></div><div v-for="p in pages" :key="p.slug" class="admin-game"><span>{{p.title}}</span><a :href="pageUrl(p)" @click.prevent="go(pageUrl(p));adminOpen=false">بازکردن</a></div></div></div></section></div>
</div>
</template>
