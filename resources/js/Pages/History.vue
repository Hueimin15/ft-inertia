<template>
  <section class="wrap">
    <div class="tabs">
      <button class="tab" :class="{ active: tab === 'usage' }" @click="switchTab('usage')">
        歷史領用
      </button>
      <template v-if="isIssuer">
        <button class="tab" :class="{ active: tab === 'inbound' }" @click="switchTab('inbound')">
          入貨明細
        </button>
        <button class="tab" :class="{ active: tab === 'stock' }" @click="switchTab('stock')">
          庫存明細
        </button>
      </template>
    </div>

    <template v-if="tab === 'usage'">
      <form class="filters" @submit.prevent>
        <div class="row row-1">
          <div class="field">
            <label>日期區間</label>
            <div class="date-row">
              <div class="date-pair">
                <input type="date" v-model="q.start" />
                <span class="sep">–</span>
                <input type="date" v-model="q.end" />
              </div>
              <div class="chips">
                <button type="button" class="chip" @click="quickRange('usage', 7)">近 7 天</button>
                <button type="button" class="chip" @click="quickRange('usage', 30)">近 30 天</button>
                <button type="button" class="chip" @click="clearRange('usage')">不限</button>
              </div>
            </div>
          </div>
        </div>

<div class="row row-kw">
          <div class="field">
            <label>關鍵字</label>
            <div class="kw-wrap">
              <select v-model="q.keywordField" class="kw-field">
                <option value="all">全部欄位</option>
                <option value="requester">申請人</option>
                <option value="receiver">領用人</option>
                <option value="dept">單位</option>
                <option value="item">品項</option>
                <option value="purpose">用途</option>
                <option value="size">規格/尺寸</option>
              </select>
              <input
                v-model.trim="q.keyword"
                type="text"
                class="kw-input"
                :placeholder="kwPlaceholderUsage"
              />
            </div>
          </div>
        </div>

        <div class="row row-2">
          <div class="field small">
            <label>類別</label>
            <select v-model="q.category">
              <option value="">全部</option>
              <optgroup label="防護具">
                <option v-for="c in CATEGORY_GROUPS.ppe" :key="'ppe-'+c" :value="c">{{ c }}</option>
              </optgroup>
              <optgroup label="針車零件">
                <option v-for="c in CATEGORY_GROUPS.sewing" :key="'sew-'+c" :value="c">{{ c }}</option>
              </optgroup>
              <optgroup label="文具">
                <option v-for="c in CATEGORY_GROUPS.stationery" :key="'st-'+c" :value="c">{{ c }}</option>
              </optgroup>
            </select>
          </div>
          <div class="field small">
            <label>品項</label>
            <input v-model.trim="q.item" type="text" placeholder="輸入品項" />
          </div>
          <div class="field small">
            <label>規格/尺寸</label>
            <input v-model.trim="q.size" type="text" placeholder="輸入規格/尺寸" />
          </div>
          <div class="ops">
            <button type="button" class="btn ghost" @click="reset('usage')">清除條件</button>
            <button type="button" class="btn btn-secondary" @click="exportXlsx('usage')">匯出 Excel</button>
          </div>
        </div>
      </form>

      <div v-if="usageFiltered.length" class="list">
        <article v-for="it in usagePaged" :key="it.id" class="card">
          <div class="grid">
            <div class="cell"><div class="label">領用日期</div><div class="value">{{ it.requestDate }}</div></div>
            <div class="cell"><div class="label">申請人</div><div class="value">{{ it.requester }}</div></div>
            <div class="cell"><div class="label">領用人</div><div class="value">{{ it.receiver }}</div></div>
            <div class="cell"><div class="label">送出時間</div><div class="value">{{ it.submittedAt }}</div></div>
            <div class="cell">
              <div class="label">狀態</div>
              <span class="badge" :class="{ pending: it.status==='pending', passed: it.status==='passed', rejected: it.status==='rejected' }">
                {{ statusText(it.status) }}
              </span>
            </div>
            <div class="cell"><div class="label">領用單位</div><div class="value">{{ it.dept || '-' }}</div></div>
            <div class="cell"><div class="label">類別</div><div class="value">{{ it.category || '-' }}</div></div>
            <div class="cell"><div class="label">品項</div><div class="value">{{ it.item || '-' }}</div></div>
            <div class="cell"><div class="label">規格/尺寸</div><div class="value">{{ it.size || '-' }}</div></div>
            <div class="cell"><div class="label">數量</div><div class="value">{{ it.qty ?? '-' }}</div></div>
          </div>
        </article>
      </div>
      <div v-else class="empty card">
        <img class="empty-illust" src="@/assets/empty-box.png" alt="" />
        <div class="empty-title">目前尚無歷史領用資料</div>
        <div class="empty-sub">送出或審核完成後，資料會出現在這裡</div>
      </div>

    </template>

    <!-- =================== 入貨明細 =================== -->
    <template v-if="tab === 'inbound' && isIssuer">
      <form class="filters" @submit.prevent>
        <div class="row row-1">
          <div class="field">
            <label>入貨日期區間</label>
            <div class="date-row">
              <div class="date-pair">
                <input type="date" v-model="qi.start" />
                <span class="sep">–</span>
                <input type="date" v-model="qi.end" />
              </div>
              <div class="chips">
                <button type="button" class="chip" @click="quickRange('inbound', 7)">近 7 天</button>
                <button type="button" class="chip" @click="quickRange('inbound', 30)">近 30 天</button>
                <button type="button" class="chip" @click="clearRange('inbound')">不限</button>
              </div>
            </div>
          </div>
        </div>

