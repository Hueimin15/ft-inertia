<template>
  <section class="wrap">
    <div class="list" v-if="items.length">
      <article v-for="item in items" :key="item.id" class="card">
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
                pending: item.status === 'ready',
                passed: item.status === 'delivered',
              }"
            >
              {{ statusText(item.status) }}
            </span>
          </div>

          <div class="ops">
            <button class="link-btn" @click="toggle(item)">
              {{ expanded.has(item.id) ? '收合' : '詳細' }}
            </button>
            <button
              class="btn pass"
              :disabled="item.status !== 'ready'"
              @click="confirmDeliver(item)"
            >
              確認發放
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
                <div class="f-val">{{ item.purpose || '—' }}</div>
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
                <div class="f-val">{{ item.size || '-' }}</div>
              </div>
              <div class="field">
                <div class="f-label">數量</div>
                <div class="f-val">{{ item.qty }}</div>
              </div>

              <div class="field" v-if="item.status === 'delivered'">
                <div class="f-label">發放時間</div>
                <div class="f-val">{{ item.deliveredAt || '-' }}</div>
              </div>
            </div>
          </div>
        </transition>
      </article>
    </div>

    <div v-else class="empty">
      <img class="empty-illust" src="@/assets/empty-box.png" alt="" />
      <div class="empty-title">目前尚無需審核資料</div>
      <div class="empty-sub">當有項目待發放時，會顯示在此清單</div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import StaffLayout from '@/Layouts/StaffLayout.vue'
defineOptions({ layout: StaffLayout })
type DeliverStatus = 'ready' | 'delivered'
type DeliverItem = {
  id: number
  requestDate: string
  requester: string
  receiver: string
  submittedAt: string
  status: DeliverStatus

  dept?: string
  purpose?: string
  category?: string
  item?: string
  size?: string
  qty?: number

  deliveredAt?: string
}

/** 假資料 */
const items = ref<DeliverItem[]>([
  // {
  //   id: 101,
  //   requestDate: '2025/09/13',
  //   requester: 'staff',
  //   receiver: '小陳',
  //   submittedAt: '2025/09/13 16:45',
  //   status: 'ready',
  //   dept: 'HQ 總務課',
  //   purpose: '部門日常消耗',
  //   category: '筆類',
  //   item: '_1_原子筆',
  //   size: '藍',
  //   qty: 10,
  // },
  // {
  //   id: 102,
  //   requestDate: '2025/09/12',
  //   requester: 'staff',
  //   receiver: '小李',
  //   submittedAt: '2025/09/12 09:12',
  //   status: 'ready',
  //   dept: 'HQ 總務課',
  //   purpose: '—',
  //   category: '筆類',
  //   item: '_1_原子筆',
  //   size: '黑',
  //   qty: 5,
  // },
  // {
  //   id: 103,
  //   requestDate: '2025/09/11',
  //   requester: 'staff',
  //   receiver: '小王',
  //   submittedAt: '2025/09/11 14:20',
  //   status: 'ready',
  //   dept: '人資部',
  //   purpose: '新人訓練',
  //   category: '筆記本',
  //   item: 'A5 筆記本',
  //   size: '32K',
  //   qty: 20,
  // },
  // {
  //   id: 104,
  //   requestDate: '2025/09/10',
  //   requester: 'staff',
  //   receiver: '小林',
  //   submittedAt: '2025/09/10 10:10',
  //   status: 'ready',
  //   dept: '研發部',
  //   purpose: '專案會議',
  //   category: '白板筆',
  //   item: '紅色白板筆',
  //   size: '細字',
  //   qty: 12,
  // },
  // {
  //   id: 105,
  //   requestDate: '2025/09/09',
  //   requester: 'staff',
  //   receiver: '小張',
  //   submittedAt: '2025/09/09 15:30',
  //   status: 'delivered',
  //   dept: '行銷部',
  //   purpose: '展場活動',
  //   category: '紙張',
  //   item: 'A4 影印紙',
  //   size: '500張/包',
  //   qty: 4,
  //   deliveredAt: '2025/09/10 09:05',
  // },
  // {
  //   id: 106,
  //   requestDate: '2025/09/08',
  //   requester: 'staff',
  //   receiver: '小劉',
  //   submittedAt: '2025/09/08 09:45',
  //   status: 'ready',
  //   dept: '採購部',
  //   purpose: '日常文件',
  //   category: '印章',
  //   item: '自動章',
  //   size: '小型',
  //   qty: 2,
  // },
  // {
  //   id: 107,
  //   requestDate: '2025/09/07',
  //   requester: 'staff',
  //   receiver: '小吳',
  //   submittedAt: '2025/09/07 11:15',
  //   status: 'ready',
  //   dept: '品保部',
  //   purpose: '檢驗報告',
  //   category: '資料夾',
  //   item: '透明資料夾',
  //   size: 'A4',
  //   qty: 30,
  // },
  // {
  //   id: 108,
  //   requestDate: '2025/09/06',
  //   requester: 'staff',
  //   receiver: '小周',
  //   submittedAt: '2025/09/06 13:50',
  //   status: 'ready',
  //   dept: '財務部',
  //   purpose: '會計文件',
  //   category: '裝訂用品',
  //   item: '釘書針',
  //   size: '小號',
  //   qty: 15,
  // },
  // {
  //   id: 109,
  //   requestDate: '2025/09/05',
  //   requester: 'staff',
  //   receiver: '小鄭',
  //   submittedAt: '2025/09/05 16:25',
  //   status: 'ready',
  //   dept: '總經辦',
  //   purpose: '會議簡報',
  //   category: '標籤貼',
  //   item: '分類標籤',
  //   size: '多色',
  //   qty: 50,
  // },
  // {
  //   id: 110,
  //   requestDate: '2025/09/04',
  //   requester: 'staff',
  //   receiver: '小方',
  //   submittedAt: '2025/09/04 08:55',
  //   status: 'ready',
  //   dept: '資訊部',
  //   purpose: '文件管理',
  //   category: '活頁夾',
  //   item: '2孔活頁夾',
  //   size: 'A4',
  //   qty: 8,
  // },
])

