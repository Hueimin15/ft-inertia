<template>
  <section class="wrap">
      <div v-if="items.length" class="batch-bar">
      <label class="select-all">
        <input type="checkbox" v-model="selectAll" @change="toggleSelectAll" />
        全選
      </label>
      <div class="batch-btns">
        <button class="btn pass batch" :disabled="!selectedIds.size" @click="approveSelected">
          一鍵通過（{{ selectedIds.size }} 筆）
        </button>
        <button class="btn reject batch" :disabled="!selectedIds.size" @click="openBatchReject">
          一鍵退回（{{ selectedIds.size }} 筆）
        </button>
      </div>
    </div>
    <div class="list" v-if="items.length">
      <article v-for="item in items" :key="item.id" class="card">
        <div class="row">
          <div class="checkbox-cell">
            <input
              type="checkbox"
              v-model="checkedMap[item.id]"
              :disabled="item.status !== 'pending'"
              @change="onItemSelect(item)"
            />
          </div>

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
                rejected: item.status === 'rejected',
              }"
            >
              {{ statusText(item) }}
            </span>
          </div>

          <div class="ops">
            <button class="link-btn" @click="toggle(item)">
              {{ expanded.has(item.id) ? '收合' : '詳細' }}
            </button>
            <button class="btn pass" :disabled="item.status !== 'pending'" @click="approve(item)">
              通過
            </button>
            <button
              class="btn reject"
              :disabled="item.status !== 'pending'"
              @click="openReject(item)"
            >
              退回
            </button>
          </div>
        </div>

        <transition name="fade">
          <div v-if="expanded.has(item.id)" class="detail">
            <div class="grid">
              <div class="field"><div class="f-label">領用單位</div><div class="f-val">{{ item.dept }}</div></div>
              <div class="field"><div class="f-label">用途</div><div class="f-val">{{ item.purpose }}</div></div>
              <div class="field"><div class="f-label">類別</div><div class="f-val">{{ item.category }}</div></div>
              <div class="field"><div class="f-label">品名</div><div class="f-val">{{ item.item }}</div></div>
              <div class="field"><div class="f-label">尺寸</div><div class="f-val">{{ item.size }}</div></div>
              <div class="field"><div class="f-label">數量</div><div class="f-val">{{ item.qty }}</div></div>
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
      <div class="empty-title">目前尚無需審核資料</div>
      <div class="empty-sub">當有申請送達後，會出現在此</div>
    </div>

    <div v-if="showRejectModal" class="modal-backdrop" @click.self="closeReject">
      <div class="modal">
        <h3>{{ isBatchReject ? '批次退回原因（必填）' : '退回原因（必填）' }}</h3>
        <textarea v-model.trim="rejectReason" rows="4" placeholder="請輸入退回說明" />
        <div class="mops">
          <button class="btn ghost" @click="closeReject">取消</button>
          <button
            class="btn reject"
            :disabled="!canConfirmReject"
            @click="confirmReject"
          >
            確定退回
          </button>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import StaffLayout from '@/Layouts/StaffLayout.vue'
defineOptions({ layout: StaffLayout })
import { ref, reactive, computed } from "vue"