<div class="row row-kw">
          <div class="field">
            <label>關鍵字</label>
            <div class="kw-wrap">
              <select v-model="qi.keywordField" class="kw-field">
                <option value="all">全部欄位</option>
                <option value="category">類別</option>
                <option value="item">品項</option>
                <option value="size">規格/尺寸</option>
              </select>
              <input
                v-model.trim="qi.keyword"
                type="text"
                class="kw-input"
                placeholder="輸入關鍵字（類別 / 品項 / 規格）"
              />
            </div>
          </div>
        </div>

        <div class="row row-2">
          <div class="field small">
            <label>類別</label>
            <select v-model="qi.category">
              <option value="">全部</option>
              <optgroup label="防護具">
                <option v-for="c in CATEGORY_GROUPS.ppe" :key="'ippe-'+c" :value="c">{{ c }}</option>
              </optgroup>
              <optgroup label="針車零件">
                <option v-for="c in CATEGORY_GROUPS.sewing" :key="'ise-'+c" :value="c">{{ c }}</option>
              </optgroup>
              <optgroup label="文具">
                <option v-for="c in CATEGORY_GROUPS.stationery" :key="'ist-'+c" :value="c">{{ c }}</option>
              </optgroup>
            </select>
          </div>
          <div class="field small">
            <label>品項</label>
            <input v-model.trim="qi.item" type="text" placeholder="輸入品項" />
          </div>
          <div class="field small">
            <label>規格/尺寸</label>
            <input v-model.trim="qi.size" type="text" placeholder="輸入規格/尺寸" />
          </div>
          
          <div class="ops">
            <button type="button" class="btn ghost" @click="reset('inbound')">清除條件</button>
            <button type="button" class="btn btn-secondary" @click="exportXlsx('inbound')">匯出 Excel</button>
          </div>
        </div>
      </form>


      <div v-if="inboundFiltered.length" class="list">
        <article v-for="r in inboundPaged" :key="r.id" class="card">
          <div class="grid">
            <div class="cell"><div class="label">入貨日期</div><div class="value">{{ r.date }}</div></div>
            <div class="cell"><div class="label">單號</div><div class="value">{{ r.docNo }}</div></div>
            <div class="cell"><div class="label">類別</div><div class="value">{{ r.category }}</div></div>
            <div class="cell"><div class="label">品項</div><div class="value">{{ r.item }}</div></div>
            <div class="cell"><div class="label">規格/尺寸</div><div class="value">{{ r.size || '-' }}</div></div>
            <div class="cell"><div class="label">數量</div><div class="value">{{ r.qty }}</div></div>
            <div class="cell"><div class="label">供應商</div><div class="value">{{ r.vendor || '-' }}</div></div>
            <div class="cell"><div class="label">備註</div><div class="value">{{ r.note || '—' }}</div></div>
          </div>
        </article>
      </div>
      <div v-else class="empty card">
        <img class="empty-illust" src="@/assets/empty-box.png" alt="" />
        <div class="empty-title">目前尚無入貨資料</div>
        <div class="empty-sub">當有入貨記錄後，會出現在這裡</div>
      </div>

      <div class="pager" v-if="inboundTotalPages > 1">
        <button class="pbtn" :disabled="inboundPage === 1" @click="inboundPage--">上一頁</button>
        <span>第 {{ inboundPage }} / {{ inboundTotalPages }} 頁</span>
        <button class="pbtn" :disabled="inboundPage === inboundTotalPages" @click="inboundPage++">下一頁</button>
      </div>
    </template>

    <!-- =================== 庫存明細 =================== -->
    <template v-if="tab === 'stock' && isIssuer">
      <form class="filters" @submit.prevent>
        <div class="row row-1">
          <div class="field">
            <label>關鍵字</label>
            <div class="kw-wrap">
              <select v-model="qs.keywordField" class="kw-field">
                <option value="all">全部欄位</option>
                <option value="item">品項</option>
                <option value="category">類別</option>
                <option value="size">規格/尺寸</option>
                <option value="location">儲位</option>
              </select>
              <input
                v-model.trim="qs.keyword"
                type="text"
                class="kw-input"
                placeholder="輸入關鍵字（品項 / 類別 / 規格 / 儲位）"
              />
            </div>
          </div>
        </div>
        <div class="row row-2">
          <div class="field small">
            <label>類別</label>
            <select v-model="qs.category">
              <option value="">全部</option>
              <optgroup label="防護具">
                <option v-for="c in CATEGORY_GROUPS.ppe" :key="'sppe-'+c" :value="c">{{ c }}</option>
              </optgroup>
              <optgroup label="針車零件">
                <option v-for="c in CATEGORY_GROUPS.sewing" :key="'ssew-'+c" :value="c">{{ c }}</option>
              </optgroup>
              <optgroup label="文具">
                <option v-for="c in CATEGORY_GROUPS.stationery" :key="'sst-'+c" :value="c">{{ c }}</option>
              </optgroup>
            </select>
          </div>
          <div class="field small">
            <label>品項</label>
            <input v-model.trim="qs.item" type="text" placeholder="輸入品項" />
          </div>
          <div class="field small">
            <label>規格/尺寸</label>
            <input v-model.trim="qs.size" type="text" placeholder="輸入規格/尺寸" />
          </div>
          
          <div class="ops">
            <button type="button" class="btn ghost" @click="reset('stock')">清除條件</button>
            <button type="button" class="btn btn-secondary" @click="exportXlsx('stock')">匯出 Excel</button>
          </div>
        </div>
      </form>

      <div v-if="stockFiltered.length" class="list">
        <article v-for="s in stockPaged" :key="s.id" class="card">
          <div class="grid">
            <div class="cell"><div class="label">品項</div><div class="value">{{ s.item }}</div></div>
            <div class="cell"><div class="label">類別</div><div class="value">{{ s.category }}</div></div>
            <div class="cell"><div class="label">規格/尺寸</div><div class="value">{{ s.size || '-' }}</div></div>
            <div class="cell"><div class="label">庫存量</div><div class="value">{{ s.onHand }}</div></div>
            <div class="cell"><div class="label">安全庫存</div><div class="value">{{ s.safeStock ?? '-' }}</div></div>
            <div class="cell"><div class="label">儲位</div><div class="value">{{ s.location || '-' }}</div></div>
            <div class="cell"><div class="label">更新時間</div><div class="value">{{ s.updatedAt }}</div></div>
          </div>
        </article>
      </div>
      <div v-else class="empty card">
        <img class="empty-illust" src="@/assets/empty-box.png" alt="" />
        <div class="empty-title">目前尚無庫存資料</div>
        <div class="empty-sub">等入貨與發放同步到庫存後，會出現在這裡</div>
      </div>

      <div class="pager" v-if="stockTotalPages > 1">
        <button class="pbtn" :disabled="stockPage === 1" @click="stockPage--">上一頁</button>
        <span>第 {{ stockPage }} / {{ stockTotalPages }} 頁</span>
        <button class="pbtn" :disabled="stockPage === stockTotalPages" @click="stockPage++">下一頁</button>
      </div>
    </template>
  </section>
