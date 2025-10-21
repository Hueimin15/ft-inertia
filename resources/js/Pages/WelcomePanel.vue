<template>
  <section class="welcome-panel">
    <div class="quick-actions">
      <template v-if="role === 'staff'">
        <Link class="qa" href="/home/request/new?tab=ppe" aria-label="前往防護具請領">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <path fill="#2d8659" d="M22 6h-4a2 2 0 0 0-2 2v10l-6 8v26a4 4 0 0 0 4 4h16V6h-8Z"/>
              <path fill="#2d8659" d="M46 6h-4a8 8 0 0 0-8 8v42h16a4 4 0 0 0 4-4V26l-6-8V8a2 2 0 0 0-2-2Z"/>
              <rect x="12" y="34" width="40" height="4" rx="2" fill="#195b3a"/>
              <rect x="12" y="42" width="40" height="4" rx="2" fill="#195b3a"/>
            </svg>
          </div>
          <span class="qa-title">防護具請領</span>
        </Link>

        <Link class="qa" href="/home/request/new?tab=stationery" aria-label="前往文具請領">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <path fill="#195b3a" d="M42.5 9.5 54.5 21.5l-4 4-12-12 4-4z"/>
              <path fill="#2d8659" d="M10 46l22.5-22.5 12 12L22 58H10V46z"/>
              <path fill="#e5f3ec" d="M10 58l12-12v12H10z"/>
              <rect x="26" y="40" width="12" height="4" transform="rotate(45 32 42)" fill="#195b3a"/>
            </svg>
          </div>
          <span class="qa-title">文具請領</span>
        </Link>

        <Link class="qa" href="/home/request/new?tab=sewing" aria-label="前往針車零件請領">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <path fill="#2d8659" d="M28 6h8l1.3 6.2a18 18 0 0 1 5.6 2.3L49 11l5.7 5.7-3.6 6.1c.8 1.8 1.3 3.7 1.6 5.7L59 30v8l-6.2 1.3a18 18 0 0 1-2.3 5.6l3.5 5.1L48.3 56l-6.1-3.6a18 18 0 0 1-5.7 1.6L34 60h-8l-1.3-6.2a18 18 0 0 1-5.6-2.3L15 53l-5.7-5.7 3.6-6.1a18 18 0 0 1-1.6-5.7L6 38v-8l6.2-1.3a18 18 0 0 1 2.3-5.6L11 17l5.7-5.7 6.1 3.6c1.8-.8 3.7-1.3 5.7-1.6L28 6Z"/>
              <circle cx="32" cy="32" r="10" fill="#195b3a"/>
            </svg>
          </div>
          <span class="qa-title">針車零件請領</span>
        </Link>
      </template>

      <!-- reviewer -->
      <template v-else-if="role === 'reviewer'">
        <Link class="qa" href="/home/reviewer/approvals" aria-label="前往審核清單">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <rect x="12" y="10" width="40" height="44" rx="6" fill="#e5f3ec"/>
              <rect x="20" y="20" width="24" height="4" rx="2" fill="#195b3a"/>
              <rect x="20" y="30" width="24" height="4" rx="2" fill="#195b3a"/>
              <rect x="20" y="40" width="16" height="4" rx="2" fill="#195b3a"/>
              <path d="m18 30 3 3 6-6" stroke="#2d8659" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <span class="qa-title">審核</span>
        </Link>

        <Link class="qa" href="/home/reviewer/history" aria-label="前往歷史查詢">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <circle cx="28" cy="28" r="14" fill="#e5f3ec" stroke="#2d8659" stroke-width="4"/>
              <path d="M40 40 L54 54" stroke="#195b3a" stroke-width="5" stroke-linecap="round"/>
            </svg>
          </div>
          <span class="qa-title">查詢</span>
        </Link>
      </template>

      <template v-else-if="role === 'deliver'">
        <Link class="qa" href="/home/deliver/approvals" aria-label="前往審核清單">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <rect x="12" y="10" width="40" height="44" rx="6" fill="#e5f3ec"/>
              <rect x="20" y="20" width="24" height="4" rx="2" fill="#195b3a"/>
              <rect x="20" y="30" width="24" height="4" rx="2" fill="#195b3a"/>
              <rect x="20" y="40" width="16" height="4" rx="2" fill="#195b3a"/>
              <path d="m18 30 3 3 6-6" stroke="#2d8659" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <span class="qa-title">審核</span>
        </Link>

        <Link class="qa" href="/home/deliver/todo" aria-label="前往待發放列表">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <rect x="8" y="16" width="48" height="36" rx="6" fill="#e5f3ec"/>
              <rect x="16" y="24" width="32" height="4" rx="2" fill="#195b3a"/>
              <rect x="16" y="32" width="24" height="4" rx="2" fill="#195b3a"/>
              <rect x="16" y="40" width="18" height="4" rx="2" fill="#195b3a"/>
            </svg>
          </div>
          <span class="qa-title">待發放列表</span>
        </Link>

        <Link class="qa" href="/home/deliver/inbound" aria-label="前往入貨資料">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <path d="M8 30h48v20a6 6 0 0 1-6 6H14a6 6 0 0 1-6-6V30z" fill="#e5f3ec"/>
              <path d="M20 18h24v8H20z" fill="#2d8659"/>
              <path d="M24 34h16v4H24zM24 42h10v4H24z" fill="#195b3a"/>
            </svg>
          </div>
          <span class="qa-title">入貨資料</span>
        </Link>

        <Link class="qa" href="/home/deliver/history" aria-label="前往歷史查詢">
          <div class="qa-icon">
            <svg viewBox="0 0 64 64" class="svg" aria-hidden="true">
              <circle cx="28" cy="28" r="14" fill="#e5f3ec" stroke="#2d8659" stroke-width="4"/>
              <path d="M40 40 L54 54" stroke="#195b3a" stroke-width="5" stroke-linecap="round"/>
            </svg>
          </div>
          <span class="qa-title">查詢</span>
        </Link>
      </template>
    </div>
  </section>