type Status = "pending" | "passed" | "rejected"
type ApprovalItem = {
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

/* 假資料 */
const items = ref<ApprovalItem[]>([
//   { id: 1, requestDate: "2025/09/13", requester: "staff", receiver: "小陳", submittedAt: "2025/09/13 16:45", status: "pending", dept: "HQ 總務課", purpose: "部門日常消耗", category: "筆類", item: "_1_原子筆", size: "藍", qty: 10 },
//   { id: 2, requestDate: "2025/09/12", requester: "staff", receiver: "小李", submittedAt: "2025/09/12 09:12", status: "pending", dept: "HQ 總務課", purpose: "—", category: "筆類", item: "_1_原子筆", size: "黑", qty: 5 },
//   { id: 3, requestDate: "2025/09/11", requester: "staff", receiver: "小王", submittedAt: "2025/09/11 14:20", status: "pending", dept: "人資部", purpose: "新人訓練", category: "筆記本", item: "A5 筆記本", size: "32K", qty: 20 },
])

const expanded = reactive(new Set<number>())
const checkedMap = reactive<Record<number, boolean>>({})
const selectedIds = reactive(new Set<number>())
const selectAll = ref(false)

function onItemSelect(item: ApprovalItem) {
  if (checkedMap[item.id]) selectedIds.add(item.id)
  else selectedIds.delete(item.id)
  selectAll.value = items.value.every((x) => selectedIds.has(x.id))
}

function toggleSelectAll() {
  selectedIds.clear()
  if (selectAll.value) {
    for (const it of items.value.filter((x) => x.status === "pending")) {
      checkedMap[it.id] = true
      selectedIds.add(it.id)
    }
  } else {
    for (const it of items.value) checkedMap[it.id] = false
  }
}

function approveSelected() {
  if (!selectedIds.size) return
  for (const it of items.value) {
    if (selectedIds.has(it.id) && it.status === "pending") {
      it.status = "passed"
      it.decidedAt = new Date().toLocaleString()
    }
  }
  alert(`已通過 ${selectedIds.size} 筆申請`)
  resetSelection()
}

/* 一鍵退回 */
const isBatchReject = ref(false)
function openBatchReject() {
  if (!selectedIds.size) return
  isBatchReject.value = true
  showRejectModal.value = true
  rejectReason.value = ""
}
function approve(it: ApprovalItem) {
  if (it.status !== "pending") return
  it.status = "passed"
  it.decidedAt = new Date().toLocaleString()
}

function toggle(it: ApprovalItem) {
  expanded.has(it.id) ? expanded.delete(it.id) : expanded.add(it.id)
}
const showRejectModal = ref(false)
const rejectReason = ref("")
const currentItem = ref<ApprovalItem | null>(null)
const canConfirmReject = computed(() => rejectReason.value.trim().length > 0)

function openReject(it: ApprovalItem) {
  if (it.status !== "pending") return
  isBatchReject.value = false
  currentItem.value = it
  rejectReason.value = ""
  showRejectModal.value = true
}

function confirmReject() {
  if (!rejectReason.value.trim()) return alert("請輸入退回原因")

  if (isBatchReject.value) {
    for (const it of items.value) {
      if (selectedIds.has(it.id) && it.status === "pending") {
        it.status = "rejected"
        it.rejectReason = rejectReason.value.trim()
        it.decidedAt = new Date().toLocaleString()
      }
    }
    alert(`已退回 ${selectedIds.size} 筆申請`)
    resetSelection()
  } else if (currentItem.value) {
    currentItem.value.status = "rejected"
    currentItem.value.rejectReason = rejectReason.value.trim()
    currentItem.value.decidedAt = new Date().toLocaleString()
  }

  closeReject()
}

function closeReject() {
  showRejectModal.value = false
  currentItem.value = null
  rejectReason.value = ""
}

function resetSelection() {
  selectedIds.clear()
  selectAll.value = false
  for (const k in checkedMap) checkedMap[k] = false
}

function statusText(it: ApprovalItem) {
  switch (it.status) {
    case "pending": return "審查中"
    case "passed": return "已通過"
    case "rejected": return "已退回"
  }
}
</script>


<style scoped>
.batch-btns {
  display: flex;
  gap: 10px;
}
.btn.batch.reject {
  background: linear-gradient(135deg, #dc2626, #991b1b);
}
.wrap { --scale: 1.28; }

.wrap {
  max-width: 1120px;
  margin: 20px auto;
  padding: 0 16px;
}
.page-title {
  margin: 0 0 8px;
  font-size: calc(22px * var(--scale));
  font-weight: 800;
}
.card {
  background: #fff;
  border: 1px solid #eef2f6;
  border-radius: 14px;
  box-shadow: 0 10px 24px rgba(2, 6, 23, 0.06);
  padding: calc(16px * var(--scale)) calc(18px * var(--scale));
  margin: calc(14px * var(--scale) * .8) 0;
}
.row{
  display: grid;
  grid-template-columns: 40px 180px 1fr 1fr 260px 140px auto;
  gap: 14px;
  align-items: center;
}
.cell .label {
  color: #64748b;
  font-size: calc(12px * var(--scale));
  margin-bottom: calc(4px * var(--scale));
  font-weight: 700;
}
.cell .value {
  font-weight: 800;
  font-size: calc(14px * var(--scale));
}
.badge {
  display: inline-block;
  padding: calc(4px * var(--scale)) calc(12px * var(--scale));
  border-radius: 999px;
  font-size: calc(12px * var(--scale));
  font-weight: 800;
}
.badge.pending { background: #e6f7f0; color: #137a51; }
.badge.passed { background: #daf5e5; color: #0f6a44; }
.badge.rejected { background: #ffe7e7; color: #b4232c; }
.ops{
  display: flex;
  gap: 10px;
  justify-content: flex-end;
  white-space: nowrap;
}
.link-btn {
  background: none;
  border: none;
  color: #0f766e;
  cursor: pointer;
  font-weight: 900;
  font-size: calc(14px * var(--scale));
}
.btn {
  border: none;
  border-radius: 999px;
  padding: calc(8px * var(--scale)) calc(14px * var(--scale));
  color: #fff;
  cursor: pointer;
  font-weight: 800;
  letter-spacing: 0.3px;
  font-size: calc(14px * var(--scale));
}
.btn.pass { background: #16a34a; }
.btn.reject { background: #dc2626; }
.btn:disabled { opacity: 0.5; cursor: not-allowed; }
.detail {
  margin-top: calc(12px * var(--scale));
  padding-top: calc(12px * var(--scale));
  border-top: 1px dashed #e2e8f0;
}
.detail .grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: calc(12px * var(--scale));
}
.field .f-label {
  color: #64748b;
  font-size: calc(12px * var(--scale));
  margin-bottom: calc(4px * var(--scale));
  font-weight: 700;
}
.field .f-val {
  font-weight: 800;
  font-size: calc(14px * var(--scale));
}
.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.38);
  backdrop-filter: blur(2px);
  -webkit-backdrop-filter: blur(2px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2000;
}
.modal {
  width: min(92vw, 420px);
  background: #fff;
  border-radius: 14px;
  padding: calc(18px * var(--scale)) calc(20px * var(--scale));
  box-shadow: 0 24px 48px rgba(0, 0, 0, 0.22);
  animation: pop 0.12s ease-out;
}
@keyframes pop {
  from { transform: translateY(4px) scale(0.98); opacity: 0.6; }
  to { transform: translateY(0) scale(1); opacity: 1; }
}
.modal h3 {
  margin: 0 0 calc(10px * var(--scale));
  font-weight: 800;
  font-size: calc(18px * var(--scale));
}
.modal textarea {
  width: 100%;
  min-height: calc(96px * var(--scale));
  resize: vertical;
  padding: calc(10px * var(--scale)) calc(12px * var(--scale));
  border-radius: 10px;
  border: 1px solid #d7dee5;
  outline: none;
  font-size: calc(14px * var(--scale));
  transition: box-shadow 0.15s ease, border-color 0.15s ease;
}
.modal textarea:focus {
  border-color: #2d8659;
  box-shadow: 0 0 0 3px rgba(45, 134, 89, 0.18);
}
.mops {
  margin-top: calc(12px * var(--scale));
  display: flex;
  justify-content: flex-end;
  gap: calc(10px * var(--scale));
}
.btn.ghost {
  background: #f1f5f9;
  color: #0f172a;
}
.btn.reject { background: #dc2626; color: #fff; }
.empty {
  margin: calc(24px * var(--scale)) 0;
  padding: calc(32px * var(--scale)) calc(20px * var(--scale));
  border: 1px dashed #e2e8f0;
  background: #f8fafc;
  border-radius: 14px;
  text-align: center;
  color: #64748b;
}
.empty-illust {
  width: calc(72px * var(--scale));
  height: calc(72px * var(--scale));
  opacity: 0.7;
  margin-bottom: calc(10px * var(--scale));
}
.empty-title {
  font-weight: 900;
  color: #0f172a;
  font-size: calc(16px * var(--scale));
}
.empty-sub {
  font-size: calc(13px * var(--scale));
  margin-top: calc(4px * var(--scale));
}
.fade-enter-active, .fade-leave-active { transition: opacity 0.18s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
.batch-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 12px 0 18px;
}
.select-all {
  display: flex;
  align-items: center;
  gap: 6px;
  font-weight: 800;
  font-size: 18px;
}
.checkbox-cell{
  display: flex;
  align-items: center;
  justify-content: center;
}
.checkbox-cell input{
  width: 18px;
  height: 18px;
}
.btn.batch {
  background: linear-gradient(135deg, #16a34a, #15803d);
  color: #fff;
}
@media (max-width: 980px){
  .row{ grid-template-columns: 40px 1fr 1fr; }
  .ops{ grid-column: 1 / -1; justify-content: flex-start; }
}
@media (max-width: 640px) {
  .detail .grid { grid-template-columns: 1fr; }
}
</style>