</template>

<script setup lang="ts">
import StaffLayout from '@/Layouts/StaffLayout.vue'
defineOptions({ layout: StaffLayout })

import { computed, reactive, ref, watch } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import * as XLSX from 'xlsx'
const page = usePage()
const savedUser = JSON.parse(localStorage.getItem('currentUser') || 'null')
const role = computed(() => {
  const fromBackend = (page.props as any)?.user?.role
  return fromBackend || savedUser?.role || 'staff'
})
const isIssuer = computed(() => role.value === 'deliver')
const CATEGORY_GROUPS = {
  ppe: ['頭部防護具','面部防護具','耳部防護具','身部防護具','手部防護具','足部防護具','其他防護具'],
  sewing: ['_1.大釜類','_2.梭殼_梭子類','_3.針版類','_4.九齒類','_5.布押類','_6.牛角類','_7.螺絲類','_8.切刀類','_9.輪錢類','_10.調壓器類','_11.天祥_針柱類','_12.齒輪類','_13.其他類','_14.車針類'],
  stationery: ['筆類','紙類','標籤類','工具類','墨水_碳粉匣類','其他類','表單類']
} as const
type Tab = 'usage' | 'inbound' | 'stock'
const getQuery = () => new URLSearchParams((page.url.split('?')[1] ?? ''))
const getTabFromUrl = (): Tab => {
  const t = (getQuery().get('tab') as Tab) || 'usage'
  return (['usage','inbound','stock'] as Tab[]).includes(t) ? t : 'usage'
}
const tab = ref<Tab>(getTabFromUrl())