const expanded = reactive(new Set<number>())

function toggle(it: DeliverItem) {
  expanded.has(it.id) ? expanded.delete(it.id) : expanded.add(it.id)
}

function confirmDeliver(it: DeliverItem) {
  if (it.status !== 'ready') return
  it.status = 'delivered'
  it.deliveredAt = new Date().toLocaleString()
}

function statusText(s: DeliverStatus) {
  return s === 'ready' ? '待發放' : '已發放'
}
</script>

<style scoped>
.wrap {
  max-width: 1120px;
  margin: 20px auto;
  padding: 0 16px;
}
.page-title {
  margin: 0 0 12px;
  font-size: 28px;
  font-weight: 900;
  color: #0f172a;
  letter-spacing: 0.5px;
}
.card {
  background: #fff;
  border: 1px solid #eef2f6;
  border-radius: 14px;
  box-shadow: 0 10px 24px rgba(2, 6, 23, 0.06);
  padding: 20px 22px;
  margin: 20px 0;
}
.row {
  display: grid;
  grid-template-columns: 180px 1fr 1fr 220px 120px auto;
  gap: 16px;
  align-items: center;
}
.cell .label {
  color: #64748b;
  font-size: 15px;
  margin-bottom: 4px;
  font-weight: 700;
}

.cell .value {
  font-size: 17px;
  font-weight: 800;
  color: #0f172a;
}

.badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 999px;
  font-size: 14px;
  font-weight: 800;
}
.badge.pending {
  background: #e6f7f0;
  color: #137a51;
}
.badge.passed {
  background: #daf5e5;
  color: #0f6a44;
}
.ops {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}
.link-btn {
  background: none;
  border: none;
  color: #0f766e;
  cursor: pointer;
  font-size: 15px;
  font-weight: 800;
  transition: color 0.2s ease;
}
.link-btn:hover {
  color: #115e59;
}
.btn {
  border: none;
  border-radius: 999px;
  padding: 10px 18px;
  font-size: 15px;
  color: #fff;
  cursor: pointer;
  font-weight: 800;
  letter-spacing: 0.3px;
  transition: opacity 0.15s ease, transform 0.15s ease;
}
.btn.pass {
  background: #16a34a;
}
.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
.btn:hover:not(:disabled) {
  transform: translateY(-2px);
}
.detail {
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px dashed #e2e8f0;
}
.detail .grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
}
.field .f-label {
  color: #64748b;
  font-size: 14px;
  margin-bottom: 4px;
  font-weight: 700;
}
.field .f-val {
  font-size: 16px;
  font-weight: 800;
  color: #0f172a;
}
.empty {
  margin: 24px 0;
  padding: 48px 20px;
  border: 1px dashed #e2e8f0;
  background: #f8fafc;
  border-radius: 14px;
  text-align: center;
  color: #64748b;
}
.empty-illust {
  width: 80px;
  height: 80px;
  opacity: 0.7;
  margin-bottom: 12px;
}
.empty-title {
  font-weight: 900;
  font-size: 20px;
  color: #0f172a;
}
.empty-sub {
  font-size: 15px;
  margin-top: 6px;
}
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.18s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
@media (max-width: 980px) {
  .row {
    grid-template-columns: 1fr 1fr;
  }
  .ops {
    grid-column: 1 / -1;
    justify-content: flex-start;
  }
  .detail .grid {
    grid-template-columns: 1fr 1fr;
  }
}
@media (max-width: 640px) {
  .page-title {
    font-size: 22px;
  }
  .detail .grid {
    grid-template-columns: 1fr;
  }
  .cell .value,
  .field .f-val {
    font-size: 15px;
  }
}

</style>
