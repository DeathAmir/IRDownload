<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import {
  Search, Sun, Moon, Menu, X, Gamepad2, Download, Star, ShieldCheck,
  Sparkles, Monitor, ChevronLeft, SlidersHorizontal, MessageCircle,
  Heart, Clock3, HardDrive, Users, Plus, Trash2, LayoutDashboard,
  LogOut, Check, ArrowUpLeft, Github, Zap, Gamepad, Flame, Trophy
} from 'lucide-vue-next'

const initialGames = [
  { id: 1, title: 'Zumbi Blocks', subtitle: 'بقا در دنیایی پر از زامبی', category: 'بقا و جهان‌باز', platform: 'Windows', size: '420 MB', version: '1.0.0', rating: 4.8, downloads: '12.4K', color: 'from-emerald-950 via-green-800 to-lime-500', icon: '🧟', featured: true, description: 'برای زنده ماندن بجنگ، منابع جمع کن و پناهگاه خودت را بساز. در این ماجراجویی آخرالزمانی هر تصمیم اهمیت دارد.', downloadUrl: '#' },
  { id: 2, title: 'Counter Strike 2D', subtitle: 'نبرد تاکتیکی از نمای بالا', category: 'اکشن', platform: 'Windows', size: '85 MB', version: '1.2.4', rating: 4.7, downloads: '8.1K', color: 'from-slate-950 via-slate-700 to-cyan-500', icon: '🎯', featured: true, description: 'یک تجربه سریع و رقابتی با نقشه‌های متنوع، سلاح‌های گوناگون و مبارزات تیمی.', downloadUrl: '#' },
  { id: 3, title: 'Minecraft', subtitle: 'جهانی برای ساختن هر چیزی', category: 'سندباکس', platform: 'Windows', size: '1.2 GB', version: '1.21', rating: 4.9, downloads: '32K', color: 'from-emerald-950 via-green-700 to-amber-500', icon: '⛏️', featured: true, description: 'بساز، کاوش کن و در دنیایی بی‌انتها ماجراجویی کن. خلاقیت هیچ مرزی ندارد.', downloadUrl: '#' },
  { id: 4, title: 'GTA San Andreas', subtitle: 'بازگشت به خیابان‌های سن آندریاس', category: 'جهان‌باز', platform: 'Windows', size: '4.7 GB', version: 'Definitive / Classic', rating: 4.8, downloads: '21K', color: 'from-amber-950 via-orange-800 to-yellow-500', icon: '🚘', featured: false, description: 'در شهرهای بزرگ سن آندریاس رانندگی کن، مأموریت انجام بده و داستان CJ را تجربه کن.', downloadUrl: '#' },
  { id: 5, title: 'Project Zomboid', subtitle: 'چند روز بیشتر زنده بمان', category: 'بقا و جهان‌باز', platform: 'Windows', size: '3.1 GB', version: 'Build 42', rating: 4.9, downloads: '6.7K', color: 'from-stone-950 via-stone-700 to-red-700', icon: '🧟‍♂️', featured: false, description: 'شبیه‌ساز بقای سخت‌گیرانه؛ غذا پیدا کن، خانه را امن کن و مراقب هر صدایی باش.', downloadUrl: '#' },
  { id: 6, title: 'Terraria', subtitle: 'ماجراجویی در دل زمین', category: 'ماجراجویی', platform: 'Windows', size: '550 MB', version: '1.4.4', rating: 4.8, downloads: '9.3K', color: 'from-sky-950 via-blue-700 to-teal-400', icon: '🌲', featured: false, description: 'غارها را کشف کن، ابزار بساز، با باس‌ها بجنگ و دنیای پیکسلی خودت را شکل بده.', downloadUrl: '#' },
  { id: 7, title: 'Valheim', subtitle: 'افسانه‌ای در سرزمین وایکینگ‌ها', category: 'بقا و جهان‌باز', platform: 'Windows', size: '1.8 GB', version: '0.219', rating: 4.6, downloads: '4.2K', color: 'from-indigo-950 via-indigo-800 to-orange-400', icon: '⚔️', featured: false, description: 'در سرزمینی اسطوره‌ای بساز، شکار کن و برای نبرد با موجودات افسانه‌ای آماده شو.', downloadUrl: '#' },
  { id: 8, title: 'Stardew Valley', subtitle: 'زندگی تازه در مزرعه', category: 'شبیه‌سازی', platform: 'Windows', size: '500 MB', version: '1.6', rating: 4.9, downloads: '5.8K', color: 'from-green-950 via-lime-800 to-yellow-400', icon: '🌻', featured: false, description: 'مزرعه قدیمی را احیا کن، با اهالی شهر دوست شو و زندگی آرام خودت را بساز.', downloadUrl: '#' }
]
const categories = ['همه بازی‌ها', 'اکشن', 'بقا و جهان‌باز', 'جهان‌باز', 'سندباکس', 'ماجراجویی', 'شبیه‌سازی']
const games = ref(initialGames)
const comments = ref([])
const search = ref('')
const activeCategory = ref('همه بازی‌ها')
const sortBy = ref('popular')
const dark = ref(localStorage.getItem('ird-theme') === 'dark')
const selectedGame = ref(null)
const showAllGames = ref(false)
const commentText = ref('')
const commentName = ref('')
const commentRating = ref(5)
const showAdmin = ref(false)
const adminAuthed = ref(false)
const adminPassword = ref('')
const adminTab = ref('games')
const mobileMenu = ref(false)
const newGame = ref({ title: '', category: 'اکشن', size: '', downloadUrl: '', description: '' })
const notice = ref('')

