<template>
  <header id="app-nav" class="nav-wra">
    <nav ref="navEl" :class="['nav-wrap', isFloating ? 'is-fixed' : 'is-static']">
          <div class="nav-left">
        <Link class="logo" :href="basePrefix">
          <img class="logo" src="@/assets/logo2.png" alt="logo" />
        </Link>
      </div>

      <div class="nav-center">
        <nav :class="['links', { open: menuOpen }]">
          <template v-if="isStaff">
            <Link class="link" :class="{active:isActive(`${basePrefix}/request/new`)}" :href="`${basePrefix}/request/new`">建立請購單</Link>
            <Link class="link" :class="{active:isActive(`${basePrefix}/requests/my`)}" :href="`${basePrefix}/requests/my`">我的申請</Link>
          </template>

          <template v-else-if="isReviewer">
            <Link class="link" :class="{active:isActive(`${basePrefix}/request/new`)}" :href="`${basePrefix}/request/new`">建立請購單</Link>
            <Link class="link" :class="{active:isActive(`${basePrefix}/requests/my`)}" :href="`${basePrefix}/requests/my`">我的申請</Link>
            <Link class="link" :class="{active:isActive(`${basePrefix}/approvals`)}"  :href="`${basePrefix}/approvals`">審核</Link>
            <Link class="link" :class="{active:isActive(`${basePrefix}/history`)}"    :href="`${basePrefix}/history`">查詢</Link>
          </template>

          <template v-else-if="isDeliver">
            <Link class="link" :class="{active:isActive(`${basePrefix}/approvals`)}" :href="`${basePrefix}/approvals`">審核</Link>
            <Link class="link" :class="{active:isActive(`${basePrefix}/todo`)}"      :href="`${basePrefix}/todo`">待發放列表</Link>
            <Link class="link" :class="{active:isActive(`${basePrefix}/inbound`)}"   :href="`${basePrefix}/inbound`">入貨資料</Link>
            <Link class="link" :class="{active:isActive(`${basePrefix}/history`)}"   :href="`${basePrefix}/history`">查詢</Link>
          </template>
        </nav>
      </div>
      <div class="nav-right" @click="toggleMenu(false)">
        <img class="avatar" src="@/assets/person.png" alt="person" />
        <span class="name">{{ displayName }}</span>
        <button class="logout" type="button" @click.stop="handleLogout">登出</button>
      </div>
            <button class="burger" @click="toggleMenu()" aria-label="menu">
        <span /><span /><span />
      </button>
    </nav>
  </header>
</template>

<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount, computed, watchEffect } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
const props = defineProps<{ floating?: boolean }>()
const page = usePage()
const isFloating = computed(() => {
  if (typeof props.floating === 'boolean') return props.floating
  const meta = (page.props as any)?.meta || {}
  return meta.navFloating !== false
})
watchEffect(() => {
  document.documentElement.classList.toggle('nav-fixed', isFloating.value)
})
const currentPath = computed(() => page.url) 
const isActive = (href: string) => currentPath.value.startsWith(href)
type Role = 'staff'|'reviewer'|'deliver'
const currentUser = ref<{ username:string; role:Role } | null>(
  JSON.parse(localStorage.getItem('currentUser') || 'null')
)
const role = computed<Role>(() => currentUser.value?.role ?? 'staff')
const isStaff    = computed(() => role.value === 'staff')
const isReviewer = computed(() => role.value === 'reviewer')
const isDeliver  = computed(() => role.value === 'deliver')
const basePrefix = computed(() => role.value === 'reviewer' ? '/home/reviewer' : role.value === 'deliver' ? '/home/deliver' : '/home')
const displayName = computed(() => currentUser.value?.username ?? 'staff')