function switchTab(next: Tab) {
  if (!isIssuer.value && (next === 'inbound' || next === 'stock')) return
  tab.value = next
  const base = page.url.split('?')[0]
  try {
    router.visit(`${base}?tab=${next}`, { preserveScroll: true, preserveState: true, replace: true })
  } catch {
    window.history.replaceState({}, '', `${base}?tab=${next}`)
  }
}
type Status = 'pending' | 'passed' | 'rejected'
function statusText(s: Status){ return s==='pending'?'審查中':s==='passed'?'已通過':'已退回' }
function toInputDate(d: Date){ const y=d.getFullYear(),m=String(d.getMonth()+1).padStart(2,'0'),dd=String(d.getDate()).padStart(2,'0'); return `${y}-${m}-${dd}` }
function quickRange(which:'usage'|'inbound', days:number){
  const end=new Date(), start=new Date(); start.setDate(end.getDate()-(days-1))
  if(which==='usage'){ q.start=toInputDate(start); q.end=toInputDate(end); usagePage.value=1 }
  else { qi.start=toInputDate(start); qi.end=toInputDate(end); inboundPage.value=1 }
}
function clearRange(which:'usage'|'inbound'){
  if(which==='usage'){ q.start=''; q.end=''; usagePage.value=1 }
  else { qi.start=''; qi.end=''; inboundPage.value=1 }
}
function protectSheet(ws: XLSX.WorkSheet, password='viewonly'){
  (ws as any)['!protect'] = {
    password,
    selectLockedCells:true, selectUnlockedCells:true,
    formatCells:false, formatColumns:false, formatRows:false,
    insertColumns:false, insertRows:false, insertHyperlinks:false,
    deleteColumns:false, deleteRows:false, sort:false, autoFilter:false,
    pivotTables:false, objects:false, scenarios:false,
  }
}
function exportXlsx(which:'usage'|'inbound'|'stock'){
  const setCols = (ws: XLSX.WorkSheet, header:string[], data:any[][]) => {
    (ws as any)['!cols'] = header.map((h,i)=>({
      wch: Math.min(Math.max(data.reduce((m,row)=>Math.max(m,String(row[i]??'').length), h.length)+2,8),30)
    }))
  }

  if (which==='usage'){
    const header = ['領用日期','申請人','領用人','領用單位','用途','類別','品項','規格/尺寸','數量','送出時間']
    const body = usageFiltered.value.map(r=>[r.requestDate,r.requester,r.receiver,r.dept??'',r.purpose??'',r.category??'',r.item??'',r.size??'',r.qty??'',r.submittedAt])
    const ws = XLSX.utils.aoa_to_sheet([header, ...body]); setCols(ws, header, [header, ...body]); protectSheet(ws)
    const wb=XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, ws, '歷史領用'); XLSX.writeFile(wb, `usage_${new Date().toISOString().slice(0,10)}.xlsx`); return
  }

  if (which==='inbound'){
    const header = ['入貨日期','單號','類別','品項','規格/尺寸','數量','供應商','備註']
    const body = inboundFiltered.value.map(r=>[r.date,r.docNo,r.category,r.item,r.size??'',r.qty,r.vendor??'',r.note??''])
    const ws = XLSX.utils.aoa_to_sheet([header, ...body]); setCols(ws, header, [header, ...body]); protectSheet(ws)
    const wb=XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, ws, '入貨明細'); XLSX.writeFile(wb, `inbound_${new Date().toISOString().slice(0,10)}.xlsx`); return
  }

  const header = ['品項','類別','規格/尺寸','庫存量','安全庫存','儲位','更新時間']
  const body = stockFiltered.value.map(s=>[s.item,s.category,s.size??'',s.onHand,s.safeStock??'',s.location??'',s.updatedAt])
  const ws = XLSX.utils.aoa_to_sheet([header, ...body]); setCols(ws, header, [header, ...body]); protectSheet(ws)
  const wb=XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, ws, '庫存明細'); XLSX.writeFile(wb, `stock_${new Date().toISOString().slice(0,10)}.xlsx`)
}