</template>

<script setup lang="ts">
import StaffLayout from '@/Layouts/StaffLayout.vue'
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineOptions({ layout: StaffLayout })
const page = usePage()
type Role = 'staff'|'reviewer'|'deliver'
const role = computed<Role>(() => {
  const fromServer = (page.props as any)?.user?.role as Role | undefined
  if (fromServer) return fromServer
  try {
    const ls = JSON.parse(localStorage.getItem('currentUser') || 'null')
    if (ls?.role) return ls.role
  } catch {}
  return 'staff'
})
</script>

<style scoped>
.welcome-panel {
  position: absolute;
  bottom: 40%;
  left: 50%;
  transform: translateX(-50%);
  width: 100%;
  display: flex;
  justify-content: center;
  pointer-events: none;
}
.quick-actions { display: flex; gap: 70px; pointer-events: auto; flex-wrap: wrap; }

.qa{
  width: 250px; height: 230px;
  display:flex; flex-direction:column; align-items:center; justify-content:center;
  border-radius:16px; text-decoration:none; color:#0f172a;
  background: rgba(255,255,255,.86); backdrop-filter: blur(8px);
  border:1px solid rgba(15,23,42,.08); box-shadow:0 10px 24px rgba(0,0,0,.08);
  transition: transform .18s ease, box-shadow .2s ease;
}
.qa:hover{ transform: translateY(-4px); box-shadow:0 14px 28px rgba(0,0,0,.12); }

.qa-icon{ display:grid; place-items:center; margin-bottom:12px; }
.svg{ width:90px; height:90px; display:block; }
.qa-title{ font-weight:800; font-size:25px; letter-spacing:.02em; }

@media (max-width: 900px){
  .quick-actions { gap: 20px; }
  .qa { width: 168px; height: 152px; }
  .svg { width: 50px; height: 50px; }
}
@media (max-width: 640px){
  .welcome-panel { bottom: 6%; }
  .quick-actions { justify-content: center; gap: 16px; }
  .qa { width: 46vw; max-width: 220px; min-width: 150px; }
}
</style>
