<template>
  <div class="staff-layout">
    <StaffNavbar :floating="isFloating" />

    <main :style="mainStyle" class="main">
            <div v-if="isFramed" class="frame">
        <div class="frame-inner">
          <slot />
        </div>
      </div>
      <slot v-else />
    </main>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import StaffNavbar from '@/Components/StaffNavbar.vue'

const page = usePage()
const path = computed(() => page.url.split('?')[0])
const framedSegments = [
  '/request/new', '/requests/my', '/approvals', '/history', '/todo', '/inbound'
]
const isFramed = computed(() => framedSegments.some(s => path.value.includes(s)))
const isFormPage = isFramed
const isFloating = computed(() => !isFramed.value)
const bg2 = new URL('@/assets/bg2.png', import.meta.url).href

const mainStyle = computed(() =>
  isFramed.value
    ? {
        backgroundColor: 'var(--page-bg, #ffffff)',
        '--surface-bg': 'var(--surface, #ffffff)',
      }
    : {
        backgroundImage: `url(${bg2})`,
        backgroundSize: 'cover',
        backgroundPosition: 'center',
        backgroundRepeat: 'no-repeat',
        '--surface-bg': 'rgba(255,255,255,0.86)',
      }
)
</script>

<style scoped>
.staff-layout {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}
.main {
  flex: 1;
  padding: 24px;
  transition: background .3s ease;
}
:global(html.nav-fixed) .main {
  padding-top: calc(var(--nav-h) + var(--nav-gap) + env(safe-area-inset-top));
}
.frame {
  max-width: 1350px;
  margin: 16px auto 24px;
  padding: 10px;
  border-radius: 28px;
  background: linear-gradient(135deg, var(--frame-from, #b7e1cb), var(--frame-to, #e6d9a6));
  border: 1px solid rgba(15, 23, 42, .08);
  box-shadow: 0 10px 24px rgba(0,0,0,.08);
  height: var(--frame-h, calc(100vh - var(--nav-h) - var(--nav-gap) - 48px));
  overflow: hidden;
  display: flex;
  justify-content: center; 
  align-items: stretch;     
}
.frame-inner {
  flex: 1;
  max-width: 1200px;             
  width: 100%;                  
  border-radius: 20px;
   background: transparent !important;
  box-shadow: none !important;
  -webkit-backdrop-filter: blur(6px);
  backdrop-filter: blur(6px);
  padding: 9px;
  overflow: auto;
}
@media (max-width: 960px) {
  .frame { padding: 16px; border-radius: 22px; }
  .frame-inner { padding: 14px; border-radius: 16px; }
}
@media (max-width: 960px) {
  .frame { padding: 16px; border-radius: 22px; }
  .frame-inner { padding: 14px; border-radius: 16px; }
}
</style>