type UsageRow = {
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
}
const rows = ref<UsageRow[]>([
  // demo:
  // { id: 1, requestDate: "2025/09/13", requester: "staff", receiver: "小陳", submittedAt: "2025/09/13 16:45", status: "passed", dept: "HQ 總務課", purpose: "部門日常消耗", category: "筆類", item: "_1_原子筆", size: "藍", qty: 10 },
])

const q = reactive({
  start: '', end: '',
  keyword: '',
  keywordField: 'all' as 'all'|'requester'|'receiver'|'dept'|'item'|'purpose'|'size',
  category: '',
  item: '',
  size: '',
  pageSize: 10,
})
const usagePage = ref(1)

const kwPlaceholderUsage = computed(() => {
  const map: Record<string,string> = {
    all:'申請人 / 領用人 / 單位 / 品項 / 用途 / 規格',
    requester:'輸入申請人', receiver:'輸入領用人', dept:'輸入單位',
    item:'輸入品項', purpose:'輸入用途', size:'輸入規格/尺寸',
  }
  return map[q.keywordField] || map.all
})

const usageFiltered = computed(() => {
  let arr = rows.value.slice()
  if (q.start || q.end) {
    const s = q.start ? new Date(q.start+'T00:00:00') : null
    const e = q.end ? new Date(q.end+'T23:59:59') : null
    arr = arr.filter(r => {
      const d = new Date(r.submittedAt.replace(/\//g,'-'))
      if (s && d < s) return false
      if (e && d > e) return false
      return true
    })
  }
  if (q.category) arr = arr.filter(r => r.category === q.category)
  if (q.item.trim()) arr = arr.filter(r => (r.item ?? '').toLowerCase().includes(q.item.trim().toLowerCase()))
  if (q.size.trim()) arr = arr.filter(r => (r.size ?? '').toLowerCase().includes(q.size.trim().toLowerCase()))

  if (q.keyword.trim()){
    const kw=q.keyword.toLowerCase()
    if (q.keywordField==='all'){
      arr = arr.filter(r =>
        [r.requester,r.receiver,r.dept,r.item,r.purpose,r.size]
          .map(v=>(v||'').toLowerCase()).some(v=>v.includes(kw))
      )
    }else{
      arr = arr.filter(r =>
        String((r as any)[q.keywordField] ?? '').toLowerCase().includes(kw)
      )
    }
  }
  arr.sort((a,b)=> new Date(b.submittedAt.replace(/\//g,'-')).getTime() - new Date(a.submittedAt.replace(/\//g,'-')).getTime())
  return arr
})
const usageTotalPages = computed(()=> Math.ceil(usageFiltered.value.length / q.pageSize))
const usagePaged = computed(()=>{
  if (usagePage.value > usageTotalPages.value) usagePage.value = usageTotalPages.value || 1
  const s=(usagePage.value-1)*q.pageSize
  return usageFiltered.value.slice(s, s+q.pageSize)
})

type InboundRow = { id:number; date:string; docNo:string; category:string; item:string; size?:string; qty:number; vendor?:string; note?:string }
const inboundRows = ref<InboundRow[]>([])
const qi = reactive({
  start:'', end:'',
  keyword:'', keywordField:'all' as 'all'|'category'|'item'|'size',
  category:'', item:'', size:'',
  pageSize:20
})
const inboundPage = ref(1)

const inboundFiltered = computed(()=>{
  let arr = inboundRows.value.slice()
  if (qi.start || qi.end) {
    const s = qi.start ? new Date(qi.start+'T00:00:00') : null
    const e = qi.end ? new Date(qi.end+'T23:59:59') : null
    arr = arr.filter(r => {
      const d=new Date(r.date+'T00:00:00')
      if (s && d < s) return false
      if (e && d > e) return false
      return true
    })
  }
  if (qi.category) arr = arr.filter(r=>r.category===qi.category)
  if (qi.item.trim()) arr = arr.filter(r => r.item.toLowerCase().includes(qi.item.trim().toLowerCase()))
  if (qi.size.trim()) arr = arr.filter(r => (r.size ?? '').toLowerCase().includes(qi.size.trim().toLowerCase()))

  if (qi.keyword.trim()){
    const kw=qi.keyword.toLowerCase()
    if (qi.keywordField==='all'){
      arr = arr.filter(r => [r.category, r.item, r.size].map(v=>(v||'').toLowerCase()).some(v=>v.includes(kw)))
    }else{
      arr = arr.filter(r => String((r as any)[qi.keywordField] ?? '').toLowerCase().includes(kw))
    }
  }
  // 依入貨日期新→舊
  arr.sort((a,b)=> new Date(b.date+'T00:00:00').getTime() - new Date(a.date+'T00:00:00').getTime())
  return arr
})
const inboundTotalPages = computed(()=> Math.ceil(inboundFiltered.value.length / qi.pageSize))
const inboundPaged = computed(()=>{
  if (inboundPage.value > inboundTotalPages.value) inboundPage.value = inboundTotalPages.value || 1
  const s=(inboundPage.value-1)*qi.pageSize
  return inboundFiltered.value.slice(s, s+qi.pageSize)
})

/* ======= 庫存明細 ======= */
type StockRow = { id:number; item:string; category:string; size?:string; onHand:number; safeStock?:number; location?:string; updatedAt:string }
const stockRows = ref<StockRow[]>([])
const qs = reactive({
  keyword:'', keywordField:'all' as 'all'|'item'|'category'|'size'|'location',
  category:'', item:'', size:'',
  safeMode:'' as ''|'below'|'normal',
  pageSize:20
})
const stockPage = ref(1)

const stockFiltered = computed(()=>{
  let arr = stockRows.value.slice()
  if (qs.category) arr = arr.filter(s=>s.category===qs.category)
  if (qs.item.trim()) arr = arr.filter(s => s.item.toLowerCase().includes(qs.item.trim().toLowerCase()))
  if (qs.size.trim()) arr = arr.filter(s => (s.size ?? '').toLowerCase().includes(qs.size.trim().toLowerCase()))
  if (qs.safeMode==='below') arr = arr.filter(s => typeof s.safeStock==='number' && s.onHand < (s.safeStock as number))
  if (qs.safeMode==='normal') arr = arr.filter(s => typeof s.safeStock!=='number' || s.onHand >= (s.safeStock as number))
  if (qs.keyword.trim()){
    const kw=qs.keyword.toLowerCase()
    if (qs.keywordField==='all'){
      arr = arr.filter(s => [s.item,s.category,s.size,s.location].map(v=>(v||'').toLowerCase()).some(v=>v.includes(kw)))
    }else{
      arr = arr.filter(s => String((s as any)[qs.keywordField] ?? '').toLowerCase().includes(kw))
    }
  }

  arr.sort((a,b)=> new Date(b.updatedAt.replace(/\//g,'-')).getTime() - new Date(a.updatedAt.replace(/\//g,'-')).getTime())
  return arr
})
const stockTotalPages = computed(()=> Math.ceil(stockFiltered.value.length / qs.pageSize))
const stockPaged = computed(()=>{
  if (stockPage.value > stockTotalPages.value) stockPage.value = stockTotalPages.value || 1
  const s=(stockPage.value-1)*qs.pageSize
  return stockFiltered.value.slice(s, s+qs.pageSize)
})


watch(tab, (t)=>{
  if (t==='usage') usagePage.value=1
  if (t==='inbound') inboundPage.value=1
  if (t==='stock') stockPage.value=1
})
function reset(which: 'usage' | 'inbound' | 'stock') {
  if (which === 'usage') {
    Object.assign(q, {
      start: '',
      end: '',
      keyword: '',
      keywordField: 'all' as const,
      category: '',
      item: '',
      size: '',
      pageSize: 10,
    })
    usagePage.value = 1
    return
  }

  if (which === 'inbound') {
    Object.assign(qi, {
      start: '',
      end: '',
      keyword: '',
      keywordField: 'all' as const, 
      category: '',
      item: '',
      size: '',
      pageSize: 20,
    })
    inboundPage.value = 1
    return
  }

  Object.assign(qs, {
    keyword: '',
    keywordField: 'all' as const, 
    category: '',
    item: '',
    size: '',
    safeMode: '' as '' | 'below' | 'normal',
    pageSize: 20,
  })
  stockPage.value = 1
}

</script>

<style scoped>
.wrap { --scale: 1.28; max-width: 1100px; margin: 24px auto; padding: calc(8px * var(--scale)) calc(12px * var(--scale)); }
.tabs {
  display: flex;
  gap: calc(8px * var(--scale));
  margin-bottom: calc(12px * var(--scale));
}
.tab {
  border: 1px solid #cfe0db;
  background: #fff;
  padding: calc(8px * var(--scale)) calc(14px * var(--scale));
  border-radius: 999px;
  cursor: pointer;
  font-weight: 800;
  font-size: calc(14px * var(--scale));
}
.tab.active {
  background: linear-gradient(135deg, #2d8659, #1f6a45);
  color: #fff;
  border-color: transparent;
}
.filters {
  background: #fff;
  border-radius: 14px;
  padding: calc(14px * var(--scale));
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
  margin-bottom: calc(12px * var(--scale));
}
.row-1, .row-kw { grid-template-columns: 1fr; }
.row-2 {
  display: grid;
  grid-template-columns: repeat(4, 1fr) auto;
  gap: calc(11px * var(--scale));
  align-items: end;
}
.field {
  display: flex;
  flex-direction: column;
  gap: calc(6px * var(--scale));
}
.field label {
  font-weight: 700;
  font-size: calc(13px * var(--scale));
  color: #334155;
}
.field input, .field select {
  height: calc(40px * var(--scale));
  padding: 0 calc(12px * var(--scale));
  border-radius: 10px;
  border: 1px solid #d5dde0;
  font-size: calc(14px * var(--scale));
}
.date-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: calc(8px * var(--scale));
}
.date-pair {
  display: flex;
  align-items: center;
  gap: calc(8px * var(--scale));
}
.sep { color: #475569; font-size: calc(14px * var(--scale)); }
.chips {
  display: flex;
  gap: calc(6px * var(--scale));
  flex-wrap: wrap;
}
.chip {
  border: 1px solid #cfe0db;
  background: #f7fbfa;
  border-radius: 999px;
  height: calc(32px * var(--scale));
  padding: 0 calc(10px * var(--scale));
  cursor: pointer;
  font-weight: 700;
  font-size: calc(13px * var(--scale));
}
.kw-wrap {
  display: grid;
  grid-template-columns: minmax(120px, calc(180px * var(--scale))) 1fr;
  gap: calc(8px * var(--scale));
}
.kw-field, .kw-input {
  height: calc(40px * var(--scale));
  border: 1px solid #d5dde0;
  border-radius: 10px;
  padding: 0 calc(12px * var(--scale));
  font-size: calc(14px * var(--scale));
}
.ops {
  display: flex;
  justify-content: flex-end;
  gap: calc(7px * var(--scale));
}
.btn {
  background: linear-gradient(135deg, #2d8659, #1f6a45);
  color: #fff;
  border: none;
  border-radius: 999px;
  padding: calc(8px * var(--scale)) calc(16px * var(--scale));
  font-weight: 650;
  font-size: calc(14px * var(--scale));
  cursor: pointer;
}
.btn.ghost {
  background: #fff;
  color: #0f172a;
  border: 1px solid #cfe0db;
}
.btn.btn-secondary {
  background: linear-gradient(135deg, #28a466, #1f6a45);
}

.list {
  display: flex;
  flex-direction: column;
  gap: calc(12px * var(--scale));
}
.card {
  background: #fff;
  border-radius: 12px;
  padding: calc(14px * var(--scale));
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
}

.grid {
  display: grid;
  gap: calc(10px * var(--scale));
  grid-template-columns: repeat(5, minmax(120px, 1fr));
}
.label { font-size: calc(12px * var(--scale)); color: #475569; }
.value { font-weight: 700; font-size: calc(14px * var(--scale)); }

.badge {
  padding: calc(4px * var(--scale)) calc(8px * var(--scale));
  border-radius: 999px;
  font-size: calc(12px * var(--scale));
  font-weight: 800;
}
.badge.pending { background: #e6f7f0; color: #137a51; }
.badge.passed  { background: #daf5e5; color: #0f6a44; }
.badge.rejected{ background: #ffe7e7; color: #b4232c; }
.pager {
  display: flex;
  gap: calc(12px * var(--scale));
  align-items: center;
  justify-content: center;
  margin: calc(12px * var(--scale)) 0;
  font-size: calc(14px * var(--scale));
}
.pbtn {
  border: 1px solid #cfe0db;
  background: #fff;
  padding: calc(6px * var(--scale)) calc(12px * var(--scale));
  border-radius: 10px;
  cursor: pointer;
  font-size: calc(14px * var(--scale));
}
.pbtn:disabled { opacity: 0.5; cursor: not-allowed; }
.empty {
  margin: calc(24px * var(--scale)) 0;
  padding: calc(32px * var(--scale)) calc(20px * var(--scale));
  border: 1px dashed #e2e8f0;
  background: #fff;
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
  font-weight: 800;
  color: #0f172a;
  font-size: calc(16px * var(--scale));
}
.empty-sub {
  font-size: calc(13px * var(--scale));
  margin-top: calc(4px * var(--scale));
}

@media (max-width: 920px) {
  .row-2, .row-1, .row-kw { grid-template-columns: 1fr; }
  .ops { justify-content: flex-start; }
  .grid { grid-template-columns: repeat(2, 1fr); }
  .date-row { flex-direction: column; align-items: flex-start; }
}

</style>

