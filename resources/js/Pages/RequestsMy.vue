<template>
  <section class="wrap">
    <div class="list" v-if="myItems.length">
      <article v-for="item in myItems" :key="item.id" class="card">
        <div class="row">
          <div class="cell">
            <div class="label">領用日期</div>
            <div class="value">{{ item.requestDate }}</div>
          </div>

          <div class="cell">
            <div class="label">申請人</div>
            <div class="value">{{ item.requester }}</div>
          </div>

          <div class="cell">
            <div class="label">領用人</div>
            <div class="value">{{ item.receiver }}</div>
          </div>

          <div class="cell">
            <div class="label">送出時間</div>
            <div class="value">{{ item.submittedAt }}</div>
          </div>

          <div class="cell">
            <div class="label">狀態</div>
            <span
              class="badge"
              :class="{
                pending: item.status === 'pending',
                passed: item.status === 'passed',
                rejected: item.status === 'rejected'
              }"
            >
              {{ statusText(item) }}
            </span>
          </div>

          <div class="ops">
            <button class="link-btn" @click="toggle(item)">
              {{ expanded.has(item.id) ? '收合' : '詳細' }}
            </button>
          </div>
        </div>

        <transition name="fade">
          <div v-if="expanded.has(item.id)" class="detail">
            <div class="grid">
              <div class="field">
                <div class="f-label">領用單位</div>
                <div class="f-val">{{ item.dept }}</div>
              </div>
              <div class="field">
                <div class="f-label">用途</div>
                <div class="f-val">{{ item.purpose }}</div>
              </div>
              <div class="field">
                <div class="f-label">類別</div>
                <div class="f-val">{{ item.category }}</div>
              </div>
              <div class="field">
                <div class="f-label">品名</div>
                <div class="f-val">{{ item.item }}</div>
              </div>
              <div class="field">
                <div class="f-label">尺寸</div>
                <div class="f-val">{{ item.size }}</div>
              </div>
              <div class="field">
                <div class="f-label">數量</div>
                <div class="f-val">{{ item.qty }}</div>
              </div>

              <div class="field" v-if="item.status !== 'pending'">
                <div class="f-label">審核時間</div>
                <div class="f-val">{{ item.decidedAt || '-' }}</div>
              </div>
              <div class="field" v-if="item.status === 'rejected'">
                <div class="f-label">退回原因</div>
                <div class="f-val">{{ item.rejectReason || '—' }}</div>
              </div>
            </div>
          </div>
        </transition>
      </article>
    </div>

    <div v-else class="empty">
      <img class="empty-illust" src="@/assets/empty-box.png" alt="" />
      <div class="empty-title">目前尚無申請資料</div>
      <div class="empty-sub">您可以先到「建立請購單」提出申請</div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import StaffLayout from '@/Layouts/StaffLayout.vue'
defineOptions({ layout: StaffLayout })

type Status = 'pending' | 'passed' | 'rejected'
type MyItem = {
  id: number
  requestDate: string
  requester: string
  receiver: string
  submittedAt: string
  status: Status
  dept?: string
  purpose?: string
  category?: string
  item?: string
  size?: string
  qty?: number
  decidedAt?: string
  rejectReason?: string
}