const filteredGames = computed(() => {
  let list = games.value.filter(g => (activeCategory.value === 'همه بازی‌ها' || g.category === activeCategory.value) && (g.title + ' ' + g.subtitle + ' ' + g.category).toLowerCase().includes(search.value.trim().toLowerCase()))
  if (sortBy.value === 'rating') list = [...list].sort((a,b) => b.rating-a.rating)
  if (sortBy.value === 'name') list = [...list].sort((a,b) => a.title.localeCompare(b.title))
  return list
})
const featuredGames = computed(() => games.value.filter(g => g.featured).slice(0,3))
const visibleGames = computed(() => showAllGames.value || search.value || activeCategory.value !== 'همه بازی‌ها' ? filteredGames.value : filteredGames.value.slice(0,4))
const gameComments = computed(() => comments.value.filter(c => selectedGame.value && c.gameId === selectedGame.value.id && !c.hidden))
const averageRating = computed(() => games.value.length ? (games.value.reduce((n,g)=>n+Number(g.rating||0),0)/games.value.length).toFixed(1) : '0.0')

function persist() {
  localStorage.setItem('ird-games', JSON.stringify(games.value))
  localStorage.setItem('ird-comments', JSON.stringify(comments.value))
}
function toggleTheme() {
  dark.value = !dark.value
  localStorage.setItem('ird-theme', dark.value ? 'dark' : 'light')
}
function openGame(game) {
  selectedGame.value = game
  history.pushState({}, '', '#/game/' + game.id)
  commentText.value = ''
  commentName.value = ''
  window.scrollTo({ top: 0, behavior: 'instant' })
}
function goHome() {
  selectedGame.value = null
  history.pushState({}, '', location.pathname + location.search)
  window.scrollTo({ top: 0, behavior: 'smooth' })
}
function syncRoute() {
  const match = location.hash.match(/^#\/game\/(\d+)/)
  selectedGame.value = match ? games.value.find(g => g.id === Number(match[1])) || null : null
}
function addComment() {
  if (!commentText.value.trim() || !selectedGame.value) return
  comments.value.unshift({ id: Date.now(), gameId: selectedGame.value.id, name: commentName.value.trim() || 'کاربر ایران دانلود', text: commentText.value.trim(), rating: commentRating.value, date: new Date().toLocaleDateString('fa-IR'), hidden: false })
  persist()
  commentText.value = ''
  notice.value = 'نظر شما در همین مرورگر ثبت شد.'
  setTimeout(() => notice.value = '', 2600)
}
function adminLogin() {
  if (adminPassword.value === 'irdownload-demo') {
    adminAuthed.value = true
    adminPassword.value = ''
  } else notice.value = 'رمز آزمایشی صحیح نیست.'
}
function addGame() {
  if (!newGame.value.title.trim()) return
  games.value.unshift({ id: Date.now(), title: newGame.value.title.trim(), subtitle: 'بازی تازه در ایران دانلود', category: newGame.value.category, platform: 'Windows', size: newGame.value.size || 'نامشخص', version: 'آخرین نسخه', rating: 0, downloads: 'جدید', color: 'from-zinc-900 via-slate-700 to-zinc-400', icon: '🎮', featured: false, description: newGame.value.description || 'توضیحات این بازی به‌زودی تکمیل می‌شود.', downloadUrl: newGame.value.downloadUrl || '#' })
  persist()
  newGame.value = { title: '', category: 'اکشن', size: '', downloadUrl: '', description: '' }
  notice.value = 'بازی به فهرست محلی اضافه شد.'
  setTimeout(() => notice.value = '', 2600)
}
function removeGame(id) {
  games.value = games.value.filter(g => g.id !== id)
  persist()
}
function hideComment(id) {
  const item = comments.value.find(c => c.id === id)
  if (item) item.hidden = true
  persist()
}
function resetDemo() {
  games.value = [...initialGames]
  comments.value = []
  persist()
}
watch(dark, value => document.documentElement.classList.toggle('dark', value), { immediate: true })
onMounted(() => {
  window.addEventListener('popstate', syncRoute)
  window.addEventListener('hashchange', syncRoute)
  try {
    const savedGames = JSON.parse(localStorage.getItem('ird-games') || 'null')
    const savedComments = JSON.parse(localStorage.getItem('ird-comments') || '[]')
    if (Array.isArray(savedGames) && savedGames.length) games.value = savedGames
    if (Array.isArray(savedComments)) comments.value = savedComments
  } catch { /* ignore invalid local demo data */ }
  syncRoute()
})
</script>

<template>
  <div class="page-shell" :class="{ dark }" dir="rtl">
    <div v-if="notice" class="fixed bottom-5 left-1/2 z-[100] -translate-x-1/2 rounded-2xl bg-zinc-900 px-5 py-3 text-sm font-semibold text-white shadow-2xl">{{ notice }}</div>

    <header class="sticky top-0 z-40 border-b backdrop-blur-xl" :style="{ background: dark ? 'rgba(16,17,19,.88)' : 'rgba(255,255,255,.9)', borderColor: 'var(--line)' }">
      <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between gap-5 px-4 sm:px-6">
        <a href="#" @click.prevent="goHome" class="flex shrink-0 items-center gap-3">
          <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900"><Gamepad2 :size="25" :stroke-width="2.2"/></div>
          <div class="leading-tight"><div class="text-[19px] font-black tracking-tight">IR<span class="text-zinc-500">Download</span></div><div class="mt-1 text-[10px] font-semibold tracking-[.22em] text-zinc-500">ایران دانلود</div></div>
        </a>
        <nav class="hidden items-center gap-7 text-[13px] font-semibold text-zinc-500 lg:flex">
          <a href="#home" class="transition hover:text-current">خانه</a><a href="#games" class="transition hover:text-current">بازی‌ها</a><a href="#categories" class="transition hover:text-current">دسته‌بندی‌ها</a><a href="#about" class="transition hover:text-current">درباره ما</a>
        </nav>
        <div class="flex items-center gap-2">
          <button @click="toggleTheme" class="surface flex h-10 w-10 items-center justify-center rounded-xl transition hover:-translate-y-0.5" :aria-label="dark ? 'حالت روشن' : 'حالت تاریک'"><Sun v-if="dark" :size="18"/><Moon v-else :size="18"/></button>
          <button @click="showAdmin = true; adminAuthed = false" class="hidden rounded-xl border px-4 py-2.5 text-xs font-bold transition hover:bg-zinc-100 dark:hover:bg-zinc-800 sm:block" :style="{borderColor:'var(--line)'}">پنل مدیریت</button>
          <button @click="mobileMenu = !mobileMenu" class="surface flex h-10 w-10 items-center justify-center rounded-xl lg:hidden"><Menu v-if="!mobileMenu"/><X v-else/></button>
        </div>
      </div>
      <div v-if="mobileMenu" class="border-t px-5 py-4 lg:hidden" :style="{borderColor:'var(--line)'}"><div class="flex flex-col gap-4 text-sm font-semibold"><a @click="mobileMenu=false" href="#home">خانه</a><a @click="mobileMenu=false" href="#games">بازی‌ها</a><a @click="mobileMenu=false" href="#categories">دسته‌بندی‌ها</a><button class="text-right" @click="showAdmin=true;mobileMenu=false">پنل مدیریت</button></div></div>
    </header>

    <main>
      <section v-if="!selectedGame" id="home" class="px-4 pt-6 sm:px-6 sm:pt-8">
        <div class="hero-grid relative mx-auto max-w-7xl overflow-hidden rounded-[30px] px-6 py-12 text-white sm:px-12 sm:py-16 lg:py-20">
          <div class="pointer-events-none absolute -left-16 top-0 h-80 w-80 rounded-full border border-white/10"></div><div class="pointer-events-none absolute -left-2 top-10 h-56 w-56 rounded-full border border-white/10"></div>
          <div class="relative z-10 max-w-2xl">
            <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-[11px] font-semibold text-zinc-200"><Sparkles :size="14"/> دنیای بازی، فقط چند کلیک با تو فاصله دارد</div>
            <h1 class="text-4xl font-black leading-[1.45] tracking-tight sm:text-5xl lg:text-[58px]">بازی بعدی‌ات را<br/><span class="text-zinc-400">اینجا پیدا کن.</span></h1>
            <p class="mt-5 max-w-xl text-sm leading-8 text-zinc-300 sm:text-base">ایران دانلود؛ مجموعه‌ای از بازی‌های جذاب کامپیوتر، معرفی‌های کاربردی و راهنمای دانلود در یک تجربه ساده و سریع.</p>
            <div class="mt-8 flex flex-wrap gap-3"><a href="#games" class="btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-extrabold">کشف بازی‌ها <ChevronLeft :size="17"/></a><a href="#categories" class="inline-flex items-center gap-2 rounded-xl border border-white/20 px-6 py-3.5 text-sm font-bold transition hover:bg-white/10">دسته‌بندی‌ها</a></div>
            <div class="mt-10 flex flex-wrap gap-x-8 gap-y-4 border-t border-white/10 pt-6">
              <div><div class="text-2xl font-black">{{ games.length }}+</div><div class="mt-1 text-[11px] text-zinc-400">عنوان بازی</div></div><div><div class="text-2xl font-black">{{ averageRating }}</div><div class="mt-1 text-[11px] text-zinc-400">میانگین امتیاز</div></div><div><div class="text-2xl font-black">۱۰۰٪</div><div class="mt-1 text-[11px] text-zinc-400">تمرکز روی بازی</div></div>
            </div>
          </div>
          <div class="absolute bottom-0 left-8 hidden h-[88%] w-[38%] items-end justify-center opacity-90 md:flex">
            <div class="relative mb-8 flex h-64 w-64 items-center justify-center rounded-[42%] border border-white/10 bg-white/[.04] shadow-[0_0_100px_rgba(255,255,255,.08)]"><div class="absolute h-48 w-48 rounded-full border border-white/10"></div><div class="absolute h-36 w-36 rounded-full border border-white/10"></div><Gamepad2 :size="112" :stroke-width="1" class="text-white/80"/><span class="absolute -right-4 top-4 rounded-2xl border border-white/10 bg-white/10 p-3"><Zap :size="21"/></span><span class="absolute -bottom-2 -left-4 rounded-2xl border border-white/10 bg-white/10 p-3"><Trophy :size="21"/></span></div>
          </div>
        </div>
      </section>

      <section v-if="!selectedGame" class="mx-auto grid max-w-7xl grid-cols-1 gap-3 px-4 py-6 sm:grid-cols-3 sm:px-6">
        <div class="surface flex items-center gap-4 rounded-2xl p-4"><div class="flex h-11 w-11 items-center justify-center rounded-xl bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-100"><ShieldCheck :size="21"/></div><div><div class="text-sm font-extrabold">معرفی شفاف</div><div class="mt-1 text-xs muted">اطلاعات و مشخصات هر بازی</div></div></div>
        <div class="surface flex items-center gap-4 rounded-2xl p-4"><div class="flex h-11 w-11 items-center justify-center rounded-xl bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-100"><MessageCircle :size="21"/></div><div><div class="text-sm font-extrabold">نظر کاربران</div><div class="mt-1 text-xs muted">تجربه و امتیازدهی به بازی‌ها</div></div></div>
        <div class="surface flex items-center gap-4 rounded-2xl p-4"><div class="flex h-11 w-11 items-center justify-center rounded-xl bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-100"><Zap :size="21"/></div><div><div class="text-sm font-extrabold">تجربه سریع</div><div class="mt-1 text-xs muted">طراحی سبک و سازگار با موبایل</div></div></div>
      </section>

      <section v-if="!selectedGame" id="categories" class="mx-auto max-w-7xl px-4 pb-8 pt-5 sm:px-6">
        <div class="mb-5 flex items-end justify-between"><div><div class="text-xs font-bold text-zinc-500">انتخاب بر اساس سلیقه</div><h2 class="mt-2 text-2xl font-black">دسته‌بندی بازی‌ها</h2></div><SlidersHorizontal class="muted" :size="21"/></div>
        <div class="no-scrollbar flex gap-2 overflow-x-auto pb-2">
          <button v-for="(category,i) in categories" :key="category" @click="activeCategory=category" class="shrink-0 rounded-xl border px-4 py-3 text-xs font-bold transition" :class="activeCategory===category ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900' : 'surface muted hover:text-current'" :style="activeCategory===category ? {} : {borderColor:'var(--line)'}">{{ category }}</button>
        </div>
      </section>

      <section v-if="!selectedGame" id="games" class="mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
          <div><div class="text-xs font-bold text-zinc-500">کتابخانه ایران دانلود</div><h2 class="mt-2 text-2xl font-black">بازی‌هایی برای کشف کردن</h2><p class="mt-2 text-xs muted">عنوان مورد علاقه‌ات را پیدا کن و جزئیاتش را ببین.</p></div>
          <div class="flex flex-col gap-2 sm:flex-row">
            <div class="surface flex h-11 items-center gap-2 rounded-xl px-3 sm:w-64"><Search :size="17" class="muted"/><input v-model="search" class="w-full bg-transparent text-xs outline-none" placeholder="جستجوی نام بازی..."/></div>
            <select v-model="sortBy" class="surface h-11 rounded-xl px-3 text-xs font-semibold" :style="{color:'inherit'}"><option value="popular">پیشنهاد ایران دانلود</option><option value="rating">بالاترین امتیاز</option><option value="name">نام بازی</option></select>
          </div>
        </div>
        <div v-if="filteredGames.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          <article v-for="game in visibleGames" :key="game.id" class="surface soft-shadow group overflow-hidden rounded-[22px] transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <button @click="openGame(game)" class="block w-full text-right">
              <div class="cover-art flex h-40 items-center justify-center bg-gradient-to-br text-6xl" :class="game.color"><span class="drop-shadow-lg transition duration-300 group-hover:scale-110">{{ game.icon }}</span><span v-if="game.featured" class="absolute right-3 top-3 rounded-lg border border-white/20 bg-black/25 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur">منتخب</span><span class="absolute bottom-3 left-3 rounded-lg bg-black/25 px-2 py-1 text-[10px] font-semibold text-white backdrop-blur">{{ game.platform }}</span></div>
              <div class="p-4">
                <div class="flex items-start justify-between gap-2"><div class="min-w-0"><h3 class="truncate text-[15px] font-black">{{ game.title }}</h3><p class="mt-1 truncate text-[11px] muted">{{ game.subtitle }}</p></div><span class="flex shrink-0 items-center gap-1 rounded-lg bg-amber-50 px-2 py-1 text-[11px] font-extrabold text-amber-700 dark:bg-amber-400/10 dark:text-amber-300"><Star :size="12" fill="currentColor"/>{{ Number(game.rating).toFixed(1) }}</span></div>
                <div class="mt-4 flex items-center justify-between border-t pt-3 text-[10px] muted" :style="{borderColor:'var(--line)'}"><span class="flex items-center gap-1"><HardDrive :size="12"/>{{ game.size }}</span><span class="flex items-center gap-1"><Download :size="12"/>{{ game.downloads }}</span></div>
              </div>
            </button>
            <div class="px-4 pb-4"><button @click="openGame(game)" class="btn-primary flex w-full items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-extrabold">مشاهده و دانلود <ArrowUpLeft :size="14"/></button></div>
          </article>
        </div>
        <div v-else class="surface rounded-2xl py-16 text-center"><Search class="mx-auto muted" :size="32"/><p class="mt-4 text-sm font-bold">بازی‌ای با این مشخصات پیدا نشد.</p><button @click="search='';activeCategory='همه بازی‌ها'" class="mt-3 text-xs font-bold underline">پاک کردن فیلترها</button></div>
        <div v-if="!showAllGames && !search && activeCategory==='همه بازی‌ها' && filteredGames.length>4" class="mt-7 text-center"><button @click="showAllGames=true" class="surface rounded-xl px-7 py-3 text-xs font-extrabold">مشاهده همه بازی‌ها <ChevronLeft class="mr-1 inline" :size="14"/></button></div>
      </section>

      <section v-if="!selectedGame" id="about" class="border-t px-4 py-14 sm:px-6" :style="{borderColor:'var(--line)',background:dark?'#151619':'#eceef1'}">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-8 md:flex-row md:items-center"><div class="max-w-xl"><div class="text-xs font-bold text-zinc-500">درباره IRDownload</div><h2 class="mt-2 text-2xl font-black">بازی خوب، تجربه خوب می‌خواهد.</h2><p class="mt-3 text-sm leading-8 muted">ایران دانلود با هدف ساخت یک مرجع مرتب و کاربردی برای کشف بازی‌های کامپیوتر طراحی شده است. اطلاعات هر عنوان، دسته‌بندی و تجربه کاربران در یک محیط ساده کنار هم قرار می‌گیرند.</p></div><a href="https://github.com/DeathAmir/IRDownload" target="_blank" rel="noreferrer" class="inline-flex w-fit items-center gap-2 rounded-xl border px-5 py-3 text-xs font-bold" :style="{borderColor:'var(--line)'}"><Github :size="17"/> مشاهده پروژه در گیت‌هاب</a></div>
      </section>
    </main>

    <footer class="px-4 py-7 sm:px-6"><div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 text-[11px] muted sm:flex-row"><div class="font-black tracking-wide">IRDOWNLOAD <span class="font-normal">| ایران دانلود</span></div><div>ساخته‌شده برای عاشقان بازی · © {{ new Date().getFullYear() }} IRDownload</div><div>نسخه 1.0 · نمای آزمایشی</div></div></footer>

    <Transition name="fade">
      <div v-if="selectedGame" class="fixed inset-0 z-50 flex items-start justify-center bg-[var(--page-bg)] p-0" @click.self="selectedGame=null">
        <div class="surface min-h-screen w-full max-w-none overflow-y-auto rounded-none">
          <div class="cover-art relative flex h-48 items-center justify-center bg-gradient-to-br text-7xl" :class="selectedGame.color"><span>{{ selectedGame.icon }}</span><button @click="selectedGame=null" class="absolute left-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-black/30 text-white backdrop-blur"><X :size="18"/></button></div>
          <div class="p-5 sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-3"><div><div class="text-[11px] font-bold text-zinc-500">{{ selectedGame.category }}</div><h2 class="mt-1 text-2xl font-black">{{ selectedGame.title }}</h2><p class="mt-1 text-xs muted">{{ selectedGame.subtitle }}</p></div><div class="flex items-center gap-1 rounded-xl bg-amber-50 px-3 py-2 text-sm font-black text-amber-700 dark:bg-amber-400/10 dark:text-amber-300"><Star :size="15" fill="currentColor"/>{{ Number(selectedGame.rating).toFixed(1) }}</div></div>
            <p class="mt-5 text-sm leading-8 muted">{{ selectedGame.description }}</p>
            <div class="mt-5 grid grid-cols-3 gap-2"><div class="surface rounded-xl p-3"><Monitor class="muted" :size="17"/><div class="mt-2 text-xs font-bold">{{ selectedGame.platform }}</div><div class="mt-1 text-[10px] muted">پلتفرم</div></div><div class="surface rounded-xl p-3"><HardDrive class="muted" :size="17"/><div class="mt-2 text-xs font-bold">{{ selectedGame.size }}</div><div class="mt-1 text-[10px] muted">حجم تقریبی</div></div><div class="surface rounded-xl p-3"><Download class="muted" :size="17"/><div class="mt-2 text-xs font-bold">{{ selectedGame.downloads }}</div><div class="mt-1 text-[10px] muted">دانلود نمایشی</div></div></div>
            <a :href="selectedGame.downloadUrl" @click="selectedGame.downloadUrl==='#' ? $event.preventDefault() : null" class="btn-primary mt-5 flex items-center justify-center gap-2 rounded-xl py-3.5 text-sm font-extrabold"><Download :size="17"/> دریافت بازی <span v-if="selectedGame.downloadUrl==='#'" class="text-[10px] font-medium opacity-70">(لینک هنوز تنظیم نشده)</span></a>
            <div class="mt-8 border-t pt-6" :style="{borderColor:'var(--line)'}"><div class="flex items-center justify-between"><h3 class="text-base font-black">دیدگاه کاربران</h3><span class="text-[11px] muted">{{ gameComments.length }} نظر</span></div>
              <div class="mt-4 rounded-2xl p-4" :style="{background:dark?'#222429':'#f4f4f5'}"><input v-model="commentName" maxlength="40" placeholder="نام شما (اختیاری)" class="mb-3 w-full rounded-xl border bg-transparent px-3 py-2.5 text-xs" :style="{borderColor:'var(--line)'}"/><div class="mb-3 flex items-center gap-2 text-xs"><span class="muted">امتیاز شما:</span><button v-for="n in 5" :key="n" @click="commentRating=n"><Star :size="17" :class="n<=commentRating?'text-amber-500':'text-zinc-400'" :fill="n<=commentRating?'currentColor':'none'"/></button></div><textarea v-model="commentText" maxlength="500" rows="3" placeholder="تجربه‌ات از این بازی رو بنویس..." class="w-full resize-none rounded-xl border bg-transparent p-3 text-xs" :style="{borderColor:'var(--line)'}"></textarea><button @click="addComment" :disabled="!commentText.trim()" class="btn-primary mt-3 rounded-xl px-5 py-2.5 text-xs font-bold disabled:opacity-40">ثبت دیدگاه</button></div>
              <div v-if="gameComments.length" class="mt-4 space-y-3"><div v-for="comment in gameComments" :key="comment.id" class="border-b pb-3 last:border-0" :style="{borderColor:'var(--line)'}"><div class="flex items-center justify-between"><div class="text-xs font-extrabold">{{ comment.name }}</div><div class="flex items-center gap-1 text-amber-500"><Star v-for="n in comment.rating" :key="n" :size="11" fill="currentColor"/></div></div><p class="mt-2 text-xs leading-6 muted">{{ comment.text }}</p><div class="mt-1 text-[10px] muted">{{ comment.date }}</div></div></div><div v-else class="py-6 text-center text-xs muted">هنوز دیدگاهی ثبت نشده؛ اولین نفر باش!</div>
            </div>
          </div>
        </div>
      </div>
    </Transition>

    <Transition name="fade">
      <div v-if="showAdmin" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/65 p-3 backdrop-blur-sm" @click.self="showAdmin=false">
        <div class="surface max-h-[94vh] w-full max-w-4xl overflow-y-auto rounded-[26px]">
          <div class="flex items-center justify-between border-b p-5" :style="{borderColor:'var(--line)'}"><div class="flex items-center gap-3"><div class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900"><LayoutDashboard :size="19"/></div><div><h2 class="font-black">مدیریت IRDownload</h2><p class="mt-1 text-[10px] muted">داشبورد آزمایشی محلی</p></div></div><button @click="showAdmin=false" class="surface flex h-9 w-9 items-center justify-center rounded-xl"><X :size="17"/></button></div>
          <div v-if="!adminAuthed" class="mx-auto max-w-sm px-6 py-12 text-center"><ShieldCheck class="mx-auto muted" :size="38"/><h3 class="mt-4 text-lg font-black">ورود مدیر</h3><p class="mt-2 text-xs leading-6 muted">برای مشاهده پنل آزمایشی رمز را وارد کن.</p><form class="mt-6" @submit.prevent="adminLogin"><input v-model="adminPassword" type="password" placeholder="رمز عبور آزمایشی" class="surface w-full rounded-xl px-4 py-3 text-sm" /><button class="btn-primary mt-3 w-full rounded-xl py-3 text-sm font-bold">ورود به پنل</button></form><p class="mt-4 text-[10px] muted">رمز نمایشی: irdownload-demo</p></div>
          <div v-else class="grid md:grid-cols-[190px_1fr]">
            <aside class="flex gap-2 border-b p-3 md:flex-col md:border-b-0 md:border-l" :style="{borderColor:'var(--line)'}"><button @click="adminTab='games'" class="flex items-center gap-2 rounded-xl px-3 py-3 text-xs font-bold" :class="adminTab==='games'?'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900':'muted'"><Gamepad :size="16"/> مدیریت بازی‌ها</button><button @click="adminTab='comments'" class="flex items-center gap-2 rounded-xl px-3 py-3 text-xs font-bold" :class="adminTab==='comments'?'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900':'muted'"><MessageCircle :size="16"/> مدیریت دیدگاه‌ها</button><button @click="adminAuthed=false" class="mt-auto flex items-center gap-2 rounded-xl px-3 py-3 text-xs font-bold text-red-500"><LogOut :size="16"/> خروج</button></aside>
            <div class="p-5 sm:p-7">
              <div v-if="adminTab==='games'"><div class="mb-5 flex items-center justify-between"><div><h3 class="text-lg font-black">بازی‌ها</h3><p class="mt-1 text-xs muted">{{ games.length }} عنوان در فهرست</p></div><span class="rounded-lg bg-zinc-100 px-3 py-2 text-xs font-bold text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">مدیریت محتوا</span></div>
                <form @submit.prevent="addGame" class="surface mb-6 grid gap-3 rounded-2xl p-4 sm:grid-cols-2"><div class="sm:col-span-2 text-sm font-extrabold">افزودن بازی جدید</div><input v-model="newGame.title" required placeholder="نام بازی" class="rounded-xl border bg-transparent px-3 py-2.5 text-xs" :style="{borderColor:'var(--line)'}"/><select v-model="newGame.category" class="rounded-xl border bg-transparent px-3 py-2.5 text-xs" :style="{borderColor:'var(--line)',color:'inherit'}"><option v-for="c in categories.slice(1)" :key="c">{{ c }}</option></select><input v-model="newGame.size" placeholder="حجم بازی (مثلاً 2 GB)" class="rounded-xl border bg-transparent px-3 py-2.5 text-xs" :style="{borderColor:'var(--line)'}"/><input v-model="newGame.downloadUrl" placeholder="لینک دانلود" dir="ltr" class="rounded-xl border bg-transparent px-3 py-2.5 text-xs" :style="{borderColor:'var(--line)'}"/><textarea v-model="newGame.description" placeholder="توضیحات بازی" rows="2" class="rounded-xl border bg-transparent px-3 py-2.5 text-xs sm:col-span-2" :style="{borderColor:'var(--line)'}"></textarea><button class="btn-primary flex items-center justify-center gap-2 rounded-xl py-3 text-xs font-bold sm:col-span-2"><Plus :size="15"/> افزودن به سایت</button></form>
                <div class="space-y-2"><div v-for="game in games" :key="game.id" class="surface flex items-center justify-between gap-3 rounded-xl p-3"><div class="flex min-w-0 items-center gap-3"><span class="text-2xl">{{ game.icon }}</span><div class="min-w-0"><div class="truncate text-xs font-extrabold">{{ game.title }}</div><div class="mt-1 text-[10px] muted">{{ game.category }} · {{ game.size }}</div></div></div><button @click="removeGame(game.id)" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30"><Trash2 :size="16"/></button></div></div>
              </div>
              <div v-else><div class="mb-5"><h3 class="text-lg font-black">مدیریت دیدگاه‌ها</h3><p class="mt-1 text-xs muted">دیدگاه‌های ثبت‌شده در این مرورگر</p></div><div v-if="comments.length" class="space-y-3"><div v-for="comment in comments" :key="comment.id" class="surface rounded-xl p-4"><div class="flex items-center justify-between gap-3"><div class="text-xs font-extrabold">{{ comment.name }} <span class="font-normal muted">· {{ games.find(g=>g.id===comment.gameId)?.title || 'بازی حذف‌شده' }}</span></div><button @click="hideComment(comment.id)" class="text-[10px] font-bold text-red-500">مخفی کردن</button></div><p class="mt-2 text-xs leading-6 muted">{{ comment.text }}</p><div class="mt-2 text-[10px] muted">{{ comment.date }} · امتیاز {{ comment.rating }}/5 · {{ comment.hidden?'مخفی':'نمایش' }}</div></div></div><div v-else class="surface rounded-xl py-12 text-center text-xs muted">هنوز دیدگاهی ثبت نشده است.</div></div>
              <div class="mt-7 flex flex-wrap justify-between gap-3 border-t pt-5" :style="{borderColor:'var(--line)'}"><p class="max-w-lg text-[10px] leading-5 muted">تغییرات فقط در حافظه مرورگر فعلی ذخیره می‌شوند و برای بازدیدکنندگان دیگر قابل مشاهده نیستند.</p><button @click="resetDemo" class="rounded-xl border px-4 py-2 text-[10px] font-bold text-red-500" :style="{borderColor:'var(--line)'}">بازنشانی داده‌های آزمایشی</button></div>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>