const navEl = ref<HTMLElement | null>(null)
function setNavHeightVar() {
  const h = navEl.value?.offsetHeight ?? 0
  document.documentElement.style.setProperty('--nav-h', `${h}px`)
}
onMounted(() => { setNavHeightVar(); window.addEventListener('resize', setNavHeightVar) })
onBeforeUnmount(() => window.removeEventListener('resize', setNavHeightVar))
const menuOpen = ref(false)
const toggleMenu = (val?: boolean) => { menuOpen.value = typeof val === 'boolean' ? val : !menuOpen.value }
function handleLogout() {
  localStorage.removeItem('currentUser')
  router.visit('/login')
}
</script>

<style scoped>
:root{
  --brand-1:#2c7a7b; --brand-2:#2d8659; --brand-3:#1f3b4d; --text-2:#e6f2ef;
  --nav-gap:16px; --nav-h:88px; --nav-max:1200px;
}
.nav-wra{ background:#fff; }
:global(html.nav-fixed) main{
  padding-top: calc(var(--nav-h) + var(--nav-gap) + env(safe-area-inset-top));
}
.nav-wrap{
  width: min(var(--nav-max), 92vw);
  left: 50%; transform: translateX(-50%);
  margin: 20px 0 0; position: relative;
  display:flex; align-items:center; justify-content:space-between;
  padding: 0 16px;
  background: linear-gradient(90deg, rgba(45,134,89,.75), rgba(44,122,123,.55));
  backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
  border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,.12); z-index:999;
}
.is-fixed{ position:fixed; top:20px; width:1400px; }
.is-static{ position:relative; width:1400px; }
.nav-left .logo{ height:80px; width:auto; }
.nav-center{ display:flex; gap:40px; }
.nav-right{ display:flex; align-items:center; gap:18px; color:#fff; }
.links{ display:flex; gap:30px; justify-content:center; align-items:center; }
.link{
  position:relative; text-decoration:none; color:var(--text-2);
  font-weight:700; font-size: clamp(17px, 1.4vw, 20px); opacity:.9;
  transition: color .25s ease, transform .2s ease; padding:8px 0;
}
.link:hover{
  opacity:1; transform:scale(1.08);
  background: linear-gradient(90deg, #fff 0%, #e0ffef 100%);
  -webkit-background-clip:text; -webkit-text-fill-color:transparent;
}
.link::after{
  content:""; position:absolute; left:0; bottom:-8px; width:0; height:3px;
  background: linear-gradient(90deg, #e6f2ef, #ffffff); border-radius:3px;
  transition:width .3s ease;
}
.link:hover::after{ width:100%; }
.active{ color:#fff; transform:scale(1.06); }
.active::after{ width:100%; background:#fff; }
.avatar{ width:40px; height:40px; border-radius:50%;
  background: rgba(255,255,255,.22);
  box-shadow:0 0 0 2px rgba(255,255,255,.3) inset;
  object-fit:cover; }
.name{ font-weight:700; font-size:22px; }
.logout{
  border:1.5px solid #fff; background:transparent; padding:8px 20px;
  border-radius:999px; font-size:16px; font-weight:600; color:#fff;
  cursor:pointer; transition:all .25s;
}
.logout:hover{ background: rgba(255,255,255,.25); }
.burger{ display:none; width:40px; height:34px; background:transparent; border:0; cursor:pointer; }
.burger span{ display:block; height:3px; margin:7px 0; background:#fff; border-radius:2px; }

@media (max-width: 900px){
  .burger{ display:block; }
  .links{
    position: absolute; top: calc(100% + 8px); left: 0; right: 0;
    background: linear-gradient(180deg, rgba(44,122,123,.97), rgba(45,134,89,.97));
    border: 1px solid rgba(255,255,255,.2);
    display: none; flex-direction: column; gap: 18px; padding: 18px 22px; border-radius: 12px;
  }
  .links.open{ display:flex; }
  .logout{ padding:6px 14px; font-size:14px; }
  .nav-center a, .link{ font-size:18px; }
}
</style>