/** ---- 假資料 ---- */
const items = ref<MyItem[]>([
  // staff
  // { id: 1,  requestDate: '2025/09/13', requester: 'staff',  receiver: '小陳', submittedAt: '2025/09/13 16:45', status: 'pending',  dept: 'HQ 總務課', purpose: '部門日常消耗', category: '筆類',   item: '_1_原子筆',     size: '藍',   qty: 10 },
  // { id: 2,  requestDate: '2025/09/12', requester: 'staff',  receiver: '小李', submittedAt: '2025/09/12 09:12', status: 'pending',  dept: 'HQ 總務課', purpose: '—',         category: '筆類',   item: '_1_原子筆',     size: '黑',   qty: 5  },
  // { id: 4,  requestDate: '2025/09/10', requester: 'staff',  receiver: '小林', submittedAt: '2025/09/10 10:10', status: 'rejected', dept: '研發部',   purpose: '專案會議',   category: '白板筆', item: '紅色白板筆',     size: '細字', qty: 12, decidedAt: '2025/09/10 12:00', rejectReason: '數量需調整' },
  // { id: 5,  requestDate: '2025/09/09', requester: 'staff',  receiver: '小張', submittedAt: '2025/09/09 15:30', status: 'pending',  dept: '行銷部',   purpose: '展場活動',   category: '紙張',   item: 'A4 影印紙',     size: '500張/包', qty: 4  },
  // { id: 9,  requestDate: '2025/09/05', requester: 'staff',  receiver: '小鄭', submittedAt: '2025/09/05 16:25', status: 'pending',  dept: '總經辦',   purpose: '會議簡報',   category: '標籤貼', item: '分類標籤',       size: '多色', qty: 50 },
  // { id: 10, requestDate: '2025/09/04', requester: 'staff',  receiver: '小方', submittedAt: '2025/09/04 08:55', status: 'pending',  dept: '資訊部',   purpose: '文件管理',   category: '活頁夾', item: '2孔活頁夾',      size: 'A4',  qty: 8  },
  // { id: 11, requestDate: '2025/09/03', requester: 'staff',  receiver: '小陳', submittedAt: '2025/09/03 14:05', status: 'pending',  dept: '工程部',   purpose: '施工紀錄',   category: '標記筆', item: '螢光筆',         size: '黃色', qty: 25 },
  // { id: 12, requestDate: '2025/09/02', requester: 'staff',  receiver: '小高', submittedAt: '2025/09/02 09:35', status: 'pending',  dept: '業務部',   purpose: '合約簽署',   category: '檔案袋', item: '牛皮紙檔案袋',   size: '大號', qty: 40 },
  // { id: 15, requestDate: '2025/09/08', requester: 'staff',  receiver: '小呂', submittedAt: '2025/09/08 15:40', status: 'passed',   dept: '品保部',   purpose: '表單歸檔',   category: '資料夾', item: '透明資料夾',     size: 'A4',  qty: 20, decidedAt: '2025/09/08 17:20' },
  // // review
  // { id: 3,  requestDate: '2025/09/11', requester: 'review', receiver: '小王', submittedAt: '2025/09/11 14:20', status: 'passed',   dept: '人資部',   purpose: '新人訓練',   category: '筆記本', item: 'A5 筆記本',      size: '32K', qty: 20, decidedAt: '2025/09/11 16:00' },
  // { id: 8,  requestDate: '2025/09/06', requester: 'review', receiver: '小周', submittedAt: '2025/09/06 13:50', status: 'pending',  dept: '財務部',   purpose: '會計文件',   category: '裝訂用品', item: '釘書針',       size: '小號', qty: 15 },
  // { id: 13, requestDate: '2025/09/14', requester: 'review', receiver: '小何', submittedAt: '2025/09/14 10:10', status: 'rejected', dept: '總務課',   purpose: '日常補充',   category: '筆類',   item: '中性筆',         size: '0.5', qty: 12, decidedAt: '2025/09/14 12:30', rejectReason: '請改由倉庫領取' },
  // { id: 14, requestDate: '2025/09/15', requester: 'review', receiver: '小許', submittedAt: '2025/09/15 11:20', status: 'passed',   dept: 'RDC-1',    purpose: '盤點標示',   category: '標籤貼', item: '分類標籤',       size: '多色', qty: 60, decidedAt: '2025/09/15 13:05' },
  // { id: 16, requestDate: '2025/09/16', requester: 'review', receiver: '小吳', submittedAt: '2025/09/16 09:18', status: 'rejected', dept: '工程部',   purpose: '工地文件',   category: '檔案袋', item: '牛皮紙檔案袋',   size: '中號', qty: 30, decidedAt: '2025/09/16 11:00', rejectReason: '數量超出上限' },
  // { id: 17, requestDate: '2025/09/17', requester: 'review', receiver: '小曾', submittedAt: '2025/09/17 14:45', status: 'pending',  dept: '資訊部',   purpose: '專案歸檔',   category: '活頁夾', item: '4孔活頁夾',      size: 'A4',  qty: 10 },
  // { id: 18, requestDate: '2025/09/18', requester: 'review', receiver: '小蔡', submittedAt: '2025/09/18 08:55', status: 'passed',   dept: '採購部',   purpose: '合約彙整',   category: '資料夾', item: '壓條資料夾',     size: 'A4',  qty: 35, decidedAt: '2025/09/18 10:10' },
  // { id: 19, requestDate: '2025/09/05', requester: 'review', receiver: '小簡', submittedAt: '2025/09/05 10:22', status: 'rejected', dept: '財務部',   purpose: '稅務文件',   category: '印章',   item: '自動章',         size: '中型', qty: 1,  decidedAt: '2025/09/05 11:00', rejectReason: '請改用共用章' },
  // { id: 20, requestDate: '2025/09/03', requester: 'review', receiver: '小連', submittedAt: '2025/09/03 09:01', status: 'pending',  dept: '人資部',   purpose: '教育訓練',   category: '紙張',   item: 'A3 影印紙',     size: '500張/包', qty: 2 },
])

const page = usePage()
const username = computed<string>(() => {
  const pUser = (page.props as any)?.user
  if (pUser?.username) return pUser.username as string
  try {
    const local = JSON.parse(localStorage.getItem('currentUser') || 'null')
    if (local?.username) return local.username as string
  } catch {}
  return 'staff' 
})

const myItems = computed(() =>
  items.value
    .filter(i => i.requester === username.value)
    .slice()
    .sort((a, b) => toTime(b.submittedAt) - toTime(a.submittedAt))
)

/** 展開/收合 */
const expanded = reactive(new Set<number>())
function toggle(it: MyItem) {
  expanded.has(it.id) ? expanded.delete(it.id) : expanded.add(it.id)
}

/** 狀態文字 */
function statusText(it: MyItem) {
  switch (it.status) {
    case 'pending':  return '審查中'
    case 'passed':   return '已通過'
    case 'rejected': return '已退回'
  }
}

function toTime(s: string): number {
  const t = s.trim()
  const [date, time] = t.split(' ')
  const [y, m, d] = date.split('/').map(n => parseInt(n, 10))
  if (!time) return new Date(y, m - 1, d).getTime()
  const [hh, mm] = time.split(':').map(n => parseInt(n, 10))
  return new Date(y, m - 1, d, hh || 0, mm || 0).getTime()
}
</script>

<style scoped>
.wrap { --scale: 1.28; }
.wrap{
  max-width: 1120px;
  margin: 20px auto;
  padding: 0 16px;
}
.page-title{
  margin: 0 0 8px;
  font-size: calc(22px * var(--scale));
  font-weight: 800;
}

.card{
  background:#fff;
  border: 1px solid #eef2f6;
  border-radius: 14px;
  box-shadow: 0 10px 24px rgba(2,6,23,.06);
  padding: calc(16px * var(--scale)) calc(18px * var(--scale));
  margin: calc(14px * var(--scale) * .8) 0;
}
.row{
  display: grid;
  grid-template-columns: 180px 1fr 1fr 260px 140px auto;
  gap: calc(14px * var(--scale));
  align-items: center;
}

.cell .label{
  color:#64748b;
  font-size: calc(12px * var(--scale));
  margin-bottom: calc(4px * var(--scale));
  font-weight: 700;
  letter-spacing: .2px;
}
.cell .value{
  font-weight: 800;
  font-size: calc(14px * var(--scale));
}
.badge{
  display:inline-block;
  padding: calc(4px * var(--scale)) calc(12px * var(--scale));
  border-radius:999px;
  font-size: calc(12px * var(--scale));
  font-weight: 800;
}
.badge.pending{  background:#e6f7f0; color:#137a51; }
.badge.passed{   background:#daf5e5; color:#0f6a44; }
.badge.rejected{ background:#ffe7e7; color:#b4232c; }
.ops{
  display:flex; gap: calc(10px * var(--scale)); justify-content:flex-end;
}
.link-btn{
  background:none; border:none; color:#0f766e; cursor:pointer;
  font-weight: 900;
  font-size: calc(14px * var(--scale));
}
.detail{
  margin-top: calc(12px * var(--scale));
  padding-top: calc(12px * var(--scale));
  border-top:1px dashed #e2e8f0;
}
.detail .grid{
  display:grid;
  grid-template-columns: repeat(3, 1fr);
  gap: calc(12px * var(--scale));
}
.field .f-label{
  color:#64748b;
  font-size: calc(12px * var(--scale));
  margin-bottom: calc(4px * var(--scale));
  font-weight: 700;
}
.field .f-val{
  font-weight: 800;
  font-size: calc(14px * var(--scale));
}

.fade-enter-active, .fade-leave-active{ transition: opacity .18s ease; }
.fade-enter-from, .fade-leave-to{ opacity:0; }
.empty{
  margin: calc(24px * var(--scale)) 0;
  padding: calc(32px * var(--scale)) calc(20px * var(--scale));
  border: 1px dashed #e2e8f0;
  background: #f8fafc;
  border-radius: 14px;
  text-align: center;
  color: #64748b;
}
.empty-illust{
  width: calc(72px * var(--scale));
  height: calc(72px * var(--scale));
  opacity: .7;
  margin-bottom: calc(10px * var(--scale));
}
.empty-title{
  font-weight: 900;
  color: #0f172a;
  font-size: calc(16px * var(--scale));
}
.empty-sub{
  font-size: calc(13px * var(--scale));
  margin-top: calc(4px * var(--scale));
}
@media (max-width: 980px){
  .row{ grid-template-columns: 1fr 1fr; }
  .ops{ grid-column: 1 / -1; justify-content:flex-start; }
  .detail .grid{ grid-template-columns: 1fr 1fr; }
}
@media (max-width: 640px){
  .detail .grid{ grid-template-columns: 1fr; }
}
</style>
